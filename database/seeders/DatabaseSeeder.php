<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        User::firstOrCreate(
            ['login' => 'asdasd'],
            [
                'password' => Hash::make('asdasd'),
                'role_fk' => $adminRole->id,
            ]
        );
    }
}
