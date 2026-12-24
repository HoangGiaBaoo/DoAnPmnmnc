<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Ghi một trang tính .xlsx đơn giản. Tệp .xlsx thật ra là tệp zip chứa vài tệp XML,
 * nên không cần cài thêm thư viện. (Bản cũ xuất HTML đổi đuôi .xls, Excel mở ra báo tệp hỏng.)
 */
class XlsxWriter
{
    /**
     * @param  list<list<string|int>>  $rows  số ghi thành ô số để Excel cộng được, còn lại là ô chữ
     * @return string nội dung tệp
     */
    public static function make(array $rows, string $sheetName): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Không tạo được tệp Excel.');
        }

        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $spreadsheet = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $office = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $package = 'http://schemas.openxmlformats.org/package/2006';
        $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

        $zip->addFromString('[Content_Types].xml', "$head<Types xmlns=\"$package/content-types\">"
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            ."<Override PartName=\"/xl/workbook.xml\" ContentType=\"$type.sheet.main+xml\"/>"
            ."<Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"$type.worksheet+xml\"/></Types>");
        $zip->addFromString('_rels/.rels', "$head<Relationships xmlns=\"$package/relationships\">"
            ."<Relationship Id=\"rId1\" Type=\"$office/officeDocument\" Target=\"xl/workbook.xml\"/></Relationships>");
        $zip->addFromString('xl/_rels/workbook.xml.rels', "$head<Relationships xmlns=\"$package/relationships\">"
            ."<Relationship Id=\"rId1\" Type=\"$office/worksheet\" Target=\"worksheets/sheet1.xml\"/></Relationships>");
        $zip->addFromString('xl/workbook.xml', "$head<workbook xmlns=\"$spreadsheet\" xmlns:r=\"$office\"><sheets>"
            .'<sheet name="'.self::escape($sheetName).'" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', "$head<worksheet xmlns=\"$spreadsheet\">"
            .'<cols><col min="1" max="1" width="45" customWidth="1"/><col min="2" max="3" width="18" customWidth="1"/></cols>'
            .'<sheetData>'.implode('', array_map(self::row(...), $rows)).'</sheetData></worksheet>');
        $zip->close();

        $content = file_get_contents($path);
        unlink($path);

        return $content;
    }

    /** @param list<string|int> $cells */
    private static function row(array $cells): string
    {
        // Ô chữ luôn là inlineStr nên tên sản phẩm bắt đầu bằng "=" cũng không thành công thức.
        return '<row>'.implode('', array_map(fn ($value) => is_int($value)
            ? "<c><v>$value</v></c>"
            : '<c t="inlineStr"><is><t>'.self::escape($value).'</t></is></c>', $cells)).'</row>';
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
