<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->updateOrInsert(
            ['email' => 'admin@entry.com'],
            [
                'login' => 'admin',
                'hash_pass' => Hash::make(\Illuminate\Support\Str::random(64)),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
