<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class StaffAdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('EASYCANTEEN_ADMIN_PASSWORD');
        $staffPassword = env('EASYCANTEEN_STAFF_PASSWORD');

        if (!$adminPassword || !$staffPassword) {
            throw new RuntimeException(
                'Admin and Staff passwords must be configured in the .env file.'
            );
        }

        // Create Admin Account
        User::updateOrCreate(
            ['email' => 'admin@easycanteen.com'],
            [
                'name' => 'EasyCanteen Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        // Create Staff Account
        User::updateOrCreate(
            ['email' => 'staff@easycanteen.com'],
            [
                'name' => 'Canteen Staff',
                'password' => Hash::make($staffPassword),
                'role' => 'staff',
            ]
        );
    }
}