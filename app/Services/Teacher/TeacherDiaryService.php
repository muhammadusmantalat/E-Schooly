<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\Student;
use App\Models\StudentDiary;
use App\Models\Teacher;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TeacherDiaryService
{
    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
    ) {}

    public function listEntries(Teacher $teacher, array $filters = []): array
    {
        $classIds = $this->teacherRepository->assignedClassIds($teacher);
        $sectionIds = $this->teacherRepository->assignedSectionIds($teacher);

        $query = StudentDiary::query()
            ->where('school_id', $teacher->school_id)
            ->with(['schoolClass:id,name', 'section:id,name', 'teacher:id,name']);

        if ($classIds || $sectionIds) {
            $query->where(function ($q) use ($classIds, $sectionIds, $teacher) {
                $q->where('teacher_id', $teacher->id);
                if ($classIds) {
                    $q->orWhereIn('school_class_id', $classIds);
                }
                if ($sectionIds) {
                    $q->orWhereIn('section_id', $sectionIds);
                }
            });
        } else {
            $query->where('teacher_id', $teacher->id);
        }

        if (! empty($filters['school_class_id'])) {
            $query->where('school_class_id', (int) $filters['school_class_id']);
        }
        if (! empty($filters['section_id'])) {
            $query->where('section_id', (int) $filters['section_id']);
        }
        if (! empty($filters['diary_date'])) {
            $query->whereDate('diary_date', $filters['diary_date']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $query->where(function ($builder) use ($q) {
                $builder->where('title', 'like', "%{$q}%")
                    ->orWhere('body', 'like', "%{$q}%");
            });
        }

        return $query->latest('diary_date')
            ->latest('id')
            ->limit(200)
            ->get()
            ->map(fn (StudentDiary $diary) => [
                'id' => $diary->id,
                'class' => $diary->schoolClass?->name ?? '—',
                'section' => $diary->section?->name ?? '—',
                'date' => $diary->diary_date?->format('m/d/Y') ?? '—',
                'edited_by' => $diary->teacher?->name ?? '—',
                'status' => $diary->status,
                'can_manage' => (int) $diary->teacher_id === (int) $teacher->id,
            ])
            ->all();
    }

    public function showEntry(Teacher $teacher, int $id): ?array
    {
        $diary = $this->findDiaryForTeacher($teacher, $id);

        if (! $diary) {
            return null;
        }

        $students = Student::query()
            ->where('school_id', $teacher->school_id)
            ->when($diary->section_id, fn ($q) => $q->where('section_id', $diary->section_id))
            ->when(! $diary->section_id && $diary->school_class_id, fn ($q) => $q->where('school_class_id', $diary->school_class_id))
            ->where('status', 'active')
            ->with('family:id,guardian_name')
            ->orderBy('name')
            ->limit(200)
            ->get();

        return [
            'diary' => [
                'id' => $diary->id,
                'title' => $diary->title,
                'class' => $diary->schoolClass?->name ?? '—',
                'section' => $diary->section?->name ?? '—',
                'school_class_id' => $diary->school_class_id,
                'section_id' => $diary->section_id,
                'date' => $diary->diary_date?->toDateString() ?? '',
                'content' => $diary->body ?: '',
                'status' => $diary->status,
                'sent_by' => $diary->teacher_id === $teacher->id ? 'You' : ($diary->teacher?->name ?? '—'),
                'total_students' => $students->count(),
                'attachment_url' => $diary->attachment_url,
                'attachment_name' => $diary->attachment_path ? basename($diary->attachment_path) : null,
                'can_manage' => (int) $diary->teacher_id === (int) $teacher->id,
            ],
            'students' => $students->map(fn (Student $s) => [
                'name' => $s->name,
                'family' => $s->family?->guardian_name ?? ($s->guardian_name ?? '—'),
                'status' => $diary->status === 'published' ? 'unread' : 'draft',
            ])->all(),
        ];
    }

    public function store(Teacher $teacher, array $data, ?UploadedFile $file = null): StudentDiary
    {
        $publish = (bool) ($data['publish'] ?? false);

        $diary = StudentDiary::query()->create([
            'school_id' => $teacher->school_id,
            'teacher_id' => $teacher->id,
            'school_class_id' => $data['school_class_id'],
            'section_id' => $data['section_id'] ?? null,
            'title' => $data['title'] ?? __('teacher.diary.default_title'),
            'body' => $data['body'],
            'diary_date' => $data['diary_date'] ?? today()->toDateString(),
            'published_at' => $publish ? now() : null,
            'status' => $publish ? 'published' : 'draft',
        ]);

        if ($file) {
            $this->storeAttachment($diary, $file);
        }

        return $diary->fresh();
    }

    public function update(Teacher $teacher, int $id, array $data, ?UploadedFile $file = null): StudentDiary
    {
        $diary = $this->findOwnedDiary($teacher, $id);
        abort_unless($diary, 404);

        $publish = (bool) ($data['publish'] ?? ($diary->status === 'published'));

        $diary->forceFill([
            'school_class_id' => $data['school_class_id'] ?? $diary->school_class_id,
            'section_id' => array_key_exists('section_id', $data) ? ($data['section_id'] ?: null) : $diary->section_id,
            'title' => $data['title'] ?? $diary->title,
            'body' => $data['body'] ?? $diary->body,
            'diary_date' => $data['diary_date'] ?? $diary->diary_date?->toDateString(),
            'published_at' => $publish ? ($diary->published_at ?? now()) : null,
            'status' => $publish ? 'published' : 'draft',
        ])->save();

        if ($file) {
            $this->storeAttachment($diary, $file);
        }

        return $diary->fresh(['schoolClass', 'section', 'teacher']);
    }

    public function delete(Teacher $teacher, int $id): void
    {
        $diary = $this->findOwnedDiary($teacher, $id);
        abort_unless($diary, 404);

        if ($diary->attachment_path && Storage::disk('public')->exists($diary->attachment_path)) {
            Storage::disk('public')->delete($diary->attachment_path);
        }

        $diary->delete();
    }

    private function storeAttachment(StudentDiary $diary, UploadedFile $file): void
    {
        if ($diary->attachment_path && Storage::disk('public')->exists($diary->attachment_path)) {
            Storage::disk('public')->delete($diary->attachment_path);
        }

        $path = $file->store('diaries/'.$diary->school_id, 'public');
        $diary->forceFill(['attachment_path' => $path])->save();
    }

    private function findOwnedDiary(Teacher $teacher, int $id): ?StudentDiary
    {
        return StudentDiary::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->whereKey($id)
            ->first();
    }

    private function findDiaryForTeacher(Teacher $teacher, int $id): ?StudentDiary
    {
        $classIds = $this->teacherRepository->assignedClassIds($teacher);
        $sectionIds = $this->teacherRepository->assignedSectionIds($teacher);

        return StudentDiary::query()
            ->where('school_id', $teacher->school_id)
            ->whereKey($id)
            ->where(function ($q) use ($teacher, $classIds, $sectionIds) {
                $q->where('teacher_id', $teacher->id);
                if ($classIds) {
                    $q->orWhereIn('school_class_id', $classIds);
                }
                if ($sectionIds) {
                    $q->orWhereIn('section_id', $sectionIds);
                }
            })
            ->with(['schoolClass:id,name', 'section:id,name', 'teacher:id,name'])
            ->first();
    }
}
