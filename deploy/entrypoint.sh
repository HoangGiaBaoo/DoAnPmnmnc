#!/bin/sh
# Chạy mỗi lần container khởi động, trước Apache.
set -e

# Volume phiên đăng nhập và ảnh tải lên có thể vừa được tạo và thuộc root.
chown www-data:www-data storage/framework/sessions storage/app/public

# Chạy bằng www-data để tệp cache sinh ra thì Apache ghi lại được.
# migrate chỉ chạy migration chưa có, không xóa dữ liệu. CSDL chưa sẵn sàng thì lỗi và Docker tự khởi động lại.
su -s /bin/sh www-data -c 'php artisan migrate --force && php artisan optimize'

exec "$@"
