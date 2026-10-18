<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['role_name' => 'admin']);
        $userRole = Role::firstOrCreate(['role_name' => 'user']);

        User::firstOrCreate(
            ['login' => 'asdasd'],
            [
                'password' => Hash::make('asdasd'),
                'role_id' => $adminRole->id,
            ]
        );

        $initialCategories = [
            'Любовь', 'Дружба', 'Благодарность', 'Поздравление', 'Сочувствие', 'Восхищение', 'Прощение', 'Память'
        ];

        foreach ($initialCategories as $category_name) {
            Category::firstOrCreate(['category_name' => $category_name]);
        }
    }
}
