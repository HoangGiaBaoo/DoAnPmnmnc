# TORANO — Website bán thời trang nam

Học phần: Đồ án Phần mềm nguồn mở nâng cao. Laravel 13, Blade, MySQL/MariaDB.

Bản chạy thật: <http://221.121.0.89> (tài khoản khách như bên dưới; mật khẩu quản trị hỏi nhóm).

**Khách**: xem, lọc, tìm sản phẩm · giỏ hàng · đặt hàng COD · theo dõi, hủy đơn · đánh giá · chat với cửa hàng.
**Quản trị**: tổng quan · sản phẩm · danh mục · đơn hàng · người dùng · ảnh trang chủ · chat · thống kê, xuất Excel.

## Cài đặt

Cần có: PHP 8.4 trở lên (bật `pdo_mysql`, `mbstring`, `zip`), Composer, MySQL 8 hoặc MariaDB 10.4 trở lên (XAMPP dùng được). Không cần Node.js.

```bash
git clone https://github.com/HoangGiaBaoo/DoAnPmnmnc.git
cd DoAnPmnmnc
composer install
```

Tạo tệp cấu hình: `copy .env.example .env` (Command Prompt) hoặc `cp .env.example .env` (PowerShell, Git Bash, macOS, Linux). Rồi:

```bash
php artisan key:generate
```

Bật MySQL trong XAMPP, tạo CSDL trống bằng phpMyAdmin:

```sql
CREATE DATABASE torano CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

MySQL có mật khẩu hoặc khác cổng thì sửa `DB_*` trong `.env`. Sau đó:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Mở <http://localhost:8000>.

## Tài khoản dùng thử

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin@torano.test` | `Admin@123` |
| Khách hàng | `khach@torano.test`, `binh@torano.test`, `cuong@torano.test` | `Khach@123` |

Trang quản trị: `/admin`. Các tài khoản này chỉ để demo, đưa lên mạng thật thì phải đổi.

## Lệnh hay dùng

| Lệnh | Việc |
|---|---|
| `php artisan test` | Chạy toàn bộ kiểm thử (không đụng CSDL thật) |
| `php artisan migrate:fresh --seed` | **Xóa hết** dữ liệu, tạo lại dữ liệu mẫu |
| `php artisan route:list --except-vendor` | Danh sách route |

## Lỗi hay gặp

| Lỗi | Cách xử lý |
|---|---|
| `could not find driver` | Bỏ dấu `;` trước `extension=pdo_mysql` trong `php.ini` |
| `composer install` báo thiếu `ext-zip` | Bỏ dấu `;` trước `extension=zip` trong `php.ini` |
| `Connection refused` | Chưa bật MySQL, hoặc sai `DB_PORT` |
| `Unknown database 'torano'` | Chưa tạo CSDL ở bước trên |
| `No application encryption key` | Chạy `php artisan key:generate` |
| Ảnh banner, danh mục vừa tải lên không hiện | Chưa chạy `php artisan storage:link` |
| Không thấy ảnh sản phẩm | Ảnh lấy từ máy chủ ngoài, cần có mạng |
| Không nhận được email đặt lại mật khẩu | Môi trường thử ghi email vào `storage/logs/laravel.log`, mở tệp đó lấy đường dẫn |

## Tài liệu

1. [Phân tích yêu cầu](docs/01-phan-tich-yeu-cau.md)
2. [Thiết kế cơ sở dữ liệu](docs/02-thiet-ke-csdl.md)
3. [Chức năng, route, phân quyền](docs/03-chuc-nang-va-route.md)
4. [Kế hoạch và phân công](docs/04-ke-hoach-phan-cong.md)
5. [Kiểm thử, bảo mật, kịch bản demo](docs/05-kiem-thu.md)
6. [Nhật ký làm việc](docs/06-nhat-ky.md)
7. [Triển khai](docs/07-trien-khai.md)

## Thành viên

| Họ tên | Tài khoản GitHub | Phụ trách |
|---|---|---|
| Nguyễn Hồng Anh | hachatchoi | Quản lý sản phẩm, giỏ hàng, đặt hàng, xử lý đơn |
| Hoàng Gia Bảo | HoangGiaBaoo | Trang chủ, đăng ký/đăng nhập, phân quyền, hồ sơ, đơn hàng của khách |
| Hoàng Văn Long | hoanglongchatchoi | Khung quản trị, danh mục, thống kê, người dùng |
| Trần Đức Văn | SAKER205 | Danh sách và chi tiết sản phẩm, đánh giá, chat |

Chi tiết: [Kế hoạch và phân công](docs/04-ke-hoach-phan-cong.md).
