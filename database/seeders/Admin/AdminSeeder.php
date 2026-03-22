<?php

namespace Database\Seeders\Admin;

use  App\Models\Admin;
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
        $admin = new Admin();
        $admin->name = 'SUPER ADMIN';
        $admin->email = 'admin@gmail.com';
        $admin->password = bcrypt('admin01');
        $admin->save();
    }
}
