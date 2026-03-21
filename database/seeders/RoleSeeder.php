<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\Role;
use Src\Http\Enum\RoleEnum;

/**
 * Seeder for roles table.
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RoleEnum::cases() as $role) {
            Role::create([
                'name' => $role->value
            ]);
        }
    }
}