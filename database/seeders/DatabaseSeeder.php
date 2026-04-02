<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nik' => '1',
            'nama' => 'Admin',
            'username' => 'admin',
            'password' => '123',
            'telp' => '08',
            'level' => 'admin'
        ]);

        User::create([
            'nik' => '2',
            'nama' => 'petugas',
            'username' => 'petugas',
            'password' => '123',
            'telp' => '081',
            'level' => 'petugas'
        ]);
    }
}