<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
        'name' => 'Omar Yassen',
        'email' => 'omar@example.com',
        'password' => Hash::make('123456'),
        'confirm_password' => Hash::make('123456'),
        'phone' => '01012345678',
        'address' => '123 Main St, City, Country',
    ]);
    }
}
