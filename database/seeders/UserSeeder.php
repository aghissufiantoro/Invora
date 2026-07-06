<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Owner Demo',
            'email' => 'owner@invora.test',
            'password' => Hash::make('password'),
            'role' => 'owner'
        ]);

        User::create([
            'name' => 'Karyawan Demo',
            'email' => 'karyawan@invora.test',
            'password' => Hash::make('password'),
            'role' => 'karyawan'
        ]);
    }
}
