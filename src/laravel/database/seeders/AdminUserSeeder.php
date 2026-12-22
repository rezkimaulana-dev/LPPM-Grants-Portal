<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('admin.email', 'admin@lppm.local');
        $password = config('admin.password');
        $existing = User::query()->where('email', $email)->first();

        if (blank($password)) {
            if ($existing?->isAdmin()) {
                return;
            }

            $password = Str::password(24);
            $this->command?->warn(
                'ADMIN_PASSWORD belum diatur. Akun admin dibuat dengan kata sandi acak; '
                .'atur ADMIN_PASSWORD lalu jalankan ulang AdminUserSeeder untuk menggantinya.'
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) config('admin.name', 'Administrator LPPM'),
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
