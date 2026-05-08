<?php
// ════════════════════════════════════════════════════════════════
// File: database/seeders/StudentSeeder.php
// ════════════════════════════════════════════════════════════════

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Alice Johnson', 'email' => 'alice@student.com'],
            ['name' => 'Bob Martinez',  'email' => 'bob@student.com'],
            ['name' => 'Clara Zhang',   'email' => 'clara@student.com'],
        ];

        foreach ($students as $data) {
            User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make('password'),
                'role'       => 'student',
                'is_active'  => true,
            ]);
        }
    }
}