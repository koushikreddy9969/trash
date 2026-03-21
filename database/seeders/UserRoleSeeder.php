<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\User;
use Src\Models\Role;
use Src\Models\UserRole;
use Src\Http\Enum\RoleEnum;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Role::where('name', RoleEnum::CUSTOMER->value)->firstOrFail();
        $rider = Role::where('name', RoleEnum::RIDER->value)->firstOrFail();
        $admin = Role::where('name', RoleEnum::PETROL_STATION_ADMIN->value)->firstOrFail();

        $users = User::all();

        foreach ($users as $index => $user) {

            if ($index < 5) {
                // Users 1–5 → CUSTOMER
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $customer->id
                ]);

            } elseif ($index < 10) {
                // Users 6–10 → RIDER
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $rider->id
                ]);

            } else {
                // Users 11–15 → ADMIN
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $admin->id
                ]);
            }
        }
    }
}