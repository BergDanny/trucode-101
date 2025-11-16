<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classroom_1 = ClassRoom::create([
            'code' => 'CL1',
            'name' => 'Kelas 1'
        ]);

        $student_1 = [
            [
                'name' => 'Yna',
                'phone' => '0111111',
                'address' => 'Belakang rumah',
                'classroom_id' => $classroom_1->id,
            ],
            [
                'name' => 'Rey',
                'phone' => '0111112',
                'address' => 'Belakang rumah',
                'classroom_id' => $classroom_1->id,
            ],
        ];

        foreach ($student_1 as $student) {
            Student::create([
                'name' => $student['name'],
                'phone' => $student['phone'],
                'address' => $student['address'],
                'classroom_id' => $student['classroom_id'],
            ]);
        }

        $classroom_2 = ClassRoom::create([
            'code' => 'CL2',
            'name' => 'Kelas 2'
        ]);

        $student_1 = [
            [
                'name' => 'Akmal',
                'phone' => '011114',
                'address' => 'Belakang rumah',
                'classroom_id' => $classroom_2->id,
            ],
            [
                'name' => 'Danial',
                'phone' => '011133333',
                'address' => 'Atas rumah',
                'classroom_id' => $classroom_2->id,
            ],
        ];

        foreach ($student_1 as $student) {
            Student::create([
                'name' => $student['name'],
                'phone' => $student['phone'],
                'address' => $student['address'],
                'classroom_id' => $student['classroom_id'],
            ]);
        }

        ClassRoom::create([
            'code' => 'CL3',
            'name' => 'Kelas 3'
        ]);

        ClassRoom::create([
            'code' => 'CL4',
            'name' => 'Kelas 4'
        ]);
    }
}
