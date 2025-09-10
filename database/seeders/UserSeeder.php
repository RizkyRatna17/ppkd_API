<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' =>'admin@gmail.com',
                'password' => '12345678'
            ],
            [
                'name' => 'Li Xian',
                'email' =>'lixian@gmail.com',
                'password' => '12345678'
            ],
            [
                 'name' => 'Zhang Ling He',
                'email' =>'zhang@gmail.com',
                'password' => '12345678'
            ],
            [
                 'name' => 'Zao Yiran',
                'email' =>'zao@gmail.com',
                'password' => '12345678'
            ],
            [
                 'name' => 'Yuan',
                'email' =>'yuan@gmail.com',
                'password' => '12345678'
            ]
            ];
        User::insert($users);
    }
}
