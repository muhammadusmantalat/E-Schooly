<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\School;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::query()->first();

        if (! $school) {
            return;
        }

        $mainBranch = Branch::query()
            ->where('school_id', $school->id)
            ->where('name', 'Main Campus')
            ->first();

        $students = [
            [
                'name' => 'Muzamil',
                'roll_no' => '101',
                'class' => '10',
                'section' => 'A',
                'date_of_birth' => '2010-03-15',
                'religion' => 'Islam',
                'gender' => 'male',
                'fee_starts_from' => '2025-04-01',
                'cnic' => '35201-1234567-1',
                'guardian_name' => 'Muhammad Aslam',
                'discount_type' => 'sibling',
                'admission_fee' => 2500,
                'fund' => 500,
                'security' => 1000,
                'pending_dues' => 654,
            ],
            [
                'name' => 'Fatima Khan',
                'roll_no' => '102',
                'class' => '9',
                'section' => 'B',
                'date_of_birth' => '2011-07-22',
                'religion' => 'Islam',
                'gender' => 'female',
                'fee_starts_from' => '2025-04-01',
                'guardian_name' => 'Ahmed Khan',
                'discount_type' => 'none',
                'admission_fee' => 2000,
                'fund' => 500,
                'security' => 1000,
                'pending_dues' => 0,
            ],
            [
                'name' => 'Hassan Ali',
                'roll_no' => '103',
                'class' => '8',
                'section' => 'A',
                'date_of_birth' => '2012-01-08',
                'religion' => 'Islam',
                'gender' => 'male',
                'fee_starts_from' => '2025-04-01',
                'guardian_name' => 'Ali Raza',
                'previous_school' => 'City Public School',
                'admission_fee' => 1800,
                'fund' => 400,
                'security' => 800,
                'pending_dues' => 320,
            ],
            [
                'name' => 'Ayesha Noor',
                'roll_no' => '104',
                'class' => '10',
                'section' => 'C',
                'date_of_birth' => '2010-11-30',
                'religion' => 'Islam',
                'gender' => 'female',
                'fee_starts_from' => '2025-04-01',
                'guardian_name' => 'Noor Ahmed',
                'discount_type' => 'scholarship',
                'admission_fee' => 1500,
                'fund' => 300,
                'security' => 500,
                'pending_dues' => 0,
            ],
            [
                'name' => 'Omar Siddiqui',
                'roll_no' => '105',
                'class' => '7',
                'section' => 'B',
                'date_of_birth' => '2013-05-18',
                'religion' => 'Islam',
                'gender' => 'male',
                'fee_starts_from' => '2025-04-01',
                'guardian_name' => 'Siddiqui Family',
                'admission_fee' => 2200,
                'fund' => 600,
                'security' => 900,
                'pending_dues' => 150,
            ],
        ];

        foreach ($students as $data) {
            Student::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'roll_no' => $data['roll_no'],
                ],
                array_merge($data, [
                    'school_id' => $school->id,
                    'branch_id' => $mainBranch?->id,
                    'status' => 'active',
                ])
            );
        }
    }
}
