<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create lecturers
        User::create([
            'name' => 'Dr. Ahmad Hassan',
            'id_number' => '101010',
            'email' => 'ahmad.hassan@uitm.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'Lecturer',
        ]);

        User::create([
            'name' => 'Prof. Siti Nur',
            'id_number' => '101011',
            'email' => 'siti.nur@uitm.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'Lecturer',
        ]);

        User::create([
            'name' => 'Dr. Rahmat Ismail',
            'id_number' => '101012',
            'email' => 'rahmat.ismail@uitm.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'Lecturer',
        ]);

        // Create students
        $studentIds = ['2025136501', '2025136502', '2025136503', '2025136504', '2025136505'];
        $studentNames = ['Muhammad Ali', 'Nur Aisyah', 'Raj Kumar', 'Chen Wei', 'Fatimah Zahrah'];

        foreach ($studentIds as $index => $id) {
            User::create([
                'name' => $studentNames[$index],
                'id_number' => $id,
                'email' => 'student' . ($index + 1) . '@uitm.edu.my',
                'password' => Hash::make('password123'),
                'role' => 'Student',
            ]);
        }
    }
}
