<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {

    public function run(): void {
        $users = [
            [
                'name'     => 'Admin User',
                'role'     => 'admin',
                'email'    => 'admin@example.com',
                'phone'    => '01700000002',
                'password' => '12345678',
                'image'    => null,
            ],
            [
                'name'     => 'Editor User',
                'role'     => 'editor',
                'email'    => 'editor@example.com',
                'phone'    => '01700000003',
                'password' => '12345678',
                'image'    => null,
            ],
        ];

        foreach($users as $user) {
            $user['password'] = Hash::make($user['password']);
            User::create($user);
        }
    }
}
