<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $adminPassword = env('ADMIN_PASSWORD');

        if (is_string($adminPassword) && $adminPassword !== '') {
            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => env('ADMIN_NAME', 'Administrator'),
                    'password' => Hash::make($adminPassword),
                    'is_admin' => true,
                ],
            );
        } elseif (! User::where('email', $adminEmail)->where('is_admin', true)->exists()) {
            throw new RuntimeException('Set ADMIN_PASSWORD in your .env file to create the administrator.');
        }

        foreach (['Human Resources', 'Finance', 'Engineering', 'Operations'] as $name) {
            Department::firstOrCreate(['name' => $name]);
        }
    }
}
