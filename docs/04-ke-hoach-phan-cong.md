# 4. Kế hoạch và phân công

Nhóm 4 người dùng chung một laptop nên làm **lần lượt**: cả nhóm ngồi cùng màn hình, chức năng của ai thì người đó phụ trách,
giải thích lại cho nhóm và commit bằng tài khoản của mình.

## 4.1 Phân công

Chia theo chiều dọc: ai cũng có phần CSDL, trang khách, trang quản trị, kiểm thử và phần để trình bày.

| | hoanggiabaoo | saker205 | hachatchoi | hoanglongchatchoi |
|---|---|---|---|---|
| **Mảng** | Giao diện chung, thống kê | Sản phẩm | Tài khoản | Đơn hàng |
| **CSDL** | brands, categories, collections, newsletter_subscribers | products, product_images, product_variants, collection_product, reviews | users, password_reset_tokens, messages | cart_items, orders, order_items, order_status_histories |
| **Trang khách** | Layout, trang chủ, đăng ký nhận tin | Danh sách, lọc, tìm kiếm, chi tiết, đánh giá | Đăng ký, đăng nhập, quên mật khẩu, hồ sơ, chat | Giỏ hàng, thanh toán, xem và hủy đơn |
| **Trang quản trị** | Layout, tổng quan, danh mục, thống kê, xuất Excel | Sản phẩm, duyệt đánh giá | Người dùng, trả lời chat | Xử lý đơn hàng |
| **Kiểm thử** | Trang chủ, danh mục, thống kê | Lọc, tìm kiếm, sản phẩm, đánh giá | Đăng nhập, phân quyền, chat | Giỏ hàng, đặt hàng, tồn kho |
| **Tài liệu** | Phân tích yêu cầu, README | Thiết kế CSDL | Chức năng và route | Kiểm thử |

## 4.2 Thứ tự làm

| Bước | Việc | Phụ trách | Cần có trước |
|---|---|---|---|
| 1 | Khung Laravel, CSDL, dữ liệu mẫu | cả bốn, mỗi người phần bảng của mình | — |
| 2 | Layout, trang chủ | hoanggiabaoo | 1 |
| 3 | Danh sách, lọc, tìm kiếm, chi tiết sản phẩm | saker205 | 2 |
| 4 | Đăng ký, đăng nhập, phân quyền, hồ sơ | hachatchoi | 2 |
| 5 | Giỏ hàng, thanh toán, đơn hàng của khách | hoanglongchatchoi | 3, 4 |
| 6 | Layout quản trị, tổng quan, danh mục | hoanggiabaoo | 4 |
| 7 | Quản trị sản phẩm; đánh giá | saker205 | 5, 6 |
| 8 | Quản trị người dùng; chat | hachatchoi | 6 |
| 9 | Quản trị đơn hàng | hoanglongchatchoi | 5, 6 |
| 10 | Thống kê, xuất Excel | hoanggiabaoo | 9 |
| 11 | Kiểm thử tổng, hoàn thiện tài liệu | cả bốn | 10 |

## 4.3 Cách làm một chức năng

1. Đọc yêu cầu và trang cũ tương ứng, liệt kê lỗi cần sửa.
2. Route → controller → view → kiểm tra dữ liệu nhập → test.
3. Chạy `php artisan test`, mở trình duyệt xem lại.
4. Người phụ trách giảng lại, nhóm hỏi.
5. Commit và push bằng tài khoản người phụ trách: `bash scripts/git-nhom.sh <tài khoản> commit "..."`.
