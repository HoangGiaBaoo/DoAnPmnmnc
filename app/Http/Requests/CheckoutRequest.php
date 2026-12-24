<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'receiver_name' => ['required', 'string', 'max:100'],
            'receiver_phone' => ['required', 'string', 'regex:/^0[0-9]{9,10}$/'],
            'receiver_email' => ['required', 'string', 'email', 'max:100'],
            'receiver_address' => ['required', 'string', 'min:10', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
            'item' => ['nullable', 'integer'],
            // Chỉ để so với số server tự tính, không dùng để ghi vào đơn.
            'expected_total' => ['required', 'integer'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'receiver_name' => 'họ và tên',
            'receiver_phone' => 'số điện thoại',
            'receiver_email' => 'email',
            'receiver_address' => 'địa chỉ',
            'note' => 'ghi chú',
        ];
    }

    /** @return array<string, string|null> */
    public function receiver(): array
    {
        return $this->safe()->only(['receiver_name', 'receiver_phone', 'receiver_email', 'receiver_address', 'note']);
    }
}
