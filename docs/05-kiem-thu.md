# 5. Kiểm thử và bảo mật

Kết quả dưới đây là kết quả chạy thật, kiểm thử tự động chạy lại ngày **26/12/2026**, các phần khác ngày **24/12/2026** (PHP 8.5.9, Laravel 13.49, MariaDB 10.4.32).

## 5.1 Kiểm thử tự động

`php artisan test` → **87 ca, 87 đạt**. Chạy trên SQLite trong bộ nhớ nên không đụng dữ liệu thật.

| Tệp trong `tests/Feature` | Số ca | Kiểm gì |
|---|:-:|---|
| `HomePageTest` | 3 | Trang chủ khi CSDL trống; menu; email nhận tin sai, trùng |
| `ProductListTest` | 10 | Lọc giá + màu + size, bỏ từng điều kiện, thứ tự màu, sắp xếp, tìm kiếm, phân trang, sản phẩm ẩn → 404 |
| `ReviewTest` | 2 | Chỉ người đã nhận hàng đánh giá, một lần, hiện ngay, thẻ HTML không chạy |
| `AuthTest` | 9 | Mật khẩu băm, trùng email, không tự phong admin, sai 5 lần thì khóa, quên mật khẩu |
| `AccountTest` | 3 | Sửa hồ sơ, đổi mật khẩu phải đúng mật khẩu cũ |
| `ChatTest` | 4 | Chỉ thấy hội thoại của mình, tin trống hoặc quá dài bị từ chối |
| `CartTest` | 6 | Gộp dòng trùng, không vượt tồn, dòng giỏ người khác → 404 |
| `CheckoutTest` | 9 | Phí ship đúng biên 500.000đ, sửa giá trong form vô hiệu, hết hàng hoàn lại hết, gửi hai lần ra một đơn |
| `CustomerOrderTest` | 6 | Hủy hoàn kho một lần, bắt buộc lý do, đơn người khác → 404 |
| `Admin/AdminAccessTest` | 6 | Quét **mọi** route `/admin`: chưa đăng nhập → đăng nhập, khách → 403; quét **mọi** route cửa hàng: quản trị viên không vào, không đặt hàng được |
| `Admin/HomeImageTest` | 6 | Thêm, thay, xóa banner; đổi, gỡ ảnh danh mục; từ chối tệp PHP, SVG đội lốt ảnh và ảnh quá cỡ |
| `Admin/CategoryManagementTest` | 3 | Thêm, sửa; không xóa danh mục đang dùng |
| `Admin/ProductManagementTest` | 6 | Trùng mã, giá sai, link ảnh sai, trùng màu + size, mô tả chứa mã độc, xóa và khôi phục |
| `Admin/OrderManagementTest` | 4 | Không nhảy cóc trạng thái, giao thất bại hoàn kho, tìm và lọc |
| `Admin/UserManagementTest` | 4 | Khóa tài khoản có hiệu lực ngay, không tự khóa mình |
| `Admin/ReportTest` | 4 | Doanh thu chỉ tính đơn hoàn thành, khớp trang tổng quan; tệp Excel mở được |
| `DatabaseSeedTest` | 2 | Dữ liệu mẫu đúng tổng tiền và lịch sử |

## 5.2 Mua cùng lúc (chạy trên MariaDB thật)

SQLite không khóa dòng như MySQL nên phần này thử riêng bằng nhiều tiến trình chạy song song.

| Tình huống | Kết quả |
|---|---|
| Hai biến thể đều tồn 3, sáu khách cùng đặt, một khách bấm đặt hai lần | Đúng 3 đơn, tồn về 0, không âm; các yêu cầu còn lại nhận thông báo hết hàng hoặc giỏ trống |
| Một đơn bị bấm hủy ba lần cùng lúc | Hủy được một lần, kho cộng lại đúng một lần |

## 5.3 Thử trên trình duyệt (Chrome)

| Bước | Kết quả |
|---|---|
| Thêm giỏ khi chưa đăng nhập → đăng ký → quay lại đúng sản phẩm đang xem | Đạt |
| Chọn màu, size, tăng số lượng → thêm giỏ → giảm số lượng → thanh toán → đặt hàng | Đạt, đơn 520.000đ miễn phí ship |
| Hủy đơn vừa đặt | Đạt, tổng tồn kho trước và sau đều là 958 |
| Khách gửi `<img src=x onerror=alert(1)>` qua chat, quản trị viên trả lời | Đạt, hai bên thấy tin của nhau, thẻ chỉ hiện thành chữ |
| Thống kê 01/07 – 24/12/2026, xuất Excel | Đạt, tệp và CSDL đều ra 149 sản phẩm, 96.238.000đ tiền hàng |
| Giao diện ở 1366 px và 390 px | Đạt, không có lỗi JavaScript |

## 5.4 Bảo mật (gửi yêu cầu thẳng tới máy chủ)

| Thử | Kết quả |
|---|---|
| Chưa đăng nhập vào `/admin` | Chuyển tới `/dang-nhap` |
| Khách hàng vào `/admin`, `/admin/thong-ke`, `/admin/tin-nhan` | 403 |
| Khách A mở đơn của khách B | 404 |
| Gửi form không có mã CSRF | 419 |
| Đăng xuất bằng GET | 405 |
| Đăng nhập với `' or '1'='1` | Từ chối |
| Đăng nhập sai quá 5 lần | Khóa 1 phút |
| Tìm kiếm `<script>alert(1)</script>` | Hiện thành chữ, không chạy |
| Quản trị viên mở trang cửa hàng, gửi form thêm giỏ | Về `/admin`; form bị 403 |
| Tải tệp `.php` đội lốt ảnh; đặt sẵn tệp PHP trong thư mục ảnh rồi mở | Bị từ chối; máy chủ không chạy mã PHP ở đó |
| Tham số lọc sai (`sort=id;drop`, `max=abc`, `page=-5`) | Bỏ qua, trang vẫn chạy (200) |
| Trang hoặc sản phẩm không tồn tại, `/.env` | 404 |

## 5.5 Xử lý lỗi nhập liệu

| Loại lỗi | Ví dụ | Thông báo |
|---|---|---|
| Để trống | Đánh giá không chọn sao | "Vui lòng chọn số sao." |
| Sai định dạng | Ngày thống kê không hợp lệ | "Ngày không hợp lệ." |
| Sai logic | Giá bán lớn hơn giá gốc | "Giá bán không được lớn hơn giá gốc." |
| Trùng mã | Mã sản phẩm, SKU, email đã có | Báo ngay dưới ô nhập, giữ lại dữ liệu đã gõ |
| Tệp quá lớn | Ảnh 6 MB | "Ảnh vượt quá 5 MB, vui lòng chọn ảnh nhẹ hơn." |
| Không tìm thấy | URL sai, sản phẩm đã ẩn | Trang 404 tiếng Việt |

## 5.6 Cài thử từ đầu

Clone mới từ GitHub, làm theo [README](../README.md) với một CSDL trống: migrate và seed xong có 28 sản phẩm, 263 biến thể,
4 người dùng, 60 đơn; trang chủ, danh sách, đăng nhập trả về 200. **Đạt.**

Bản đóng gói Docker với MySQL 8 (25/12/2026), cách triển khai ở [docs/07](07-trien-khai.md):

| Nơi thử | Nội dung | Kết quả |
|---|---|---|
| Trên laptop | Mọi nhóm trang, phân quyền, đặt một đơn rồi hủy | Đạt, tổng tồn kho trước và sau đều là 958 |
| Trên laptop | Tạo lại container khi khách đang đăng nhập | Đạt, vẫn còn đăng nhập, dữ liệu còn nguyên |
| http://221.121.0.89, gọi từ Internet | 61 mục: trang khách, trang quản trị, 403/404/419/405, xuất Excel | Đạt cả 61 |
| http://221.121.0.89 | Đăng nhập quản trị bằng mật khẩu `Admin@123` ghi trong README | Bị từ chối, đúng ý muốn |

## 5.7 Giới hạn đã biết

- Ảnh sản phẩm nằm ở máy chủ ngoài, mất mạng thì hiện ảnh thay thế.
- Email đặt lại mật khẩu ghi vào `storage/logs/laravel.log`, chưa gửi thật.
- Chat hỏi máy chủ 4 giây một lần, không phải thời gian thực.

## 5.8 Kịch bản demo (khoảng 12 phút)

Chuẩn bị: `php artisan migrate:fresh --seed`, mở sẵn hai trình duyệt (một khách, một quản trị viên), có mạng.

| Phút | Người trình bày | Thao tác | Điểm cần nói |
|---|---|---|---|
| 0–1 | Hoàng Gia Bảo | Trang chủ, menu, bản điện thoại | Bài toán, vai trò, khung trang dùng chung |
| 1–3 | Trần Đức Văn | Lọc màu, size, giá; tìm "ao khoac"; chi tiết sản phẩm | Biến thể, nạp sẵn quan hệ, phân trang |
| 3–4 | Hoàng Gia Bảo | Đăng ký để trống ô, đăng ký đúng, vào `/admin` bằng tài khoản khách | Kiểm dữ liệu nhập, băm mật khẩu, 403 |
| 4–6 | Nguyễn Hồng Anh | Thêm giỏ, đặt hai đơn | Tính tiền ở máy chủ, giao dịch, khóa dòng |
| 6–7 | Hoàng Gia Bảo | Xem và hủy một đơn vừa đặt | Hoàn kho đúng một lần, 404 khi mở đơn người khác |
| 7–9 | Nguyễn Hồng Anh | Giao và hoàn thành đơn còn lại; thêm sản phẩm trùng mã rồi sửa lại | Luật chuyển trạng thái, Form Request |
| 9–10 | Trần Đức Văn | Đánh giá sản phẩm đã nhận; chat hai trình duyệt | Điều kiện được đánh giá, chống XSS |
| 10–12 | Hoàng Văn Long | Thống kê, xuất Excel, khóa một tài khoản, chạy kiểm thử | Cách tính doanh thu, minh chứng |
