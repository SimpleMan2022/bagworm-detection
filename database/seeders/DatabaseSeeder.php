<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Staff User
        User::updateOrCreate(
            ['email' => 'staff@palmvision.com'],
            [
                'name' => 'Staff PalmVision',
                'password' => 'password', // will be hashed automatically by cast in User model
                'role' => 'staff',
            ]
        );

        // Seed Kepala Divisi User
        User::updateOrCreate(
            ['email' => 'kepala@palmvision.com'],
            [
                'name' => 'Kepala Divisi PalmVision',
                'password' => 'password', // will be hashed automatically by cast in User model
                'role' => 'kepala_divisi',
            ]
        );
    }
}
