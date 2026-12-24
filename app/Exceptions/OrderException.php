<?php

namespace App\Exceptions;

use RuntimeException;

/** Lỗi nghiệp vụ khi mua hàng hoặc xử lý đơn. Nội dung là tiếng Việt, hiện thẳng cho người dùng. */
class OrderException extends RuntimeException {}
