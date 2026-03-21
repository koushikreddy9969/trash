<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        //  Normal Users (5)
        User::create(['name' => 'User 1', 'email' => 'user1@example.com', 'phone' => '9000000001']);
        User::create(['name' => 'User 2', 'email' => 'user2@example.com', 'phone' => '9000000002']);
        User::create(['name' => 'User 3', 'email' => 'user3@example.com', 'phone' => '9000000003']);
        User::create(['name' => 'User 4', 'email' => 'user4@example.com', 'phone' => '9000000004']);
        User::create(['name' => 'User 5', 'email' => 'user5@example.com', 'phone' => '9000000005']);

        //  Riders (5)
        User::create(['name' => 'Rider 1', 'email' => 'rider1@example.com', 'phone' => '9000000011']);
        User::create(['name' => 'Rider 2', 'email' => 'rider2@example.com', 'phone' => '9000000012']);
        User::create(['name' => 'Rider 3', 'email' => 'rider3@example.com', 'phone' => '9000000013']);
        User::create(['name' => 'Rider 4', 'email' => 'rider4@example.com', 'phone' => '9000000014']);
        User::create(['name' => 'Rider 5', 'email' => 'rider5@example.com', 'phone' => '9000000015']);

        //  Admins (5)
        User::create(['name' => 'Admin 1', 'email' => 'admin1@example.com', 'phone' => '9000000021']);
        User::create(['name' => 'Admin 2', 'email' => 'admin2@example.com', 'phone' => '9000000022']);
        User::create(['name' => 'Admin 3', 'email' => 'admin3@example.com', 'phone' => '9000000023']);
        User::create(['name' => 'Admin 4', 'email' => 'admin4@example.com', 'phone' => '9000000024']);
        User::create(['name' => 'Admin 5', 'email' => 'admin5@example.com', 'phone' => '9000000025']);
    }
}