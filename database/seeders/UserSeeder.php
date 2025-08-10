<?php

namespace Database\Seeders;

use App\Enums\LoginType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user

        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@app.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::ADMIN,
                'is_active' => true,
            ],

            [
                'name' => 'John Passenger',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::PASSENGER,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Passenger',
                'email' => 'sarah@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::PASSENGER,
                'is_active' => true,
            ],
            [
                'name' => 'Mike Passenger',
                'email' => 'mike@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::PASSENGER,
                'is_active' => true,
            ],
            [
                'name' => 'David Driver',
                'email' => 'david@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::DRIVER,
                'is_active' => true,
            ],
            [
                'name' => 'Lisa Driver',
                'email' => 'lisa@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::DRIVER,
                'is_active' => true,
            ],

            [
                'name' => 'Tom Driver',
                'email' => 'tom@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::DRIVER,
                'is_active' => true,
            ],
            [
                'name' => 'Jane Driver',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'login_type' => LoginType::DRIVER,
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            $user = User::factory()->create($user);
            $role = Role::where('name', $user->login_type)->firstOrCreate([
                'name' => $user->login_type,
                'guard_name' => 'web',
            ]);
            $user->assignRole($role);
        }
    }
}
