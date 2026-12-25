# Image chạy thật của TORANO: Apache + PHP + mã nguồn. Phát triển trên máy vẫn dùng XAMPP như cũ.

# ---- Bước 1: tải thư viện, bỏ các gói chỉ dùng khi phát triển ----
FROM composer:2 AS vendor
WORKDIR /app
# Chép riêng hai tệp này trước để lần build sau dùng lại thư viện đã tải khi chỉ đổi mã nguồn.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist --ignore-platform-req=ext-zip
COPY app app
COPY database database
RUN composer dump-autoload --no-dev --no-scripts --optimize

# ---- Bước 2: image chạy ----
FROM php:8.5-apache
LABEL org.opencontainers.image.source="https://github.com/HoangGiaBaoo/DoAnPmnmnc"

# pdo_mysql để nối CSDL, zip để xuất báo cáo Excel, rewrite để mọi URL đi qua public/index.php.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql zip \
    && a2enmod rewrite \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/php.ini /usr/local/etc/php/conf.d/torano.ini
COPY deploy/entrypoint.sh /usr/local/bin/torano-entrypoint

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor vendor

# Mã nguồn thuộc root nên trang web không tự sửa được code; chỉ hai thư mục này cho phép ghi.
RUN rm -rf deploy \
    && mkdir -p storage/app/public storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && chown -R www-data:www-data storage bootstrap/cache \
    && ln -s ../storage/app/public public/storage \
    && chmod +x /usr/local/bin/torano-entrypoint

EXPOSE 80
ENTRYPOINT ["torano-entrypoint"]
CMD ["apache2-foreground"]
