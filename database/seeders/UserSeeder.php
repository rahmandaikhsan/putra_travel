<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user lama (opsional)
        // User::truncate();

        User::create([
            'nama' => 'ikhsan',
            'email' => 'ikhsan88@gmail.com',
            'password' => 'ikhsan88', // tidak perlu Hash::make
            'no_hp' => '089876543210',
            'role' => 'customer',
        ]);
    }
}
