<?php

namespace App\Services\School;

use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Repositories\SchoolClassRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Facades\DB;

class ClassService
{
    public function __construct(protected SchoolClassRepository $classes)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $classes = $this->classes->listForSchool($schoolId, $search);

        $rows = $classes->map(function (SchoolClass $class) {
            $sectionsLabel = $class->sections->isNotEmpty()
                ? $class->sections->pluck('name')->join(', ')
                : '—';

            $students = $class->sections->isNotEmpty()
                ? (int) $class->sections->sum('students_count')
                : (int) $class->students_count;

            return [
                'id' => $class->id,
                'class' => $class->name,
                'section' => $sectionsLabel,
                'students' => $students,
                'fee' => (float) $class->monthly_fee,
                'created_by' => $class->creator?->name ?? 'eSchool',
            ];
        });

        return [
            'classes' => $classes,
            'rows' => $rows,
        ];
    }

    public function persist(StoreClassRequest|UpdateClassRequest $request, ?SchoolClass $class = null): SchoolClass
    {
        $admin = SchoolContext::admin();
        $school = $admin?->school;
        abort_unless($admin && $school, 403);

        $sessionId = $request->input('academic_session_id')
            ?: $school->academicSessions()->where('is_active', true)->value('id');

        $payload = [
            'name' => $request->input('name'),
            'monthly_fee' => $request->input('monthly_fee', 0) ?: 0,
            'school_id' => $admin->school_id,
            'branch_id' => $request->input('branch_id') ?: $admin->branch_id,
            'academic_session_id' => $sessionId,
            'status' => $request->input('status', 'active'),
        ];

        return DB::transaction(function () use ($request, $class, $payload, $admin) {
            if ($class) {
                $class->update($payload);
            } else {
                $maxOrder = SchoolClass::where('school_id', $admin->school_id)->max('numeric_order') ?? 0;
                $payload['numeric_order'] = $maxOrder + 1;
                $payload['created_by'] = $admin->id;
                $class = SchoolClass::create($payload);
            }

            $sectionNames = collect($request->input('sections', []))
                ->map(fn ($n) => trim((string) $n))
                ->filter()
                ->unique(fn ($n) => mb_strtolower($n))
                ->values();

            $existing = $class->sections()->get()->keyBy(fn (Section $s) => mb_strtolower($s->name));
            $keepIds = [];

            foreach ($sectionNames as $name) {
                $key = mb_strtolower($name);
                if ($existing->has($key)) {
                    $keepIds[] = $existing[$key]->id;
                    continue;
                }
                $section = $class->sections()->create([
                    'name' => $name,
                    'status' => 'active',
                ]);
                $keepIds[] = $section->id;
            }

            $class->sections()
                ->whereNotIn('id', $keepIds)
                ->whereDoesntHave('students')
                ->delete();

            return $class->fresh(['sections']);
        });
    }
}
