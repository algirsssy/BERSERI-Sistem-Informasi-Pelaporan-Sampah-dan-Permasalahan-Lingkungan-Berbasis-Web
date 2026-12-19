<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProductionAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) env('BERSERI_ADMIN_EMAIL'));
        $password = (string) env('BERSERI_ADMIN_PASSWORD');
        $name = trim((string) env('BERSERI_ADMIN_NAME', 'Admin BERSERI'));

        if ($email === '' || $name === '' || strlen($password) < 12) {
            throw new RuntimeException(
                'Set BERSERI_ADMIN_EMAIL, BERSERI_ADMIN_NAME, and a BERSERI_ADMIN_PASSWORD of at least 12 characters.'
            );
        }

        User::unguarded(function () use ($email, $name, $password): void {
            $admin = User::firstOrNew(['email' => $email]);
            $admin->forceFill([
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
            ])->save();
        });
    }
}
