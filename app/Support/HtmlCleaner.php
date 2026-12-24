<?php

namespace App\Support;

/** Lọc mô tả sản phẩm trước khi lưu, vì trang chi tiết in nguyên HTML bằng {!! !!}. */
class HtmlCleaner
{
    private const TAGS = 'p|br|strong|b|em|i|u|ul|ol|li|h3|h4';

    /**
     * Cách làm: biến MỌI thứ thành chữ thường trước, rồi chỉ mở lại các thẻ trong danh sách, không kèm thuộc tính.
     * Nhờ vậy <script>, onclick="...", thẻ viết dở đều không thể thành mã chạy được.
     */
    public static function clean(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return null;
        }

        $html = preg_replace('#<(script|style)\b.*?</\1\s*>#is', '', $html);
        $html = preg_replace('#<(/?)('.self::TAGS.')\b[^<>]*>#i', '<$1$2>', $html);
        $text = htmlspecialchars($html, ENT_QUOTES, 'UTF-8', false);
        $clean = preg_replace('#&lt;(/?)('.self::TAGS.')&gt;#i', '<$1$2>', $text);

        // Gõ chữ thường không có thẻ: giữ chỗ xuống dòng.
        return str_contains($clean, '<') ? $clean : '<p>'.nl2br($clean, false).'</p>';
    }
}
