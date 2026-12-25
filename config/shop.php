<?php

// Thông tin và quy tắc bán hàng dùng chung. Đổi ở đây, không viết cứng trong code.
return [
    'name' => 'TORANO',
    'hotline' => '0964942121',
    'fax' => '0904636356',
    'email' => 'cskh@torano.test',
    'address' => '55 Đ. Giải Phóng, Đồng Tâm, Hai Bà Trưng, Hà Nội',

    // Đơn từ mức này trở lên được miễn phí vận chuyển.
    'free_shipping_from' => 500_000,
    'shipping_fee' => 30_000,

    'products_per_page' => 12,
    'price_filter_max' => 3_000_000,
    'price_filter_step' => 50_000,
    // Trang "Sản phẩm mới" lấy bấy nhiêu sản phẩm thêm gần đây nhất.
    'new_products_limit' => 12,
    'max_quantity_per_item' => 99,
    'low_stock_threshold' => 5,
    // Dung lượng tối đa của ảnh tải lên ở trang quản trị (KB).
    'max_image_kb' => 5 * 1024,
];
