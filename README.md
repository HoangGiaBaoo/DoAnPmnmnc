# TORANO — Website bán thời trang nam

Đồ án môn Phát triển phần mềm mã nguồn mở. Laravel 13, Blade, MySQL/MariaDB.

**Khách**: xem, lọc, tìm sản phẩm · giỏ hàng · đặt hàng COD · theo dõi, hủy đơn · đánh giá · chat với cửa hàng.
**Quản trị**: tổng quan · sản phẩm · danh mục · đơn hàng · người dùng · đánh giá · chat · thống kê, xuất Excel.

## Cài đặt

Cần có: PHP 8.3 trở lên (bật `pdo_mysql`, `mbstring`, `zip`), Composer, MySQL 8 hoặc MariaDB 10.4 trở lên (XAMPP dùng được). Không cần Node.js.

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
| Không thấy ảnh sản phẩm | Ảnh lấy từ máy chủ ngoài, cần có mạng |
| Không nhận được email đặt lại mật khẩu | Môi trường thử ghi email vào `storage/logs/laravel.log`, mở tệp đó lấy đường dẫn |

## Tài liệu

1. [Phân tích yêu cầu](docs/01-phan-tich-yeu-cau.md)
2. [Thiết kế cơ sở dữ liệu](docs/02-thiet-ke-csdl.md)
3. [Chức năng, route, phân quyền](docs/03-chuc-nang-va-route.md)
4. [Kế hoạch và phân công](docs/04-ke-hoach-phan-cong.md)
5. [Kiểm thử, bảo mật, kịch bản demo](docs/05-kiem-thu.md)
6. [Nhật ký làm việc](docs/06-nhat-ky.md)

## Thành viên

| Tài khoản GitHub | Mảng phụ trách |
|---|---|
| HoangGiaBaoo | Giao diện chung, danh mục, thống kê |
| SAKER205 | Sản phẩm, đánh giá |
| hachatchoi | Tài khoản, người dùng, chat |
| hoanglongchatchoi | Giỏ hàng, đặt hàng, đơn hàng |
