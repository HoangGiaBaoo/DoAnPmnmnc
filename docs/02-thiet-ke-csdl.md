# 2. Thiết kế cơ sở dữ liệu

MySQL/MariaDB, `utf8mb4_unicode_ci`. 17 bảng, tạo bằng 17 migration trong `database/migrations`.

## 2.1 CSDL cũ sai gì và đã sửa thế nào

Bản cũ: 12 bảng SQL Server (`torano3`).

| # | Vấn đề ở bản cũ | Hậu quả | Cách sửa |
|---|---|---|---|
| 1 | Hai bảng người dùng `Customers` và `Users` | Đánh giá trỏ vào bảng không ai dùng | Gộp thành `users` |
| 2 | Mật khẩu lưu nguyên văn | Lộ CSDL là lộ hết mật khẩu | Băm bcrypt (cast `hashed`) |
| 3 | `Cart.SessionID` là chuỗi chứa id người dùng, không khóa ngoại, không duy nhất | Giỏ hàng trùng dòng, dữ liệu rác | `cart_items` có hai khóa ngoại, duy nhất (người dùng, biến thể) |
| 4 | `Cart` lưu lặp màu, size, sản phẩm bên cạnh biến thể | Hai nơi có thể khác nhau | Chỉ lưu `product_variant_id` |
| 5 | `OrderDetails` không có khóa ngoại sản phẩm, không lưu tên/SKU | Sửa hoặc xóa sản phẩm làm hỏng đơn cũ | Khóa ngoại cho phép trống + chụp lại tên, SKU, màu, size, ảnh, giá |
| 6 | `Products.StockQuantity` trùng với tồn của biến thể | 4 sản phẩm lệch số: PAN011 (15/30), PAN012 (25/35), BLT002 (30/0), BLT003 (35/0) | Bỏ cột, tồn kho chỉ nằm ở biến thể |
| 7 | Hai thắt lưng không có biến thể | Không thể mua | Thêm biến thể Đen, Nâu / Freesize với tổng tồn đã khai |
| 8 | `Categories.ParentCategoryID` không có khóa ngoại | Danh mục con mồ côi | Khóa ngoại tự trỏ, chặn xóa cha còn con |
| 9 | Danh mục ảo 17–22 viết cứng trong code | Lọc sai, thêm bộ sưu tập phải sửa code; tab Đồ Thể Thao trống | Bảng `collections` và bảng trung gian `collection_product` |
| 10 | `IsMainImage` cho phép nhiều ảnh chính hoặc không có ảnh nào | Trang danh sách báo lỗi | Ảnh có `sort_order` nhỏ nhất là ảnh đại diện |
| 11 | Tiền dùng lẫn `DECIMAL(18,2)` và `(18,0)` | Khó so sánh, làm tròn | Số nguyên đồng, không âm |
| 12 | Không ràng buộc giá, tồn, số lượng, tổng tiền | Tồn âm, giá bán lớn hơn giá gốc | `UNSIGNED` và `CHECK` |
| 13 | Trạng thái đơn là số 0–3, lý do hủy nối vào ghi chú, không có lịch sử | Không biết ai đổi, lúc nào | `ENUM` đọc được, cột `cancel_reason`, bảng `order_status_histories` |
| 14 | `SupportMessages` viết cứng admin có id = 2 | Chỉ một admin trả lời được | `messages.customer_id` xác định cuộc trò chuyện, admin nào cũng trả lời được |
| 15 | Không có index cho cột lọc, không có slug | Chậm khi nhiều dữ liệu, URL khó đọc | Index theo truy vấn thật, `slug` duy nhất |
| 16 | 37/140 dòng ảnh trỏ tới link đã chết (kiểm ngày 24/12/2026) | Ảnh vỡ | Bỏ khi chuyển dữ liệu; mọi sản phẩm còn ít nhất 1 ảnh |

Dữ liệu mang sang: 16 danh mục, 28 sản phẩm, 259 biến thể cũ + 4 biến thể mới, 103 ảnh; tên màu đổi sang tiếng Việt.
Một số cặp sản phẩm vẫn dùng chung ảnh như bản cũ (JKT006–JKT009, PAN001–PAN010, PAN005–PAN008, PAN006–PAN012).

## 2.2 ERD

```mermaid
erDiagram
    users ||--o{ cart_items : "có"
    users ||--o{ orders : "đặt"
    users ||--o{ reviews : "viết"
    users ||--o{ messages : "trò chuyện"
    users |o--o{ order_status_histories : "thực hiện"
    categories |o--o{ categories : "cha - con"
    categories ||--o{ products : "chứa"
    brands |o--o{ products : "thuộc"
    collections ||--o{ collection_product : ""
    products ||--o{ collection_product : ""
    products ||--o{ product_images : "có"
    products ||--o{ product_variants : "có"
    products ||--o{ reviews : "nhận"
    products |o--o{ order_items : "xuất hiện trong"
    product_variants ||--o{ cart_items : "nằm trong"
    product_variants |o--o{ order_items : "được mua"
    orders ||--|{ order_items : "gồm"
    orders ||--|{ order_status_histories : "ghi lại"

    users {
        bigint id PK
        varchar email UK
        varchar name
        varchar phone
        varchar address
        enum gender
        date birthday
        varchar password "bcrypt"
        enum role "admin, customer"
        boolean is_active
    }
    categories {
        bigint id PK
        bigint parent_id FK
        varchar name
        varchar slug UK
        varchar image
        smallint sort_order
    }
    brands {
        bigint id PK
        varchar name UK
    }
    collections {
        bigint id PK
        varchar name UK
        varchar slug UK
        smallint sort_order
    }
    collection_product {
        bigint collection_id PK, FK
        bigint product_id PK, FK
    }
    products {
        bigint id PK
        bigint category_id FK
        bigint brand_id FK
        varchar code UK
        varchar name
        varchar slug UK
        int original_price
        int sale_price
        varchar material
        varchar fit_type
        varchar origin
        text description
        boolean is_active
        timestamp deleted_at "xóa mềm"
    }
    product_images {
        bigint id PK
        bigint product_id FK
        varchar url
        tinyint sort_order "nhỏ nhất là ảnh chính"
    }
    product_variants {
        bigint id PK
        bigint product_id FK
        varchar color "UK cùng product_id, size"
        varchar size
        varchar sku UK
        int stock
        int extra_price
        boolean is_active
    }
    cart_items {
        bigint id PK
        bigint user_id FK "UK cùng variant"
        bigint product_variant_id FK
        smallint quantity
    }
    orders {
        bigint id PK
        varchar code UK
        bigint user_id FK
        varchar receiver_name
        varchar receiver_phone
        varchar receiver_address
        int subtotal
        int shipping_fee
        int total
        enum status
        varchar cancel_reason
        timestamp completed_at
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        bigint product_variant_id FK
        varchar product_name "chụp lúc mua"
        varchar sku
        varchar color
        varchar size
        int unit_price
        smallint quantity
    }
    order_status_histories {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        varchar from_status
        varchar to_status
        varchar note
    }
    reviews {
        bigint id PK
        bigint product_id FK "UK cùng user_id"
        bigint user_id FK
        tinyint rating "1-5"
        varchar content
    }
    messages {
        bigint id PK
        bigint customer_id FK
        bigint sender_id FK
        varchar body
        timestamp read_at
    }
    newsletter_subscribers {
        bigint id PK
        varchar email UK
    }
    banners {
        bigint id PK
        varchar image "đường dẫn ảnh"
        smallint sort_order "nhỏ hiện trước"
    }
```

Còn bảng `password_reset_tokens` (email, token, created_at) của Laravel phục vụ quên mật khẩu.

## 2.3 Quy tắc khi xóa

| Xóa | Kết quả |
|---|---|
| Sản phẩm | Xóa mềm: ẩn khỏi cửa hàng, đơn cũ và đánh giá còn nguyên |
| Danh mục còn sản phẩm / còn con | Bị chặn (`RESTRICT`) |
| Người dùng đã có đơn | Bị chặn, chỉ khóa tài khoản |
| Biến thể | Mất khỏi giỏ hàng (`CASCADE`); đơn cũ giữ thông tin đã chụp (`SET NULL`) |
| Đơn hàng | Không có chức năng xóa đơn |

## 2.4 Ràng buộc đã thử trên MariaDB 10.4

Giá bán > giá gốc · tồn kho âm · trùng màu + size · xóa danh mục còn sản phẩm · xóa khách đã có đơn ·
`total ≠ subtotal + shipping_fee` · đánh giá 6 sao · giỏ hàng số lượng 0: **cả 8 trường hợp đều bị CSDL từ chối** (24/12/2026).

## 2.5 Vài điểm về chuẩn hóa

- Các bảng ở dạng chuẩn 3, trừ `order_items` **cố ý** lưu lặp tên, giá, màu, size: đó là chứng từ tại thời điểm mua.
- `orders.total` suy ra được từ hai cột kia nhưng vẫn lưu để thống kê nhanh, có `CHECK` giữ cho khớp.
