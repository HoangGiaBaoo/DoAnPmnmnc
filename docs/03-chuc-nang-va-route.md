# 3. Chức năng, route và phân quyền

Use case và quy trình nghiệp vụ: [01-phan-tich-yeu-cau.md](01-phan-tich-yeu-cau.md). ERD: [02-thiet-ke-csdl.md](02-thiet-ke-csdl.md).

## 3.1 Sơ đồ chức năng

```mermaid
flowchart LR
    T[Website TORANO]
    T --> K[Trang khách]
    T --> Q[Trang quản trị]
    K --> K1[Sản phẩm] --> K1a[Danh sách, lọc, sắp xếp] & K1b[Tìm kiếm, gợi ý] & K1c[Chi tiết, đánh giá]
    K --> K2[Mua hàng] --> K2a[Giỏ hàng] & K2b[Thanh toán COD] & K2c[Theo dõi, hủy đơn]
    K --> K3[Tài khoản] --> K3a[Đăng ký, đăng nhập] & K3b[Quên mật khẩu] & K3c[Hồ sơ, đổi mật khẩu]
    K --> K4[Hỗ trợ] --> K4a[Chat] & K4b[Đăng ký nhận tin]
    Q --> Q1[Tổng quan]
    Q --> Q2[Danh mục]
    Q --> Q3[Sản phẩm, ảnh, biến thể]
    Q --> Q4[Đơn hàng]
    Q --> Q5[Người dùng]
    Q --> Q6[Ảnh trang chủ: banner, danh mục]
    Q --> Q7[Trả lời chat]
    Q --> Q8[Thống kê, xuất Excel]
```

## 3.2 Một yêu cầu đi qua đâu

```mermaid
sequenceDiagram
    actor K as Khách
    participant R as Route + middleware
    participant F as CheckoutRequest
    participant C as CheckoutController
    participant S as OrderService
    participant D as CSDL
    K->>R: POST /thanh-toan
    R->>R: kiểm CSRF, đăng nhập, tài khoản không bị khóa
    R->>F: kiểm dữ liệu người nhận
    F-->>K: sai thì quay lại form, báo lỗi từng ô
    F->>C: dữ liệu hợp lệ
    C->>S: place()
    S->>D: BEGIN, khóa biến thể, kiểm tồn, tạo đơn, trừ kho, xóa giỏ, COMMIT
    S-->>C: đơn hàng, hoặc OrderException
    C-->>K: chuyển tới trang đặt hàng thành công
```

| Lớp | Thư mục | Việc |
|---|---|---|
| Route | `routes/web.php`, `routes/admin.php` | URL nào vào controller nào, cần quyền gì |
| Middleware | `app/Http/Middleware` | `EnsureUserIsAdmin` chặn khách vào `/admin`; `EnsureUserIsNotAdmin` đưa quản trị viên ra khỏi cửa hàng; `EnsureUserIsActive` đẩy tài khoản bị khóa ra |
| Form Request | `app/Http/Requests` | Kiểm dữ liệu nhập, thông báo lỗi tiếng Việt |
| Controller | `app/Http/Controllers` | Nhận yêu cầu, gọi service hoặc model, trả view |
| Service | `app/Services` | Nghiệp vụ nhiều bước: `CartService`, `OrderService`, `ProductService`, `ReportService`, `ChatService` |
| Model | `app/Models` | Bảng, quan hệ, điều kiện lọc dùng lại |
| View | `resources/views` | `layouts/app` cho khách, `layouts/admin` cho quản trị |

## 3.3 Phân quyền

Hai lớp: **vai trò** kiểm ở nhóm route, **sở hữu** kiểm trong truy vấn (`$request->user()->orders()->where('code', $code)->firstOrFail()`).

| Chức năng | Vãng lai | Khách hàng | Quản trị viên |
|---|:-:|:-:|:-:|
| Xem, lọc, tìm sản phẩm; đăng ký nhận tin | ✔ | ✔ | → `/admin` |
| Giỏ hàng, đặt hàng, xem và hủy đơn | → đăng nhập | ✔ chỉ của mình | → `/admin`, gửi form bị 403 |
| Đánh giá | → đăng nhập | ✔ khi đã nhận hàng, hiện ngay | 403 |
| Chat với cửa hàng | → đăng nhập | ✔ chỉ của mình | trả lời ở trang quản trị |
| Đổi mật khẩu, đăng xuất | → đăng nhập | ✔ | ✔ |
| Toàn bộ `/admin` | → đăng nhập | 403 | ✔ |

Đơn, dòng giỏ của người khác trả về **404** chứ không phải 403, để không lộ là có tồn tại.

## 3.4 Route trang khách

| Phương thức, URL | Tên | Việc |
|---|---|---|
| GET `/` | `home` | Trang chủ |
| GET `/san-pham` | `products.index` | Danh sách, lọc giá + màu + size, sắp xếp, tìm kiếm `?q=` |
| GET `/san-pham-moi`, `/khuyen-mai` | `products.new`, `products.sale` | Hàng mới, hàng giảm giá |
| GET `/danh-muc/{slug}`, `/bo-suu-tap/{slug}` | `products.category`, `products.collection` | Theo danh mục, bộ sưu tập |
| GET `/tim-kiem/goi-y` | `products.suggest` | Gợi ý khi gõ (JSON) |
| GET `/san-pham/{slug}` | `products.show` | Chi tiết sản phẩm |
| POST `/san-pham/{slug}/danh-gia` | `reviews.store` | Gửi đánh giá * |
| POST `/nhan-tin` | `newsletter.store` | Đăng ký nhận tin |
| GET, POST `/dang-ky` | `register`, `register.store` | Đăng ký |
| GET, POST `/dang-nhap` | `login`, `login.store` | Đăng nhập |
| POST `/dang-xuat` | `logout` | Đăng xuất * |
| GET, POST `/quen-mat-khau` | `password.request`, `password.email` | Gửi link đặt lại mật khẩu |
| GET `/dat-lai-mat-khau/{token}`, POST `/dat-lai-mat-khau` | `password.reset`, `password.store` | Đặt mật khẩu mới |
| GET, PUT `/tai-khoan` | `account.show`, `account.update` | Hồ sơ * |
| GET, PUT `/tai-khoan/mat-khau` | `account.password`, `account.password.update` | Đổi mật khẩu * |
| GET, POST `/gio-hang` | `cart.index`, `cart.store` | Xem giỏ, thêm vào giỏ * |
| PUT, DELETE `/gio-hang/{itemId}` | `cart.update`, `cart.destroy` | Đổi số lượng, xóa dòng * |
| GET, POST `/thanh-toan` | `checkout.create`, `checkout.store` | Nhập người nhận, đặt hàng * |
| GET `/don-hang`, `/don-hang/{code}` | `orders.index`, `orders.show` | Danh sách, chi tiết đơn * |
| GET `/don-hang/{code}/thanh-cong` | `orders.success` | Đặt hàng thành công * |
| PUT `/don-hang/{code}/huy` | `orders.cancel` | Hủy đơn chờ xác nhận * |
| GET, POST `/tin-nhan` | `chat.index`, `chat.store` | Đọc, gửi tin nhắn (JSON) * |

\* Phải đăng nhập (`auth`).

## 3.5 Route trang quản trị

Tất cả có tiền tố `/admin`, tên `admin.*` và middleware `auth` + `admin`, khai báo một lần trong `bootstrap/app.php` nên thêm route mới không thể quên chặn quyền.

| URL | Tên | Việc |
|---|---|---|
| `/admin` | `dashboard` | Số liệu chung, biểu đồ 12 tháng, đơn mới, hàng sắp hết |
| `/admin/danh-muc` | `categories.*` | Thêm, sửa, xóa danh mục |
| `/admin/san-pham` | `products.*` | Thêm, sửa, xóa mềm; PUT `/{id}/khoi-phuc` để khôi phục |
| `/admin/don-hang` | `orders.*` | Tìm, lọc, xem; PUT `/{code}/trang-thai` để đổi trạng thái |
| `/admin/nguoi-dung` | `users.*` | Tìm, xem lịch sử mua, sửa, đổi vai trò, khóa |
| `/admin/anh-trang-chu` | `images.*` | Tải lên, thay, sắp thứ tự, xóa banner; đổi, gỡ ảnh danh mục |
| `/admin/tin-nhan` | `messages.*` | Danh sách hội thoại, trả lời |
| `/admin/thong-ke` | `reports.*` | Thống kê theo ngày; `/xuat-excel` tải tệp `.xlsx` |

Xem danh sách đầy đủ: `php artisan route:list --except-vendor`.
