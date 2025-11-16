<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'code' => 'DEQ3013',
                'name' => 'Software Project',
                'description' => 'Buat projek',
                'credit_hours' => '3',
            ],
            [
                'code' => 'DEQ3023',
                'name' => 'Software Testing',
                'description' => 'Test projek',
                'credit_hours' => '4',
            ],
            [
                'code' => 'DEQ3033',
                'name' => 'Software Configuration',
                'description' => 'Configure projek',
                'credit_hours' => '3',
            ],
        ];

        foreach ($courses as $course) {
            Course::create([
                'code' => $course['code'],
                'name' => $course['name'],
                'description' => $course['description'],
                'credit_hours' => $course['credit_hours'],
            ]);
        }
    }
}
