<?php

return [
    'after' => ':Attribute phải sau ngày :date.',
    'array' => ':Attribute không hợp lệ.',
    'before' => ':Attribute phải trước hôm nay.',
    'between' => [
        'numeric' => ':Attribute phải từ :min đến :max.',
        'string' => ':Attribute phải từ :min đến :max ký tự.',
    ],
    'boolean' => ':Attribute không hợp lệ.',
    'confirmed' => ':Attribute nhập lại không khớp.',
    'current_password' => 'Mật khẩu hiện tại không đúng.',
    'date' => ':Attribute không phải là ngày hợp lệ.',
    'distinct' => ':Attribute bị trùng.',
    'email' => 'Email không đúng định dạng.',
    'enum' => ':Attribute không hợp lệ.',
    'exists' => ':Attribute không tồn tại.',
    'in' => ':Attribute không hợp lệ.',
    'integer' => ':Attribute phải là số nguyên.',
    'lte' => ['numeric' => ':Attribute không được lớn hơn :value.'],
    'max' => [
        'array' => ':Attribute không được quá :max mục.',
        'numeric' => ':Attribute không được lớn hơn :max.',
        'string' => ':Attribute không được quá :max ký tự.',
    ],
    'min' => [
        'array' => ':Attribute phải có ít nhất :min mục.',
        'numeric' => ':Attribute phải từ :min trở lên.',
        'string' => ':Attribute phải có ít nhất :min ký tự.',
    ],
    'password' => [
        'letters' => ':Attribute phải có chữ cái.',
        'numbers' => ':Attribute phải có chữ số.',
    ],
    'regex' => ':Attribute không đúng định dạng.',
    'required' => 'Vui lòng nhập :attribute.',
    'string' => ':Attribute không hợp lệ.',
    'unique' => ':Attribute đã được sử dụng.',
    'url' => ':Attribute phải là đường dẫn bắt đầu bằng http:// hoặc https://.',

    'custom' => [
        'phone' => ['regex' => 'Số điện thoại phải có 10–11 chữ số và bắt đầu bằng 0.'],
        'receiver_phone' => ['regex' => 'Số điện thoại phải có 10–11 chữ số và bắt đầu bằng 0.'],
    ],

    'attributes' => [
        'name' => 'họ và tên',
        'email' => 'email',
        'phone' => 'số điện thoại',
        'address' => 'địa chỉ',
        'gender' => 'giới tính',
        'birthday' => 'ngày sinh',
        'password' => 'mật khẩu',
        'current_password' => 'mật khẩu hiện tại',
        'quantity' => 'số lượng',
    ],
];
