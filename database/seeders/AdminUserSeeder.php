<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = DB::table('roles')
            ->where('name', 'admin')
            ->first();

        $email = 'admin@company.com';

        $admin = DB::table('users')
            ->where('email', $email)
            ->first();

        if (!$admin) {
            DB::table('users')->insert([
                'name' => 'System Admin',
                'email' => $email,
                'password' => Hash::make('Admin@12345'),
                'role_id' => $adminRole->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('users')
                ->where('id', $admin->id)
                ->update([
                    'role_id' => $adminRole->id,
                    'updated_at' => now(),
                ]);
        }
    }
}