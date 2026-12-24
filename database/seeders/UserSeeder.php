<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Tài khoản demo. Mật khẩu ghi trong README, chỉ dùng trên máy cá nhân. */
    public function run(): void
    {
        $this->createUser('Quản trị viên', 'admin@torano.test', 'Admin@123', 'admin');

        $this->createUser('Nguyễn Văn An', 'khach@torano.test', 'Khach@123');
        $this->createUser('Trần Thị Bình', 'binh@torano.test', 'Khach@123');
        $this->createUser('Lê Minh Cường', 'cuong@torano.test', 'Khach@123');
    }

    private function createUser(string $name, string $email, string $password, string $role = 'customer'): void
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'phone' => '0900000000',
            'address' => '55 Giải Phóng, Hai Bà Trưng, Hà Nội',
            'gender' => 'male',
        ]);
        $user->role = $role;
        $user->save();
    }
}
