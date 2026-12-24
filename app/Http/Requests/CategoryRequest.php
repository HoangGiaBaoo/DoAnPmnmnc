<?php

namespace App\Http\Requests;

use App\Models\Category;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        /** @var Category|null $category */
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
            'parent_id' => [
                'nullable', 'integer',
                // Chỉ có hai cấp: cha phải là danh mục gốc và không phải chính nó.
                Rule::exists('categories', 'id')->whereNull('parent_id'),
                function (string $attribute, mixed $value, Closure $fail) use ($category) {
                    if ($category && (int) $value === $category->id) {
                        $fail('Danh mục không thể là cha của chính nó.');
                    } elseif ($category?->children()->exists()) {
                        $fail('Danh mục đang có danh mục con nên không thể chuyển thành danh mục con.');
                    }
                },
            ],
            'image' => ['nullable', 'string', 'max:255', 'regex:#^(https?://|assets/img/)[^\s<>"\']+$#'],
            'sort_order' => ['required', 'integer', 'between:0,999'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['image.regex' => 'Ảnh phải là đường dẫn http(s):// hoặc assets/img/...'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['name' => 'tên danh mục', 'parent_id' => 'danh mục cha', 'image' => 'ảnh', 'sort_order' => 'thứ tự'];
    }
}
