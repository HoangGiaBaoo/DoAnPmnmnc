# 4. Kế hoạch và phân công

Nhóm 4 người dùng chung một laptop nên làm **lần lượt**: cả nhóm ngồi cùng màn hình, người phụ trách phần nào
thì giảng lại phần đó cho cả nhóm.

## 4.1 Phân công

Chia theo chức năng thành 17 phần. Mỗi người phụ trách trọn vẹn phần của mình: giao diện, xử lý ở máy chủ, dữ liệu, kiểm thử.

| Thành viên | Phần việc | Trang | Nội dung |
|---|---|---|---|
| Nguyễn Hồng Anh | Quản lý sản phẩm | Quản trị | Thêm, sửa, ẩn, xóa mềm, khôi phục; nhiều ảnh và biến thể |
|  | Giỏ hàng | Khách | Thêm, đổi số lượng, xóa, tính phí vận chuyển |
|  | Thanh toán, đặt hàng | Khách | Nhập người nhận, tạo đơn, trừ kho, chống bán quá số tồn |
|  | Xử lý đơn hàng | Quản trị | Tìm, lọc đơn, chuyển trạng thái, hủy có lý do |
| Hoàng Gia Bảo | Trang chủ | Cả hai | Khung trang, menu, banner và chỗ đổi ảnh banner, hàng khuyến mãi, nhận tin, trang lỗi |
|  | Đăng ký, đăng nhập | Khách | Đăng ký, đăng nhập, đăng xuất, quên mật khẩu, khóa tạm khi nhập sai 5 lần |
|  | Phân quyền | Cả hai | Chặn khách vào trang quản trị, đẩy tài khoản bị khóa ra ngoài |
|  | Hồ sơ cá nhân | Khách | Sửa thông tin, đổi mật khẩu |
|  | Đơn hàng của tôi | Khách | Xem đơn, theo dõi trạng thái, hủy đơn |
| Hoàng Văn Long | Khung trang quản trị | Quản trị | Menu dọc, số việc đang chờ |
|  | Quản lý danh mục | Quản trị | Xem, thêm, sửa, xóa danh mục hai cấp; đổi ảnh danh mục |
|  | Tổng quan, thống kê | Quản trị | Doanh thu, biểu đồ 12 tháng, hàng bán chạy, xuất Excel |
|  | Quản lý người dùng | Quản trị | Tìm, xem lịch sử mua, đổi vai trò, khóa tài khoản |
| Trần Đức Văn | Danh sách sản phẩm | Khách | Lọc giá, màu, size; sắp xếp; tìm kiếm có gợi ý |
|  | Chi tiết sản phẩm | Khách | Ảnh, chọn màu và size, giá và tồn kho theo biến thể |
|  | Đánh giá | Khách | Khách đã nhận hàng chấm sao, hiện ngay |
|  | Chat hỗ trợ | Cả hai | Khách nhắn tin, quản trị viên trả lời |

Phần CSDL, kiểm thử và tài liệu:

| Thành viên | Bảng phụ trách | Số ca kiểm thử | Tài liệu |
|---|---|---|---|
| Nguyễn Hồng Anh | `product_variants`, `cart_items`, `orders`, `order_items` | 25 | Chức năng và route |
| Hoàng Gia Bảo | `users`, `password_reset_tokens`, `newsletter_subscribers`, `order_status_histories`, `banners` | 31 | Phân tích yêu cầu, README |
| Hoàng Văn Long | `brands`, `categories`, `collections` | 15 | Kiểm thử |
| Trần Đức Văn | `products`, `product_images`, `collection_product`, `reviews`, `messages` | 16 | Thiết kế cơ sở dữ liệu |

## 4.2 Thứ tự làm

| Bước | Việc | Phụ trách | Cần có trước |
|---|---|---|---|
| 1 | Khung Laravel, CSDL, dữ liệu mẫu | cả bốn, mỗi người phần bảng của mình | — |
| 2 | Khung trang, trang chủ | Hoàng Gia Bảo | 1 |
| 3 | Danh sách, lọc, tìm kiếm, chi tiết sản phẩm | Trần Đức Văn | 2 |
| 4 | Đăng ký, đăng nhập, phân quyền, hồ sơ | Hoàng Gia Bảo | 2 |
| 5 | Giỏ hàng, thanh toán | Nguyễn Hồng Anh | 3, 4 |
| 6 | Đơn hàng của khách | Hoàng Gia Bảo | 5 |
| 7 | Khung trang quản trị, tổng quan, danh mục | Hoàng Văn Long | 4 |
| 8 | Quản trị sản phẩm | Nguyễn Hồng Anh | 7 |
| 9 | Đánh giá; chat | Trần Đức Văn | 5, 7 |
| 10 | Quản trị người dùng | Hoàng Văn Long | 7 |
| 11 | Quản trị đơn hàng | Nguyễn Hồng Anh | 5, 7 |
| 12 | Thống kê, xuất Excel | Hoàng Văn Long | 11 |
| 13 | Kiểm thử tổng, hoàn thiện tài liệu | cả bốn | 12 |

## 4.3 Cách làm một chức năng

1. Đọc yêu cầu và trang cũ tương ứng, liệt kê lỗi cần sửa.
2. Route → controller → view → kiểm tra dữ liệu nhập → test.
3. Chạy `php artisan test`, mở trình duyệt xem lại.
4. Người phụ trách giảng lại, nhóm hỏi.
5. Commit và push: `bash scripts/git-nhom.sh <tài khoản> commit "..."`.
