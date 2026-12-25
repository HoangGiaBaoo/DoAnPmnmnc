# 6. Nhật ký làm việc

Ngày mới nhất ở trên, lấy theo `git log --format="%ad %s" --date=iso`.
Nhóm dùng chung một laptop nên làm lần lượt; cột *Phụ trách* ghi theo bảng phân công ở [docs/04](04-ke-hoach-phan-cong.md), không phải tài khoản commit.

## 26/12/2026

| Phụ trách | Việc |
|---|---|
| Trần Đức Văn | Đánh giá hiện ngay sau khi gửi, bỏ trang duyệt đánh giá; làm lại giao diện danh sách sản phẩm và bộ lọc |
| Hoàng Gia Bảo | Tách quản trị viên khỏi cửa hàng; trang Ảnh trang chủ: tải lên, thay, sắp thứ tự banner; giữ ảnh tải lên qua các lần triển khai; cập nhật báo cáo theo bản mới |
| Hoàng Văn Long | Đổi, gỡ ảnh danh mục ở trang Ảnh trang chủ |

**Vấn đề gặp phải**

| Triệu chứng | Nguyên nhân | Cách sửa |
|---|---|---|
| Test "tệp PHP đội lốt ảnh phải bị từ chối" báo đỏ dù web chặn đúng | `UploadedFile::fake()` đoán loại tệp theo tên, không đọc nội dung | Tạo tệp thật trên đĩa trong test |
| Quản trị viên không đổi được mật khẩu nếu chặn hết trang cửa hàng | Trang đổi mật khẩu nằm chung nhóm trang khách | Đưa ra nhóm dùng chung, làm form riêng trong khung quản trị |

## 25/12/2026

| Phụ trách | Việc |
|---|---|
| Nguyễn Hồng Anh | Căn giữa trang giỏ hàng trên màn hình rộng |
| Hoàng Gia Bảo | Báo cáo đồ án, tài liệu giải thích mã nguồn, cập nhật bảng phân công; đưa trang lên máy ảo bằng Docker, kiểm thử và triển khai tự động |

**Vấn đề gặp phải**

| Triệu chứng | Nguyên nhân | Cách sửa |
|---|---|---|
| Khối "Giỏ hàng của bạn đang trống" dạt sang trái, giỏ có hàng thì dàn sát hai mép | Khung giỏ là `display: flex` nên khối con duy nhất co lại; khung thiếu `max-width` và `margin: auto`. Trước đó chỉ xem ở 1366 px nên không thấy | Giới hạn 1200px và căn giữa khung, cho khối trống giãn hết chiều ngang; xem lại mọi trang ở 1707 px |
| Clone mới từ GitHub thì `php artisan test` báo lỗi, trên laptop vẫn xanh | `phpunit.xml` khai báo thư mục `tests/Unit` đang rỗng, Git không lưu thư mục rỗng | Bỏ khai báo đó; phát hiện nhờ kiểm thử tự động trên GitHub |
| Mở trang trên máy ảo bằng Chrome bị chặn dù máy chủ trả lời bình thường | Trình duyệt bản mới ưu tiên `https`, trang mới có `http` | Tạm thời bấm Tiếp tục; muốn hết hẳn phải mở cổng 443 và cài chứng chỉ |

## 24/12/2026

| Phụ trách | Việc |
|---|---|
| Hoàng Gia Bảo | Khung Laravel, layout, trang chủ, nhận tin; gộp khách hàng vào `users`; đăng ký, đăng nhập, quên mật khẩu, phân quyền, hồ sơ; theo dõi và hủy đơn; README |
| Nguyễn Hồng Anh | Bảng biến thể, giỏ hàng, đơn hàng; quản trị sản phẩm; giỏ hàng, thanh toán; quản trị đơn hàng; tài liệu chức năng và route |
| Hoàng Văn Long | Bảng thương hiệu, danh mục, bộ sưu tập; layout quản trị, tổng quan, danh mục; thống kê, xuất Excel; quản trị người dùng; dữ liệu mẫu; tài liệu kiểm thử |
| Trần Đức Văn | Bảng sản phẩm, ảnh, đánh giá, tin nhắn; danh sách, lọc, tìm kiếm, chi tiết; đánh giá và duyệt đánh giá; chat; tài liệu thiết kế CSDL |

**Vấn đề gặp phải**

| Triệu chứng | Nguyên nhân | Cách sửa |
|---|---|---|
| Đơn từ hai sản phẩm trở lên bị lỗi khi đặt, test vẫn xanh | Quan hệ ảnh chính chưa nạp trước; test lúc đó chỉ đặt đơn một sản phẩm | Nạp bằng `with('product.mainImage')`, thêm ca đơn nhiều sản phẩm |
| Test này làm hỏng test khác | `$seed = true` ghi dữ liệu mẫu ngoài giao dịch của từng test | Gọi `$this->seed()` trong `setUp()` |
| Tìm kiếm với ký tự không phải UTF-8 báo lỗi 500 | Chuỗi hỏng đi thẳng vào truy vấn | Bỏ từ khóa không hợp lệ, thêm test |
| Đăng nhập nhanh ở đầu trang có thể quay về sai chỗ sau khi dùng gợi ý tìm kiếm | Laravel coi yêu cầu gợi ý là "trang vừa xem" | Gửi kèm header `X-Requested-With` |
| Form chat thiếu `@csrf` dù JavaScript đã gửi mã qua header | Bỏ sót khi viết | Thêm `@csrf`, phát hiện nhờ bộ kiểm quy tắc |

## Mẫu cho buổi sau

```
## dd/mm/yyyy
| Phụ trách | Việc |
**Vấn đề gặp phải**: triệu chứng · nguyên nhân · cách sửa
```
