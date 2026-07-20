<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\Admin;
use App\Models\Branch;
use App\Models\Plan;
use App\Models\School;
use App\Models\Subscription;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'duration_days' => 30,
                'price_afn' => 4999,
                'price_pkr' => 4999,
                'max_students' => 100,
                'max_branches' => 3,
                'has_ai_assistant' => false,
                'has_advanced_analytics' => false,
                'is_recommended' => false,
                'description' => 'Perfect for small schools getting started',
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'duration_days' => 180,
                'price_afn' => 24999,
                'price_pkr' => 24999,
                'max_students' => 1000,
                'max_branches' => 10,
                'has_ai_assistant' => true,
                'has_advanced_analytics' => true,
                'is_recommended' => true,
                'description' => 'Best for growing institutions',
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'duration_days' => 365,
                'price_afn' => 44999,
                'price_pkr' => 44999,
                'max_students' => null,
                'max_branches' => null,
                'has_ai_assistant' => true,
                'has_advanced_analytics' => true,
                'is_recommended' => false,
                'description' => 'For large schools',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        $school = School::updateOrCreate(
            ['email' => 'info@greenfield.edu.pk'],
            [
                'name' => 'Greenfield International School',
                'phone' => '+93 300 1234567',
                'address' => 'Ring Road is part of AH1, Kabul',
                'country' => 'AF',
                'currency' => 'AFN',
            ]
        );

        $professional = Plan::where('slug', 'professional')->first();

        Subscription::updateOrCreate(
            ['school_id' => $school->id, 'plan_id' => $professional->id],
            [
                'starts_at' => now()->subDays(52),
                'expires_at' => now()->addDays(128),
                'status' => 'active',
                'amount_paid' => 24999,
                'currency' => 'AFN',
            ]
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Main Campus'],
            ['city' => 'Kabul', 'principal_name' => 'Dr. Imran Yusuf', 'status' => 'active']
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'North Branch'],
            ['city' => 'Kabul', 'principal_name' => 'Ms. Sana Tariq', 'status' => 'active']
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'South Branch'],
            ['city' => 'Kabul', 'principal_name' => 'Mr. Ahmed Raza', 'status' => 'active']
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'East Branch'],
            ['city' => 'Kabul', 'principal_name' => 'Dr. Farah Noor', 'status' => 'active']
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'West Branch'],
            ['city' => 'Kabul', 'principal_name' => 'Mr. Khalid Stanikzai', 'status' => 'active']
        );

        Branch::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Central Campus'],
            ['city' => 'Kabul', 'principal_name' => 'Ms. Laila Ahmadi', 'status' => 'active']
        );

        AcademicSession::updateOrCreate(
            ['school_id' => $school->id, 'title' => '2024-2025'],
            ['start_date' => '2024-04-01', 'end_date' => '2025-03-31', 'is_active' => true]
        );

        AcademicSession::updateOrCreate(
            ['school_id' => $school->id, 'title' => '2023-2024'],
            ['start_date' => '2023-04-01', 'end_date' => '2024-03-31', 'is_active' => false]
        );

        $mainBranch = Branch::where('school_id', $school->id)->where('name', 'Main Campus')->first();

        Admin::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'School Admin',
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'country' => 'AF',
                'currency' => 'AFN',
            ]
        );

        Teacher::updateOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Sarah Khan',
                'password' => Hash::make('password'),
                'employee_id' => 'EMP-2024-012',
                'department' => 'Department of Sciences',
                'role_title' => 'Mathematics Teacher',
                'phone' => '+93 300 9876543',
                'blood_group' => 'O+',
                'date_of_birth' => '1990-05-15',
                'emergency_contact' => '+93 300 1112233',
                'school_id' => $school->id,
                'branch_id' => $mainBranch?->id,
            ]
        );

        $this->call(StudentSeeder::class);
    }
}
