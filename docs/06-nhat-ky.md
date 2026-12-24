# 6. Nhật ký làm việc

Ngày mới nhất ở trên. Đối chiếu với `git log --format="%an %ad %s" --date=iso`.
Nhóm dùng chung một laptop nên làm lần lượt; cột *Phụ trách* là tài khoản đã commit phần đó.

## 25/12/2026

| Phụ trách | Việc |
|---|---|
| hoanglongchatchoi | Căn giữa trang giỏ hàng trên màn hình rộng |

**Vấn đề gặp phải**

| Triệu chứng | Nguyên nhân | Cách sửa |
|---|---|---|
| Khối "Giỏ hàng của bạn đang trống" dạt sang trái, giỏ có hàng thì dàn sát hai mép | Khung giỏ là `display: flex` nên khối con duy nhất co lại; khung thiếu `max-width` và `margin: auto`. Trước đó chỉ xem ở 1366 px nên không thấy | Giới hạn 1200px và căn giữa khung, cho khối trống giãn hết chiều ngang; xem lại mọi trang ở 1707 px |

## 24/12/2026

| Phụ trách | Việc |
|---|---|
| hoanggiabaoo | Khung Laravel; bảng thương hiệu, danh mục, bộ sưu tập; layout, trang chủ, nhận tin; layout quản trị, tổng quan, danh mục; thống kê, xuất Excel; README |
| saker205 | Bảng sản phẩm, biến thể, ảnh, đánh giá; danh sách, lọc, tìm kiếm, chi tiết; quản trị sản phẩm; đánh giá và duyệt đánh giá |
| hachatchoi | Gộp khách hàng vào `users`, bảng tin nhắn; đăng ký, đăng nhập, quên mật khẩu, hồ sơ; quản trị người dùng; chat; tài liệu chức năng và route |
| hoanglongchatchoi | Bảng giỏ hàng, đơn hàng, lịch sử trạng thái; giỏ hàng, thanh toán, theo dõi và hủy đơn; quản trị đơn hàng; tài liệu kiểm thử |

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
