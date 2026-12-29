<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Registrar',
            'email' => 'admin@uni.edu',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Demo Student',
            'email' => 'student@uni.edu',
            'password' => 'password',
            'role' => 'student',
            'student_code' => 'STU-0001',
        ]);

        $cs = Department::create(['code' => 'CS', 'name' => 'Computer Science']);
        $it = Department::create(['code' => 'IT', 'name' => 'Information Technology']);

        $cs101 = Course::create([
            'department_id' => $cs->id, 'code' => 'CS101', 'title' => 'Intro to Programming',
            'credits' => 3, 'capacity' => 30, 'instructor' => 'Dr. Sokha',
            'day_of_week' => 'Monday', 'start_time' => '08:00', 'end_time' => '10:00', 'room' => 'A-201',
        ]);

        Course::create([
            'department_id' => $cs->id, 'prerequisite_id' => $cs101->id, 'code' => 'CS201',
            'title' => 'Data Structures & Algorithms', 'credits' => 4, 'capacity' => 25,
            'instructor' => 'Dr. Chan', 'day_of_week' => 'Wednesday', 'start_time' => '08:00', 'end_time' => '10:00', 'room' => 'A-204',
        ]);

        Course::create([
            'department_id' => $it->id, 'code' => 'IT301', 'title' => 'Advanced Web Development',
            'credits' => 3, 'capacity' => 30, 'instructor' => 'Mr. Dara',
            'day_of_week' => 'Monday', 'start_time' => '09:00', 'end_time' => '11:00', 'room' => 'Lab-3',
        ]);
    }
}
