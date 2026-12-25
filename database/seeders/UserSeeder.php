<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');
        $editorEmail = env('EDITOR_EMAIL');
        $editorPassword = env('EDITOR_PASSWORD');

        if (! $adminEmail || ! $adminPassword || ! $editorEmail || ! $editorPassword) {
            throw new RuntimeException(
                'ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, dan EDITOR_PASSWORD wajib diisi di .env sebelum seeding.'
            );
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Editor UJN',
                'role' => 'editor',
                'password' => Hash::make($editorPassword),
                'email_verified_at' => now(),
            ],
        );
    }
}
