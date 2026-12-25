<?php

namespace App\Http\Requests;

use App\Support\PublicImage;
use Illuminate\Foundation\Http\FormRequest;

class HomeImageRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            // Sửa banner thì có thể chỉ đổi thứ tự, không bắt buộc chọn ảnh mới.
            'image' => [$this->route('banner') ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.PublicImage::maxKilobytes()],
            'sort_order' => ['sometimes', 'required', 'integer', 'between:1,999'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $tooBig = 'Ảnh vượt quá '.round(PublicImage::maxKilobytes() / 1024, 1).' MB, vui lòng chọn ảnh nhẹ hơn.';

        return [
            'image.required' => 'Vui lòng chọn ảnh.',
            'image.image' => 'Tệp vừa chọn không phải là ảnh.',
            'image.mimes' => 'Chỉ nhận ảnh JPG, PNG hoặc WebP.',
            'image.max' => $tooBig,
            'image.uploaded' => $tooBig,
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['sort_order' => 'thứ tự'];
    }
}
