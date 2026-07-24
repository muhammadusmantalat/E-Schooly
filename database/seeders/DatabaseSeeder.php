<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\Admin;
use App\Models\Branch;
use App\Models\Plan;
use App\Models\PlatformAdmin;
use App\Models\Review;
use App\Models\School;
use App\Models\SitePage;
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
                'role' => 'super_admin',
                'status' => 'active',
                'phone' => '+93 700 1112233',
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
                'staff_type' => 'teacher',
                'status' => 'active',
            ]
        );

        $this->call(SchoolPanelSeeder::class);

        PlatformAdmin::updateOrCreate(
            ['email' => 'superadmin@eschool.com'],
            [
                'name' => 'Platform Super Admin',
                'password' => 'password',
                'is_active' => true,
            ]
        );

        SitePage::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => '<p>Your privacy is important to us. This Privacy Policy explains how E-School collects, uses, and protects your information.</p><p>We collect account details, school data, and usage information to provide and improve our services.</p><p>Contact us if you have questions about this policy.</p>',
                'is_published' => true,
            ]
        );

        SitePage::updateOrCreate(
            ['slug' => 'terms-and-conditions'],
            [
                'title' => 'Terms and Conditions',
                'content' => '<p>By using E-School you agree to these Terms and Conditions.</p><p>Schools are responsible for the accuracy of their data and for complying with applicable education regulations.</p><p>Subscriptions renew according to the selected plan unless cancelled.</p>',
                'is_published' => true,
            ]
        );

        Review::updateOrCreate(
            ['author_name' => 'Sarah Mitchell', 'school_name' => 'Greenfield Academy'],
            [
                'school_id' => $school->id,
                'role' => 'Principal',
                'quote' => 'E-School transformed how we manage our 800 students. The fee management alone saved us 20 hours a week.',
                'rating' => 5,
                'is_published' => true,
                'sort_order' => 1,
            ]
        );

        Review::updateOrCreate(
            ['author_name' => 'David Kumar', 'school_name' => 'Bright Minds School'],
            [
                'role' => 'School Owner',
                'quote' => 'The AI assistant and online class features are game-changers. Parents finally have full visibility.',
                'rating' => 5,
                'is_published' => true,
                'sort_order' => 2,
            ]
        );

        Review::updateOrCreate(
            ['author_name' => 'Emily Rodriguez', 'school_name' => 'Horizon International'],
            [
                'role' => 'Director',
                'quote' => 'Implementation was seamless. Within 2 weeks all teachers were onboarded and using the platform daily.',
                'rating' => 5,
                'is_published' => true,
                'sort_order' => 3,
            ]
        );
    }
}
