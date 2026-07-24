<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\ClassSubjectAssignment;
use App\Models\DigitalLibraryCategory;
use App\Models\DigitalLibraryResource;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamResult;
use App\Models\Family;
use App\Models\FeeCharge;
use App\Models\FeePayment;
use App\Models\GradingScale;
use App\Models\LedgerEntry;
use App\Models\LessonPlan;
use App\Models\OnlineClass;
use App\Models\QuestionBank;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentDiary;
use App\Models\Subject;
use App\Models\SyllabusTopic;
use App\Models\SyllabusUnit;
use App\Models\Teacher;
use App\Models\TeacherTransaction;
use App\Models\TimetableEntry;
use App\Models\Todo;
use App\Models\TransportAllocation;
use App\Models\TransportDestination;
use App\Models\TransportDriver;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds realistic demo data for every school-panel section.
 * Expects school / admin / branch / academic session from DatabaseSeeder.
 */
class SchoolPanelSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::query()->orderBy('id')->get();

        if ($schools->isEmpty()) {
            $this->command?->warn('SchoolPanelSeeder: no school found. Run base DatabaseSeeder first.');

            return;
        }

        foreach ($schools as $school) {
            $this->seedSchool($school);
        }
    }

    protected function seedSchool(School $school): void
    {
        $admin = Admin::query()->where('school_id', $school->id)->orderBy('id')->first();
        $branch = Branch::query()->where('school_id', $school->id)->where('name', 'Main Campus')->first()
            ?? Branch::query()->where('school_id', $school->id)->first();
        $session = $school->academicSessions()->where('is_active', true)->first()
            ?? $school->academicSessions()->first();

        if (! $session) {
            $session = $school->academicSessions()->create([
                'title' => now()->year.'-'.(now()->year + 1),
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'is_active' => true,
            ]);
        }

        if (! $branch) {
            $branch = Branch::create([
                'school_id' => $school->id,
                'name' => 'Main Campus',
                'city' => 'Kabul',
                'principal_name' => $admin?->name ?? 'Principal',
                'status' => 'active',
            ]);
        }

        if ($admin) {
            $admin->forceFill([
                'role' => $admin->role ?: 'super_admin',
                'status' => $admin->status ?: 'active',
                'phone' => $admin->phone ?: '+93 700 1112233',
            ])->save();
        }

        $school->forceFill([
            'whatsapp' => $school->whatsapp ?: ($school->phone ?: '+93 700 1234567'),
            'subdomain' => $school->subdomain ?: str()->slug(str()->before($school->email ?? 'school', '@')).'-'.$school->id,
            'status' => $school->status ?: 'active',
            'settings' => array_merge($school->settings ?? [], [
                'invoice_style' => ($school->settings['invoice_style'] ?? null) ?: 'Classic',
                'fee_collection_date' => $school->settings['fee_collection_date'] ?? 5,
                'challan_expiry' => $school->settings['challan_expiry'] ?? 7,
                'show_logo_invoices' => $school->settings['show_logo_invoices'] ?? true,
                'grades' => $school->settings['grades'] ?? [
                    ['grade' => 'A+', 'min' => 90],
                    ['grade' => 'A', 'min' => 80],
                    ['grade' => 'B', 'min' => 70],
                    ['grade' => 'C', 'min' => 60],
                    ['grade' => 'D', 'min' => 50],
                    ['grade' => 'F', 'min' => 0],
                ],
            ]),
        ])->save();

        $teachers = $this->seedStaff($school, $branch);
        $subjects = $this->seedSubjects($school);
        $classes = $this->seedClassesAndSections($school, $branch, $session, $admin, $teachers);
        $this->seedClassSubjectAssignments($school, $session, $classes, $subjects, $teachers);
        $families = $this->seedFamilies($school, $branch);
        $students = $this->seedStudents($school, $branch, $classes, $families);
        $this->seedSubAdmins($school);
        $this->seedFeesAndLedger($school, $branch, $admin, $students, $families);
        $this->seedAttendance($school, $students, $classes, $teachers);
        $this->seedDiaries($school, $classes, $teachers);
        $this->seedTimetableAndLessons($school, $session, $classes, $subjects, $teachers);
        $this->seedExams($school, $classes, $subjects, $teachers, $students);
        $this->seedCommunications($school, $admin, $families, $teachers);
        $this->seedSyllabusAndLibrary($school, $session, $classes, $subjects, $teachers);
        $this->seedTransport($school, $students);
        $this->seedTeacherTransactions($school, $admin, $teachers);

        $this->command?->info("SchoolPanelSeeder: demo data ready for school #{$school->id} ({$school->name}).");
    }

    /** @return array<string, Teacher> */
    protected function seedStaff(School $school, ?Branch $branch): array
    {
        $sid = $school->id;
        $rows = [
            [
                'key' => 'math',
                'email' => "math.teacher.s{$sid}@eschool.demo",
                'name' => 'Sarah Khan',
                'employee_id' => "EMP-{$sid}-012",
                'department' => 'Sciences',
                'role_title' => 'Mathematics Teacher',
                'subject' => 'Mathematics',
                'staff_type' => 'teacher',
                'pay' => 45000,
                'phone' => '+93 300 9876543',
            ],
            [
                'key' => 'physics',
                'email' => "physics.teacher.s{$sid}@eschool.demo",
                'name' => 'Ali Ahmad',
                'employee_id' => "EMP-{$sid}-013",
                'department' => 'Sciences',
                'role_title' => 'Physics Teacher',
                'subject' => 'Physics',
                'staff_type' => 'teacher',
                'pay' => 42000,
                'phone' => '+93 300 2223344',
            ],
            [
                'key' => 'english',
                'email' => "english.teacher.s{$sid}@eschool.demo",
                'name' => 'Nida Fatima',
                'employee_id' => "EMP-{$sid}-014",
                'department' => 'Languages',
                'role_title' => 'English Teacher',
                'subject' => 'English',
                'staff_type' => 'teacher',
                'pay' => 40000,
                'phone' => '+93 300 5556677',
            ],
            [
                'key' => 'accountant',
                'email' => "accountant.s{$sid}@eschool.demo",
                'name' => 'Bilal Hussain',
                'employee_id' => "EMP-{$sid}-020",
                'department' => 'Accounts',
                'role_title' => 'School Accountant',
                'subject' => null,
                'staff_type' => 'accountant',
                'pay' => 38000,
                'phone' => '+93 300 8889900',
            ],
            [
                'key' => 'admin',
                'email' => "reception.s{$sid}@eschool.demo",
                'name' => 'Sana Mir',
                'employee_id' => "EMP-{$sid}-021",
                'department' => 'Admin',
                'role_title' => 'Front Desk',
                'subject' => null,
                'staff_type' => 'admin',
                'pay' => 28000,
                'phone' => '+93 300 1114455',
            ],
        ];

        // Keep classic demo teacher login for the primary seeded school
        if ($sid === 1) {
            $rows[0]['email'] = 'teacher@example.com';
        }

        $map = [];
        foreach ($rows as $row) {
            $teacher = Teacher::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'password' => Hash::make('password'),
                    'employee_id' => $row['employee_id'],
                    'department' => $row['department'],
                    'role_title' => $row['role_title'],
                    'subject' => $row['subject'],
                    'staff_type' => $row['staff_type'],
                    'status' => 'active',
                    'pay' => $row['pay'],
                    'phone' => $row['phone'],
                    'hire_date' => now()->subMonths(rand(6, 24))->toDateString(),
                    'school_id' => $school->id,
                    'branch_id' => $branch?->id,
                    'blood_group' => 'O+',
                    'address' => 'Kabul, Afghanistan',
                ]
            );
            $map[$row['key']] = $teacher;
        }

        return $map;
    }

    /** @return array<string, Subject> */
    protected function seedSubjects(School $school): array
    {
        $items = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Physics', 'code' => 'PHY'],
            ['name' => 'Chemistry', 'code' => 'CHEM'],
            ['name' => 'Biology', 'code' => 'BIO'],
            ['name' => 'Computer Science', 'code' => 'CS'],
            ['name' => 'Islamiyat', 'code' => 'ISL'],
            ['name' => 'Urdu', 'code' => 'UR'],
        ];

        $map = [];
        foreach ($items as $item) {
            $map[$item['name']] = Subject::updateOrCreate(
                ['school_id' => $school->id, 'name' => $item['name']],
                ['code' => $item['code'], 'status' => 'active']
            );
        }

        return $map;
    }

    /**
     * @param  array<string, Teacher>  $teachers
     * @return array<string, array{class: SchoolClass, sections: array<string, Section>}>
     */
    protected function seedClassesAndSections(
        School $school,
        ?Branch $branch,
        $session,
        ?Admin $admin,
        array $teachers
    ): array {
        $defs = [
            ['name' => '7', 'fee' => 3500, 'order' => 7, 'sections' => ['A', 'B']],
            ['name' => '8', 'fee' => 3800, 'order' => 8, 'sections' => ['A', 'B']],
            ['name' => '9', 'fee' => 4200, 'order' => 9, 'sections' => ['A', 'B']],
            ['name' => '10', 'fee' => 4500, 'order' => 10, 'sections' => ['A', 'B', 'C']],
        ];

        $teacherList = array_values($teachers);
        $map = [];

        foreach ($defs as $i => $def) {
            $class = SchoolClass::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'name' => $def['name'],
                    'academic_session_id' => $session?->id,
                ],
                [
                    'branch_id' => $branch?->id,
                    'numeric_order' => $def['order'],
                    'monthly_fee' => $def['fee'],
                    'created_by' => $admin?->id,
                    'status' => 'active',
                ]
            );

            $sections = [];
            foreach ($def['sections'] as $j => $sectionName) {
                $sections[$sectionName] = Section::updateOrCreate(
                    ['school_class_id' => $class->id, 'name' => $sectionName],
                    [
                        'capacity' => 40,
                        'class_teacher_id' => $teacherList[($i + $j) % max(1, count($teacherList))]?->id,
                        'status' => 'active',
                    ]
                );
            }

            $map[$def['name']] = ['class' => $class, 'sections' => $sections];
        }

        return $map;
    }

    /**
     * @param  array<string, array{class: SchoolClass, sections: array<string, Section>}>  $classes
     * @param  array<string, Subject>  $subjects
     * @param  array<string, Teacher>  $teachers
     */
    protected function seedClassSubjectAssignments(
        School $school,
        $session,
        array $classes,
        array $subjects,
        array $teachers
    ): void {
        $teacherCycle = array_values($teachers);
        $ti = 0;

        foreach ($classes as $pack) {
            $class = $pack['class'];
            $section = $pack['sections']['A'] ?? reset($pack['sections']);

            foreach (array_slice($subjects, 0, 5) as $subject) {
                ClassSubjectAssignment::updateOrCreate(
                    [
                        'school_class_id' => $class->id,
                        'section_id' => $section->id,
                        'subject_id' => $subject->id,
                        'academic_session_id' => $session?->id,
                    ],
                    [
                        'school_id' => $school->id,
                        'teacher_id' => $teacherCycle[$ti % count($teacherCycle)]->id,
                    ]
                );
                $ti++;
            }
        }
    }

    /** @return array<int, Family> */
    protected function seedFamilies(School $school, ?Branch $branch): array
    {
        $rows = [
            ['code' => 'FAM-001', 'guardian_name' => 'Muhammad Aslam', 'phone' => '+93 700 1010101', 'email' => 'aslam@example.com'],
            ['code' => 'FAM-002', 'guardian_name' => 'Ahmed Khan', 'phone' => '+93 700 2020202', 'email' => 'ahmed.khan@example.com'],
            ['code' => 'FAM-003', 'guardian_name' => 'Ali Raza', 'phone' => '+93 700 3030303', 'email' => 'ali.raza@example.com'],
            ['code' => 'FAM-004', 'guardian_name' => 'Noor Ahmed', 'phone' => '+93 700 4040404', 'email' => 'noor@example.com'],
            ['code' => 'FAM-005', 'guardian_name' => 'Siddiqui Family', 'phone' => '+93 700 5050505', 'email' => 'siddiqui@example.com'],
        ];

        $list = [];
        foreach ($rows as $row) {
            $list[] = Family::updateOrCreate(
                ['school_id' => $school->id, 'family_code' => $row['code']],
                [
                    'branch_id' => $branch?->id,
                    'guardian_name' => $row['guardian_name'],
                    'phone' => $row['phone'],
                    'email' => $row['email'],
                    'address' => 'Kabul, Afghanistan',
                    'status' => 'active',
                ]
            );
        }

        return $list;
    }

    /**
     * @param  array<string, array{class: SchoolClass, sections: array<string, Section>}>  $classes
     * @param  array<int, Family>  $families
     * @return \Illuminate\Support\Collection<int, Student>
     */
    protected function seedStudents(School $school, ?Branch $branch, array $classes, array $families)
    {
        $defs = [
            ['name' => 'Muzamil', 'roll_no' => '101', 'class' => '10', 'section' => 'A', 'dob' => '2010-03-15', 'gender' => 'male', 'family' => 0, 'dues' => 654],
            ['name' => 'Fatima Khan', 'roll_no' => '102', 'class' => '9', 'section' => 'B', 'dob' => '2011-07-22', 'gender' => 'female', 'family' => 1, 'dues' => 0],
            ['name' => 'Hassan Ali', 'roll_no' => '103', 'class' => '8', 'section' => 'A', 'dob' => '2012-01-08', 'gender' => 'male', 'family' => 2, 'dues' => 320],
            ['name' => 'Ayesha Noor', 'roll_no' => '104', 'class' => '10', 'section' => 'C', 'dob' => '2010-11-30', 'gender' => 'female', 'family' => 3, 'dues' => 0],
            ['name' => 'Omar Siddiqui', 'roll_no' => '105', 'class' => '7', 'section' => 'B', 'dob' => '2013-05-18', 'gender' => 'male', 'family' => 4, 'dues' => 150],
            ['name' => 'Zainab Rehman', 'roll_no' => '106', 'class' => '9', 'section' => 'A', 'dob' => '2011-02-14', 'gender' => 'female', 'family' => 1, 'dues' => 200],
            ['name' => 'Hamza Iqbal', 'roll_no' => '107', 'class' => '8', 'section' => 'B', 'dob' => '2012-09-03', 'gender' => 'male', 'family' => 2, 'dues' => 0],
            ['name' => 'Maryam Shah', 'roll_no' => '108', 'class' => '10', 'section' => 'B', 'dob' => '2010-06-21', 'gender' => 'female', 'family' => 0, 'dues' => 500],
        ];

        $students = collect();
        foreach ($defs as $def) {
            $pack = $classes[$def['class']] ?? null;
            $classModel = $pack['class'] ?? null;
            $sectionModel = $pack['sections'][$def['section']] ?? null;
            $family = $families[$def['family']] ?? null;

            $students->push(Student::updateOrCreate(
                ['school_id' => $school->id, 'roll_no' => $def['roll_no']],
                [
                    'branch_id' => $branch?->id,
                    'family_id' => $family?->id,
                    'school_class_id' => $classModel?->id,
                    'section_id' => $sectionModel?->id,
                    'name' => $def['name'],
                    'class' => $def['class'],
                    'section' => $def['section'],
                    'date_of_birth' => $def['dob'],
                    'religion' => 'Islam',
                    'gender' => $def['gender'],
                    'fee_starts_from' => '2025-04-01',
                    'guardian_name' => $family?->guardian_name,
                    'admission_fee' => 2500,
                    'fund' => 500,
                    'security' => 1000,
                    'pending_dues' => $def['dues'],
                    'discount_type' => $def['dues'] === 0 ? 'none' : 'sibling',
                    'status' => 'active',
                ]
            ));
        }

        return $students;
    }

    protected function seedSubAdmins(School $school): void
    {
        $sid = $school->id;

        Admin::updateOrCreate(
            ['email' => "fees.s{$sid}@eschool.demo"],
            [
                'name' => 'Fees Clerk',
                'phone' => '+93 700 6667788',
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'country' => $school->country ?? 'AF',
                'currency' => $school->currency ?? 'AFN',
                'role' => 'sub_admin',
                'status' => 'active',
                'permissions' => [
                    'students' => ['view'],
                    'fees' => ['full'],
                    'ledger' => ['view'],
                    'reports' => ['view'],
                ],
            ]
        );

        Admin::updateOrCreate(
            ['email' => "academics.s{$sid}@eschool.demo"],
            [
                'name' => 'Academics Officer',
                'phone' => '+93 700 7778899',
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'country' => $school->country ?? 'AF',
                'currency' => $school->currency ?? 'AFN',
                'role' => 'sub_admin',
                'status' => 'active',
                'permissions' => [
                    'students' => ['full'],
                    'classes' => ['full'],
                    'exams' => ['full'],
                    'timetable' => ['view', 'add_edit_delete'],
                    'syllabus' => ['full'],
                    'announcements' => ['full'],
                ],
            ]
        );
    }

    protected function seedFeesAndLedger(
        School $school,
        ?Branch $branch,
        ?Admin $admin,
        $students,
        array $families
    ): void {
        $months = [now()->subMonth()->format('Y-m'), now()->format('Y-m')];

        foreach ($students as $i => $student) {
            foreach ($months as $mi => $month) {
                $due = (float) ($student->schoolClass?->monthly_fee ?: 4000);
                $paid = $mi === 0 ? $due : ($i % 2 === 0 ? $due / 2 : 0);
                $status = $paid >= $due ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

                $charge = FeeCharge::updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'student_id' => $student->id,
                        'month' => $month,
                        'title' => 'Tuition Fee '.$month,
                    ],
                    [
                        'family_id' => $student->family_id,
                        'amount_due' => $due,
                        'amount_paid' => $paid,
                        'due_date' => $month.'-05',
                        'status' => $status,
                        'challan_no' => 'CH-'.$student->roll_no.'-'.str_replace('-', '', $month),
                    ]
                );

                if ($paid > 0) {
                    FeePayment::updateOrCreate(
                        [
                            'fee_charge_id' => $charge->id,
                            'reference' => 'PAY-'.$charge->id,
                        ],
                        [
                            'received_by' => $admin?->id,
                            'amount' => $paid,
                            'method' => $i % 2 === 0 ? 'cash' : 'bank',
                            'paid_at' => now()->subDays(rand(1, 20)),
                            'note' => 'Seeded payment',
                        ]
                    );
                }
            }
        }

        // Spread demo ledger across the full calendar year so yearly charts stay meaningful.
        $year = (int) now()->year;
        $incomeBase = [98000, 105000, 112000, 118000, 125000, 132000, 140000, 128000, 135000, 142000, 150000, 155000];
        $expenseBase = [72000, 68000, 75000, 82000, 88000, 91000, 95000, 87000, 90000, 94000, 98000, 102000];
        $jitter = ($school->id % 7) * 1500;

        for ($m = 1; $m <= 12; $m++) {
            $day = min(28, 5 + ($m % 3));
            $date = sprintf('%04d-%02d-%02d', $year, $m, $day);
            $income = $incomeBase[$m - 1] + $jitter + (($m % 4) * 2500);
            $expenseSalary = (int) round($expenseBase[$m - 1] * 0.78) + $jitter;
            $expenseUtility = (int) round($expenseBase[$m - 1] * 0.14) + (($m % 5) * 400);
            $expenseOther = max(2500, (int) round($expenseBase[$m - 1] * 0.08) + (($m % 3) * 600));

            $rows = [
                [
                    'type' => 'income',
                    'category' => 'Fees',
                    'title' => 'Monthly fee collection '.$year.'-'.str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                    'amount' => $income,
                    'reference' => sprintf('LED-%d-M%02d-INC', $year, $m),
                ],
                [
                    'type' => 'expense',
                    'category' => 'Salary',
                    'title' => 'Staff salaries '.$year.'-'.str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                    'amount' => $expenseSalary,
                    'reference' => sprintf('LED-%d-M%02d-SAL', $year, $m),
                ],
                [
                    'type' => 'expense',
                    'category' => 'Utilities',
                    'title' => 'Utilities '.$year.'-'.str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                    'amount' => $expenseUtility,
                    'reference' => sprintf('LED-%d-M%02d-UTL', $year, $m),
                ],
                [
                    'type' => 'expense',
                    'category' => 'Maintenance',
                    'title' => 'Operations '.$year.'-'.str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                    'amount' => $expenseOther,
                    'reference' => sprintf('LED-%d-M%02d-OPS', $year, $m),
                ],
            ];

            foreach ($rows as $row) {
                LedgerEntry::updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'reference' => $row['reference'],
                    ],
                    [
                        'branch_id' => $branch?->id,
                        'type' => $row['type'],
                        'category' => $row['category'],
                        'title' => $row['title'],
                        'amount' => $row['amount'],
                        'entry_date' => $date,
                        'created_by' => $admin?->id,
                        'note' => 'Demo ledger entry',
                    ]
                );
            }
        }
    }

    protected function seedAttendance(School $school, $students, array $classes, array $teachers): void
    {
        $marker = $teachers['math'] ?? reset($teachers);
        $statuses = ['present', 'present', 'present', 'late', 'absent', 'leave'];

        foreach ($students->take(6) as $si => $student) {
            for ($d = 0; $d < 5; $d++) {
                $date = now()->subDays($d)->toDateString();
                Attendance::updateOrCreate(
                    ['student_id' => $student->id, 'attendance_date' => $date],
                    [
                        'school_id' => $school->id,
                        'school_class_id' => $student->school_class_id,
                        'section_id' => $student->section_id,
                        'status' => $statuses[($si + $d) % count($statuses)],
                        'marked_by' => $marker?->id,
                        'remarks' => null,
                    ]
                );
            }
        }
    }

    protected function seedDiaries(School $school, array $classes, array $teachers): void
    {
        $mathTeacher = $teachers['math'] ?? null;
        $class10 = $classes['10']['class'] ?? null;
        $sectionA = $classes['10']['sections']['A'] ?? null;

        if (! $mathTeacher || ! $class10) {
            return;
        }

        $entries = [
            [
                'title' => 'Homework reminder',
                'body' => 'Complete exercise 3.2 questions 1-10. Bring notebooks tomorrow for checking.',
                'days_ago' => 1,
            ],
            [
                'title' => 'Class activity',
                'body' => 'Today we practiced linear equations on the board. Students worked in pairs.',
                'days_ago' => 3,
            ],
            [
                'title' => 'Weekly summary',
                'body' => 'Chapter revision completed. Next week we start quadratic equations.',
                'days_ago' => 7,
            ],
        ];

        foreach ($entries as $i => $entry) {
            $date = now()->subDays($entry['days_ago'])->toDateString();
            StudentDiary::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'teacher_id' => $mathTeacher->id,
                    'title' => $entry['title'],
                    'diary_date' => $date,
                ],
                [
                    'school_class_id' => $class10->id,
                    'section_id' => $sectionA?->id,
                    'body' => $entry['body'],
                    'published_at' => now()->subDays($entry['days_ago']),
                    'status' => 'published',
                ]
            );
        }
    }

    protected function seedTimetableAndLessons(
        School $school,
        $session,
        array $classes,
        array $subjects,
        array $teachers
    ): void {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        $subjectList = array_values($subjects);
        $teacherList = array_values(array_filter($teachers, fn (Teacher $t) => $t->staff_type === 'teacher'));
        $class10 = $classes['10']['class'] ?? null;
        $sectionA = $classes['10']['sections']['A'] ?? null;

        if (! $class10 || ! $sectionA) {
            return;
        }

        foreach ($days as $di => $day) {
            for ($period = 1; $period <= 4; $period++) {
                $subject = $subjectList[($di + $period) % count($subjectList)];
                $teacher = $teacherList[($di + $period) % count($teacherList)];
                $startHour = 7 + $period;
                TimetableEntry::updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'school_class_id' => $class10->id,
                        'section_id' => $sectionA->id,
                        'day_of_week' => $day,
                        'period_number' => $period,
                    ],
                    [
                        'academic_session_id' => $session?->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                        'starts_at' => sprintf('%02d:00:00', $startHour),
                        'ends_at' => sprintf('%02d:45:00', $startHour),
                        'room' => 'R-'.(100 + $period),
                        'status' => 'active',
                    ]
                );
            }
        }

        $mathTeacher = $teachers['math'] ?? $teacherList[0];
        $math = $subjects['Mathematics'] ?? $subjectList[0];

        LessonPlan::updateOrCreate(
            [
                'school_id' => $school->id,
                'teacher_id' => $mathTeacher->id,
                'school_class_id' => $class10->id,
                'title' => 'Algebra — Linear Equations',
                'plan_date' => now()->toDateString(),
            ],
            [
                'section_id' => $sectionA->id,
                'subject_id' => $math->id,
                'objectives' => 'Solve one-variable linear equations.',
                'content' => 'Introduction, examples, board practice.',
                'resources' => 'Textbook ch.3, worksheets',
                'homework' => 'Exercise 3.2 Q1-Q10',
                'status' => 'published',
            ]
        );

        OnlineClass::updateOrCreate(
            [
                'school_id' => $school->id,
                'teacher_id' => $mathTeacher->id,
                'title' => 'Math Revision Live',
            ],
            [
                'school_class_id' => $class10->id,
                'section_id' => $sectionA->id,
                'subject_id' => $math->id,
                'meeting_url' => 'https://meet.example.com/greenfield-math',
                'scheduled_at' => now()->addDays(2)->setTime(16, 0),
                'duration_minutes' => 45,
                'status' => 'scheduled',
            ]
        );
    }

    protected function seedExams(
        School $school,
        array $classes,
        array $subjects,
        array $teachers,
        $students
    ): void {
        $class10 = $classes['10']['class'] ?? null;
        $math = $subjects['Mathematics'] ?? null;
        $teacher = $teachers['math'] ?? null;

        if (! $class10 || ! $math) {
            return;
        }

        foreach ([
            ['grade' => 'A+', 'min' => 90, 'max' => 100],
            ['grade' => 'A', 'min' => 80, 'max' => 89],
            ['grade' => 'B', 'min' => 70, 'max' => 79],
            ['grade' => 'C', 'min' => 60, 'max' => 69],
            ['grade' => 'D', 'min' => 50, 'max' => 59],
            ['grade' => 'F', 'min' => 0, 'max' => 49],
        ] as $g) {
            GradingScale::updateOrCreate(
                ['school_id' => $school->id, 'subject_id' => null, 'grade' => $g['grade']],
                ['min_marks' => $g['min'], 'max_marks' => $g['max'], 'remarks' => null]
            );
        }

        $q1 = ExamQuestion::updateOrCreate(
            ['school_id' => $school->id, 'question' => 'What is 2x + 4 = 10? Solve for x.'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'section' => 'Algebra',
                'chapter' => 'Linear Equations',
                'created_by' => $teacher?->id,
                'type' => 'short',
                'options' => null,
                'answer' => 'x = 3',
                'marks' => 5,
                'status' => 'active',
            ]
        );

        $q2 = ExamQuestion::updateOrCreate(
            ['school_id' => $school->id, 'question' => 'The square root of 144 is 12.'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'section' => 'Numbers',
                'chapter' => 'Roots',
                'created_by' => $teacher?->id,
                'type' => 'true_false',
                'options' => ['True', 'False'],
                'answer' => 'True',
                'marks' => 1,
                'status' => 'active',
            ]
        );

        $q3 = ExamQuestion::updateOrCreate(
            ['school_id' => $school->id, 'question' => 'Which is a prime number?'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'section' => 'Numbers',
                'chapter' => 'Primes',
                'created_by' => $teacher?->id,
                'type' => 'mcq',
                'options' => ['15', '21', '17', '27'],
                'answer' => '17',
                'marks' => 2,
                'status' => 'active',
            ]
        );

        $bank = QuestionBank::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Class 10 Math Bank'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'created_by' => $teacher?->id,
                'description' => 'Seeded question bank for mathematics.',
                'status' => 'active',
            ]
        );
        $bank->questions()->syncWithoutDetaching([$q1->id, $q2->id, $q3->id]);

        $exam = Exam::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Mid Term Mathematics'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'section_id' => $classes['10']['sections']['A']->id ?? null,
                'teacher_id' => $teacher?->id,
                'question_bank_id' => $bank->id,
                'type' => 'internal',
                'total_marks' => 100,
                'passing_marks' => 40,
                'scheduled_at' => now()->addDays(10)->setTime(9, 0),
                'duration_minutes' => 120,
                'status' => 'scheduled',
            ]
        );

        Exam::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Online Quiz — Algebra'],
            [
                'subject_id' => $math->id,
                'school_class_id' => $class10->id,
                'teacher_id' => $teacher?->id,
                'question_bank_id' => $bank->id,
                'type' => 'online',
                'total_marks' => 20,
                'passing_marks' => 8,
                'scheduled_at' => now()->addDays(3)->setTime(18, 0),
                'duration_minutes' => 30,
                'status' => 'active',
            ]
        );

        foreach ($students->where('school_class_id', $class10->id)->take(3) as $i => $student) {
            $marks = [88, 72, 45][$i] ?? 60;
            ExamResult::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $student->id],
                [
                    'marks_obtained' => $marks,
                    'grade' => $marks >= 80 ? 'A' : ($marks >= 70 ? 'B' : 'D'),
                    'status' => $marks >= 40 ? 'pass' : 'fail',
                    'remarks' => 'Seeded result',
                ]
            );
        }
    }

    protected function seedCommunications(School $school, ?Admin $admin, array $families, array $teachers): void
    {
        Announcement::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Fee submission reminder'],
            [
                'body' => 'Please submit April fees before the 10th to avoid late charges.',
                'type' => 'fee',
                'status' => 'sent',
                'channels' => ['sms', 'email'],
                'created_by' => $admin?->id,
                'sent_at' => now()->subDays(2),
            ]
        );

        Announcement::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Parent-teacher meeting'],
            [
                'body' => 'PTM will be held this Saturday at 10:00 AM in the main hall.',
                'type' => 'event',
                'status' => 'sent',
                'channels' => ['sms'],
                'created_by' => $admin?->id,
                'sent_at' => now()->subDay(),
            ]
        );

        Todo::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Prepare exam seating plan'],
            [
                'admin_id' => $admin?->id,
                'description' => 'Arrange seating for mid-term exams.',
                'due_date' => now()->addDays(5)->toDateString(),
                'priority' => 'high',
                'status' => 'pending',
            ]
        );

        Todo::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Update transport routes'],
            [
                'admin_id' => $admin?->id,
                'description' => 'Review and update pickup points.',
                'due_date' => now()->addDays(8)->toDateString(),
                'priority' => 'medium',
                'status' => 'in_progress',
            ]
        );

        $family = $families[0] ?? null;
        if ($family) {
            $thread = ChatThread::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'participant_type' => 'family',
                    'participant_id' => $family->id,
                ],
                [
                    'participant_name' => $family->guardian_name,
                    'participant_phone' => $family->phone,
                    'last_message_at' => now()->subHours(2),
                ]
            );

            ChatMessage::updateOrCreate(
                [
                    'chat_thread_id' => $thread->id,
                    'body' => 'Assalam o Alaikum, when is the next fee due date?',
                ],
                [
                    'sender_type' => 'family',
                    'sender_id' => $family->id,
                ]
            );

            ChatMessage::updateOrCreate(
                [
                    'chat_thread_id' => $thread->id,
                    'body' => 'Fee is due on the 5th of each month. Thank you.',
                ],
                [
                    'sender_type' => 'admin',
                    'sender_id' => $admin?->id,
                    'read_at' => now()->subHour(),
                ]
            );
        }
    }

    protected function seedSyllabusAndLibrary(
        School $school,
        $session,
        array $classes,
        array $subjects,
        array $teachers
    ): void {
        $class10 = $classes['10']['class'] ?? null;
        $math = $subjects['Mathematics'] ?? null;
        $eng = $subjects['English'] ?? null;
        $teacher = $teachers['math'] ?? null;

        if ($class10 && $math) {
            $unit = SyllabusUnit::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'subject_id' => $math->id,
                    'school_class_id' => $class10->id,
                    'title' => 'Unit 1 — Algebra',
                ],
                [
                    'academic_session_id' => $session?->id,
                    'sort_order' => 1,
                    'status' => 'active',
                ]
            );

            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit->id, 'title' => 'Linear equations'],
                ['sort_order' => 1, 'is_completed' => true]
            );
            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit->id, 'title' => 'Quadratic equations'],
                ['sort_order' => 2, 'is_completed' => false]
            );
            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit->id, 'title' => 'Polynomials'],
                ['sort_order' => 3, 'is_completed' => false]
            );
        }

        $class7 = $classes['7']['class'] ?? null;
        if ($class7 && $math) {
            $unit7 = SyllabusUnit::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'subject_id' => $math->id,
                    'school_class_id' => $class7->id,
                    'title' => 'Unit 1 — Integers & Fractions',
                ],
                [
                    'academic_session_id' => $session?->id,
                    'sort_order' => 1,
                    'status' => 'active',
                ]
            );
            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit7->id, 'title' => 'Integers on number line'],
                ['sort_order' => 1, 'is_completed' => false]
            );
            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit7->id, 'title' => 'Simple fractions'],
                ['sort_order' => 2, 'is_completed' => false]
            );
        }

        if ($class10 && $eng) {
            $unit = SyllabusUnit::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'subject_id' => $eng->id,
                    'school_class_id' => $class10->id,
                    'title' => 'Unit 1 — Reading Skills',
                ],
                [
                    'academic_session_id' => $session?->id,
                    'sort_order' => 1,
                    'status' => 'active',
                ]
            );
            SyllabusTopic::updateOrCreate(
                ['syllabus_unit_id' => $unit->id, 'title' => 'Comprehension practice'],
                ['sort_order' => 1, 'is_completed' => false]
            );
        }

        $catNotes = DigitalLibraryCategory::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Class Notes'],
            ['status' => 'active']
        );
        $catPapers = DigitalLibraryCategory::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Past Papers'],
            ['status' => 'active']
        );

        DigitalLibraryResource::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Class 10 Algebra Notes'],
            [
                'digital_library_category_id' => $catNotes->id,
                'uploaded_by' => $teacher?->id,
                'description' => 'Summary notes for mid-term preparation.',
                'school_class_id' => $class10?->id,
                'subject_id' => $math?->id,
                'file_path' => 'digital-library/demo/algebra-notes.pdf',
                'access_type' => 'students',
                'downloads' => 12,
                'views' => 48,
                'allow_download' => true,
                'status' => 'published',
            ]
        );

        DigitalLibraryResource::updateOrCreate(
            ['school_id' => $school->id, 'title' => 'Math Mid-Term 2024'],
            [
                'digital_library_category_id' => $catPapers->id,
                'uploaded_by' => $teacher?->id,
                'description' => 'Previous year paper for practice.',
                'school_class_id' => $class10?->id,
                'subject_id' => $math?->id,
                'file_path' => 'digital-library/demo/math-midterm-2024.pdf',
                'access_type' => 'public',
                'downloads' => 30,
                'views' => 90,
                'allow_download' => true,
                'status' => 'published',
            ]
        );
    }

    protected function seedTransport(School $school, $students): void
    {
        $bus = TransportVehicle::updateOrCreate(
            ['school_id' => $school->id, 'plate_number' => 'KBL-'.$school->id.'-101'],
            [
                'name' => 'Bus 1',
                'model' => 'Hino',
                'capacity' => 40,
                'status' => 'active',
            ]
        );

        TransportVehicle::updateOrCreate(
            ['school_id' => $school->id, 'plate_number' => 'KBL-'.$school->id.'-202'],
            [
                'name' => 'Van 2',
                'model' => 'Hiace',
                'capacity' => 14,
                'status' => 'active',
            ]
        );

        $driver = TransportDriver::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Karim Jan'],
            [
                'transport_vehicle_id' => $bus->id,
                'phone' => '+93 700 1212121',
                'license_number' => 'DL-7788',
                'status' => 'active',
            ]
        );

        $route = TransportRoute::updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Route A — City Center'],
            [
                'transport_vehicle_id' => $bus->id,
                'transport_driver_id' => $driver->id,
                'departure_time' => '07:00:00',
                'return_time' => '14:30:00',
                'monthly_fee' => 2500,
                'status' => 'active',
            ]
        );

        $dest1 = TransportDestination::updateOrCreate(
            ['transport_route_id' => $route->id, 'name' => 'China Scheme Stop'],
            [
                'pickup_time' => '07:15:00',
                'drop_time' => '14:45:00',
                'distance_km' => 4.5,
                'fee' => 2500,
                'sort_order' => 1,
            ]
        );

        TransportDestination::updateOrCreate(
            ['transport_route_id' => $route->id, 'name' => 'Ring Road Stop'],
            [
                'pickup_time' => '07:25:00',
                'drop_time' => '14:55:00',
                'distance_km' => 7.0,
                'fee' => 2800,
                'sort_order' => 2,
            ]
        );

        foreach ($students->take(3) as $student) {
            TransportAllocation::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'transport_route_id' => $route->id,
                ],
                [
                    'school_id' => $school->id,
                    'transport_destination_id' => $dest1->id,
                    'starts_on' => now()->startOfMonth()->toDateString(),
                    'ends_on' => null,
                    'status' => 'active',
                ]
            );
        }
    }

    /** @param  array<string, Teacher>  $teachers */
    protected function seedTeacherTransactions(School $school, ?Admin $admin, array $teachers): void
    {
        $teacher = $teachers['math'] ?? null;
        if (! $teacher) {
            return;
        }

        TeacherTransaction::updateOrCreate(
            [
                'school_id' => $school->id,
                'teacher_id' => $teacher->id,
                'type' => 'salary',
                'reason' => 'March salary',
            ],
            [
                'amount' => $teacher->pay ?: 45000,
                'created_by' => $admin?->id,
            ]
        );

        TeacherTransaction::updateOrCreate(
            [
                'school_id' => $school->id,
                'teacher_id' => $teacher->id,
                'type' => 'payment',
                'reason' => 'Exam duty allowance',
            ],
            [
                'amount' => 3000,
                'created_by' => $admin?->id,
            ]
        );
    }
}
