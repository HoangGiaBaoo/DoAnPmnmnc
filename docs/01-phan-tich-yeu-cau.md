# 1. Phân tích yêu cầu

## 1.1 Bài toán

Cửa hàng thời trang nam TORANO cần website để khách xem hàng, đặt mua và để cửa hàng quản lý sản phẩm, đơn hàng.
Nhóm đã có một bản viết bằng Classic ASP + SQL Server nhưng còn nhiều lỗi logic và bảo mật. Đồ án này viết lại bằng
**Laravel + MySQL**, giữ giao diện cũ và sửa các lỗi đó.

## 1.2 Đối tượng sử dụng

| Vai trò | Nhu cầu chính |
|---|---|
| Khách vãng lai | Xem, lọc, tìm sản phẩm; đăng ký tài khoản; đăng ký nhận tin |
| Khách hàng (đã đăng nhập) | Giỏ hàng, đặt hàng, theo dõi và hủy đơn, đánh giá, chat, sửa hồ sơ |
| Quản trị viên | Quản lý sản phẩm, danh mục, ảnh trang chủ, đơn hàng, người dùng, chat; xem thống kê. Không mua hàng |

```mermaid
flowchart LR
    G([Khách vãng lai]); C([Khách hàng]); A([Quản trị viên])
    subgraph Web["Website TORANO"]
        U1(Xem, lọc, tìm sản phẩm)
        U2(Đăng ký / Đăng nhập / Quên mật khẩu)
        U3(Đăng ký nhận tin)
        U4(Quản lý giỏ hàng)
        U5(Đặt hàng COD)
        U6(Theo dõi / Hủy đơn)
        U7(Đánh giá sản phẩm)
        U8(Chat hỗ trợ)
        U9(Cập nhật hồ sơ, đổi mật khẩu)
        A1(Quản lý sản phẩm, biến thể, ảnh)
        A2(Quản lý danh mục)
        A3(Xử lý đơn hàng)
        A4(Quản lý người dùng)
        A5(Đổi ảnh banner, ảnh danh mục)
        A6(Thống kê, xuất Excel)
    end
    G --- U1 & U2 & U3
    C --- U1 & U4 & U5 & U6 & U7 & U8 & U9
    A --- A1 & A2 & A3 & A4 & A5 & A6 & U8
```

## 1.3 Dữ liệu cần quản lý

Người dùng · thương hiệu · danh mục hai cấp · bộ sưu tập · sản phẩm, ảnh, biến thể (màu + size + tồn kho) · giỏ hàng ·
đơn hàng, chi tiết đơn, lịch sử trạng thái · đánh giá · tin nhắn hỗ trợ · email nhận tin · ảnh banner.
Thiết kế chi tiết: [02-thiet-ke-csdl.md](02-thiet-ke-csdl.md).

## 1.4 Quy trình nghiệp vụ

**Đặt hàng**

```mermaid
flowchart TD
    A[Chọn màu, size, số lượng] --> B{Đã đăng nhập?}
    B -- Chưa --> L[Đăng nhập rồi quay lại] --> A
    B -- Rồi --> C{Số lượng ≤ tồn kho?}
    C -- Không --> C1[Báo số còn lại] --> A
    C -- Có --> D[Giỏ hàng] --> E[Nhập thông tin giao hàng]
    E --> F{Hợp lệ?}
    F -- Không --> F1[Báo lỗi từng ô] --> E
    F -- Có --> G[Khóa biến thể, kiểm lại tồn kho]
    G -- Hết hàng --> G1[Hoàn lại, báo sản phẩm thiếu] --> D
    G -- Đủ --> H[Tạo đơn, trừ kho, xóa giỏ] --> I[Trang đặt hàng thành công]
```

**Trạng thái đơn hàng**

```mermaid
stateDiagram-v2
    [*] --> ChoXacNhan: khách đặt hàng
    ChoXacNhan --> DangGiao: admin giao hàng
    ChoXacNhan --> DaHuy: khách hoặc admin hủy
    DangGiao --> HoanThanh: đã giao, đã thu tiền
    DangGiao --> DaHuy: giao thất bại (admin)
    HoanThanh --> [*]
    DaHuy --> [*]: cộng lại tồn kho
```

## 1.5 Quy tắc nghiệp vụ

| Mã | Quy tắc |
|---|---|
| QT1 | Bán theo biến thể (màu + size). Tồn kho của sản phẩm bằng tổng tồn các biến thể |
| QT2 | Số lượng trong giỏ và khi đặt không vượt tồn kho; kiểm lại lúc đặt |
| QT3 | Tạm tính từ 500.000đ được miễn phí vận chuyển, dưới mức đó thu 30.000đ |
| QT4 | Giá và tổng tiền do server tính, đơn hàng lưu lại giá lúc mua |
| QT5 | Khách chỉ hủy được đơn "Chờ xác nhận", phải nêu lý do ít nhất 10 ký tự |
| QT6 | Hủy đơn thì cộng lại tồn kho, đúng một lần |
| QT7 | Đơn "Hoàn thành" và "Đã hủy" không đổi trạng thái được nữa |
| QT8 | Chỉ khách đã nhận hàng được đánh giá, mỗi sản phẩm một lần, hiện ngay sau khi gửi |
| QT9 | Doanh thu chỉ tính đơn "Hoàn thành", theo ngày hoàn thành |
| QT10 | Tài khoản bị khóa không đăng nhập được; quản trị viên không tự khóa mình |
| QT11 | Không xóa danh mục còn sản phẩm hoặc còn danh mục con |
| QT12 | Quản trị viên không vào cửa hàng, không đặt hàng; mở trang cửa hàng thì về trang quản trị |
| QT13 | Danh mục có ảnh mới hiện ở trang chủ; trang chủ luôn còn ít nhất một banner |

## 1.6 Phạm vi và ràng buộc

- **Trong phạm vi**: các chức năng ở mục 1.2, thanh toán khi nhận hàng (COD).
- **Ngoài phạm vi**: cổng thanh toán trực tuyến, mã giảm giá, kết nối đơn vị vận chuyển, ứng dụng di động.
- **Kỹ thuật**: PHP ≥ 8.4, Laravel 13, MySQL 8 hoặc MariaDB 10.4+ (XAMPP), giao diện Blade, không cần npm.
- **Ảnh sản phẩm** là đường dẫn ngoài lưu trong CSDL nên cần mạng để hiển thị; link hỏng thì hiện ảnh thay thế.

## 1.7 Đối chiếu tiêu chí chấm

| Tiêu chí | Đáp ứng ở đâu |
|---|---|
| 1. Phân tích yêu cầu | Tài liệu này |
| 2. Thiết kế hệ thống | [02-thiet-ke-csdl.md](02-thiet-ke-csdl.md), [03-chuc-nang-va-route.md](03-chuc-nang-va-route.md), `database/migrations`, `app/Models` |
| 3. Xây dựng chức năng | `routes/`, `app/Http`, `resources/views` |
| 4. Kiểm thử và bảo mật | [05-kiem-thu.md](05-kiem-thu.md), `tests/`, `app/Http/Middleware`, `app/Http/Requests` |
| 5. Triển khai | [README.md](../README.md), `database/seeders`, `.env.example`, [07-trien-khai.md](07-trien-khai.md) |
| 6. Làm việc nhóm | [04-ke-hoach-phan-cong.md](04-ke-hoach-phan-cong.md), [06-nhat-ky.md](06-nhat-ky.md), lịch sử commit |
| 7. Trình bày và bảo vệ | Kịch bản demo cuối [05-kiem-thu.md](05-kiem-thu.md) |
