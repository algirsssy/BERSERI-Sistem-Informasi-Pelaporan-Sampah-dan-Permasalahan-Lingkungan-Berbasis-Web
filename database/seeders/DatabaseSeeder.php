<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::unguarded(function () {
            $admin = User::where('email', 'admin')->first()
                ?? User::where('email', 'admin@rt.local')->first()
                ?? new User();

            $admin->fill([
                'name' => 'Pengurus RT',
                'email' => 'admin',
                'password' => Hash::make('tanyaalif1'),
                'role' => 'admin',
            ])->save();
        });

        $this->call(LaporanSeeder::class);
    }
}
