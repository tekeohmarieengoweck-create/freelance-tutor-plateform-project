<?php
// ════════════════════════════════════════════════════════════════
// File: database/seeders/TutorSeeder.php
// ════════════════════════════════════════════════════════════════

namespace Database\Seeders;

use App\Models\User;
use App\Models\TutorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TutorSeeder extends Seeder
{
    public function run(): void
    {
        $tutors = [
            ['name' => 'James Carter',  'email' => 'james@tutor.com',  'subjects' => ['Mathematics', 'Physics']],
            ['name' => 'Sara Williams', 'email' => 'sara@tutor.com',   'subjects' => ['English', 'Literature']],
            ['name' => 'David Lee',     'email' => 'david@tutor.com',  'subjects' => ['Chemistry', 'Biology']],
        ];

        foreach ($tutors as $data) {
            $user = User::create([
                'name'        => $data['name'],
                'email'       => $data['email'],
                'password'    => Hash::make('password'),
                'role'        => 'tutor',
                'is_active'   => true,
                'is_verified' => true,
            ]);

            TutorProfile::create([
                'user_id'          => $user->id,
                'subjects'         => $data['subjects'],
                'hourly_rate'      => rand(20, 80),
                'experience_years' => rand(1, 10),
                'education'        => 'Bachelor\'s Degree',
                'rating'           => round(rand(35, 50) / 10, 1),
                'total_lessons'    => rand(10, 100),
            ]);
        }
    }
}