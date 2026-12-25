# 7. Triển khai

Trang chạy thật: **http://221.121.0.89** (máy ảo Ubuntu 24.04, 2 vCPU, 6 GB RAM).

## 7.1 Các thành phần

| Container | Image | Việc |
|---|---|---|
| `app` | `ghcr.io/hoanggiabaoo/doanpmnmnc` | Apache + PHP 8.5 + mã nguồn, cổng 80 |
| `mysql` | `mysql:8.0` | Cơ sở dữ liệu, **không mở cổng ra ngoài** |

| Tệp trong repo | Việc |
|---|---|
| `Dockerfile`, `.dockerignore` | Đóng gói trang web; chỉ chép những gì cần để chạy |
| `deploy/docker-compose.prod.yml` | Khai báo hai container, giới hạn bộ nhớ, kiểm tra sức khỏe |
| `deploy/entrypoint.sh` | Mỗi lần khởi động: chạy migration còn thiếu, tạo cache, rồi mở Apache |
| `deploy/deploy.sh` | Kéo bản mới, khởi động, chờ trang khỏe, xóa bản quá cũ |
| `.github/workflows/ci-cd.yml` | Tự động: kiểm thử → build → triển khai |

Trên máy ảo mọi thứ nằm ở `~/torano`. Mật khẩu CSDL và `APP_KEY` sinh ngẫu nhiên tại chỗ, lưu trong `~/torano/.env`,
**không có trong repo hay GitHub**.
Ba ổ dữ liệu giữ lại qua các lần triển khai: `mysql-data` (CSDL), `sessions` (phiên đăng nhập), `uploads` (ảnh tải lên).

## 7.2 Một lần push đi qua những bước nào

```
push lên main → php artisan test → build image → máy ảo kéo image → migrate → /up báo khỏe
```

- Test đỏ thì dừng, máy ảo giữ bản đang chạy. Chỉ sửa tài liệu thì không triển khai.
- Cần secret `VPS_SSH_KEY` trên GitHub. Chưa có secret thì vẫn kiểm thử và build, chỉ bỏ qua bước cuối.
- Trang gián đoạn một lúc khi đổi bản, nên **đang demo thì đừng push**.

## 7.3 Khác gì so với chạy trên máy

| | Trên máy | Chạy thật |
|---|---|---|
| Khi có lỗi | Hiện chi tiết (`APP_DEBUG=true`) | Trang lỗi tiếng Việt, chi tiết chỉ nằm trong log |
| CSDL | MariaDB của XAMPP | MySQL 8, tài khoản riêng, không dùng `root` |
| Mật khẩu quản trị | `Admin@123` | Mật khẩu ngẫu nhiên, vì repo công khai |
| Log, email đặt lại mật khẩu | `storage/logs/laravel.log` | `docker compose logs app` |

## 7.4 Thao tác thường gặp

```bash
ssh deploy@221.121.0.89
cd ~/torano
docker compose ps                            # trạng thái
docker compose logs --tail=50 app            # log trang web
cat mat-khau-admin.txt                       # mật khẩu admin@torano.test lúc cài đặt
IMAGE_TAG=<bản cũ> docker compose up -d      # quay về bản cũ, xem các bản: docker images
docker compose cp app:/var/www/html/storage/app/public ./anh-tai-len   # sao lưu ảnh banner, danh mục
docker compose exec -T mysql sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" torano' > torano.sql   # sao lưu
```

`docker compose down -v` **xóa sạch CSDL và ảnh đã tải lên**, không lấy lại được. Dữ liệu mẫu chỉ nạp một lần lúc cài đặt
(`php artisan db:seed --force`), các lần triển khai sau không đụng tới dữ liệu.

## 7.5 Giới hạn đã biết

- Trang chạy `http`, chưa có `https`. Chrome và Edge bản mới có thể hiện cảnh báo "kết nối không an toàn" ở lần đầu,
  bấm **Tiếp tục** để vào. Muốn hết cảnh báo thì phải mở cổng 443 và cài chứng chỉ.
- Chưa có máy chủ gửi thư: khách dùng "Quên mật khẩu" không nhận được email.
