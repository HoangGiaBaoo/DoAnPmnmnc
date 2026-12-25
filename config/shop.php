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
    // Bộ lọc hiện sẵn bấy nhiêu màu, còn lại nằm sau nút "Xem thêm".
    'filter_colors_shown' => 10,
    // Mã màu để vẽ chấm tròn cạnh tên màu. Màu chưa có ở đây vẫn lọc được, chỉ hiện chấm xám sọc.
    'color_codes' => [
        'Đen' => '#1a1a1a', 'Đen denim' => '#23272e', 'Trắng' => '#ffffff', 'Kem' => '#f5ecd7', 'Be' => '#dcc9a6',
        'Xám' => '#8e9196', 'Xám nhạt' => '#c9ccd1', 'Xám đậm' => '#55585d', 'Xám than' => '#3b3e43', 'Bạc' => '#c0c0c0',
        'Xanh navy' => '#1f2a4d', 'Navy đậm' => '#141b34', 'Xanh đậm' => '#1b3a6b', 'Xanh dương' => '#2f6fb7', 'Xanh denim' => '#4a6a8f',
        'Xanh lá' => '#3f8f4f', 'Xanh lá đậm' => '#1f5a35', 'Xanh olive' => '#6b6b3a', 'Xanh ngọc' => '#2a9d8f',
        'Nâu' => '#6f4a2f', 'Nâu lạc đà' => '#b98a56', 'Khaki' => '#b8a57c', 'Khaki đậm' => '#8f7d54',
        'Vàng' => '#f0c22e', 'Vàng kim' => '#c9a227', 'Vàng mù tạt' => '#c8961e', 'Cam' => '#e6792b',
        'Đỏ' => '#cc2229', 'Đỏ đô' => '#6d1a2b', 'Đỏ ruby' => '#9b1238',
    ],
    'max_quantity_per_item' => 99,
    'low_stock_threshold' => 5,
    // Dung lượng tối đa của ảnh tải lên ở trang quản trị (KB).
    'max_image_kb' => 5 * 1024,
];
