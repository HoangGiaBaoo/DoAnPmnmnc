<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/** Ảnh quản trị viên tải lên, nằm ở storage/app/public và xem được qua đường dẫn /storage/... */
class PublicImage
{
    /** Tên tệp ngẫu nhiên, đuôi lấy theo nội dung thật của tệp chứ không theo tên người dùng đặt. */
    public static function store(UploadedFile $file, string $folder): string
    {
        $path = $file->store($folder, 'public');
        if ($path === false) {
            throw new RuntimeException("Không ghi được ảnh vào storage/app/public/$folder.");
        }

        return "storage/$path";
    }

    /** Chỉ xóa ảnh đã tải lên. Ảnh trong assets/ đi kèm mã nguồn nên giữ lại. */
    public static function delete(?string $image): void
    {
        if ($image !== null && str_starts_with($image, 'storage/')) {
            Storage::disk('public')->delete(substr($image, strlen('storage/')));
        }
    }

    /** Giới hạn thật: số nhỏ hơn giữa cấu hình cửa hàng và upload_max_filesize của PHP. */
    public static function maxKilobytes(): int
    {
        return (int) min(config('shop.max_image_kb'), UploadedFile::getMaxFilesize() / 1024);
    }
}
