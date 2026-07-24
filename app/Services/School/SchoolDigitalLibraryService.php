<?php

namespace App\Services\School;

use App\Models\DigitalLibraryCategory;
use App\Models\DigitalLibraryResource;
use App\Repositories\DigitalLibraryCategoryRepository;
use App\Repositories\DigitalLibraryResourceRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SchoolDigitalLibraryService
{
    private const CATEGORY_TONES = ['blue', 'green', 'orange', 'purple', 'red'];

    private const ACCESS_MAP = [
        'all_students' => 'public',
        'class_only' => 'students',
        'teacher_only' => 'teachers',
        'public' => 'public',
        'students' => 'students',
        'teachers' => 'teachers',
    ];

    public function __construct(
        protected DigitalLibraryCategoryRepository $categories,
        protected DigitalLibraryResourceRepository $resources,
        protected SchoolOptionsService $options,
    ) {
    }

    public function index(int $schoolId, ?string $search = null, ?string $categoryFilter = null): array
    {
        $categoryItems = $this->categories->listForSchool($schoolId);
        $resourceItems = $this->resources->listForSchool($schoolId, $search);

        if ($categoryFilter && $categoryFilter !== 'all') {
            $resourceItems = $resourceItems->filter(function (DigitalLibraryResource $r) use ($categoryFilter) {
                return strcasecmp($r->category?->name ?? '', $categoryFilter) === 0;
            })->values();
        }

        $downloads = (int) $resourceItems->sum('downloads');
        $views = (int) $resourceItems->sum('views');
        $pending = $resourceItems->where('status', 'draft')->count();
        $options = $this->options->forSchool($schoolId);

        return [
            'stats' => [
                'resources' => $resourceItems->count(),
                'categories' => $categoryItems->count(),
                'downloads' => $downloads,
                'pending' => $pending,
                'views' => $views,
            ],
            'categories' => $categoryItems->map(fn (DigitalLibraryCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'count' => $cat->resources->count(),
            ])->all(),
            'resources' => collect($this->formatResources($resourceItems)),
            'categoryTabs' => $categoryItems->pluck('name')->values()->all(),
            'schoolClasses' => $options['schoolClasses'],
            'subjectModels' => $options['subjectModels'],
            'activeFilter' => $categoryFilter ?: 'all',
        ];
    }

    public function storeResource(int $schoolId, array $data, ?UploadedFile $file = null): DigitalLibraryResource
    {
        $path = null;
        if ($file) {
            $path = $file->store('digital-library/'.$schoolId, 'public');
        }

        return $this->resources->create([
            'school_id' => $schoolId,
            'digital_library_category_id' => (int) $data['digital_library_category_id'],
            'uploaded_by' => ! empty($data['uploaded_by']) ? (int) $data['uploaded_by'] : null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'school_class_id' => ! empty($data['school_class_id']) ? (int) $data['school_class_id'] : null,
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'file_path' => $path ?? '',
            'access_type' => self::ACCESS_MAP[$data['access_type'] ?? 'public'] ?? 'public',
            'allow_download' => ! empty($data['allow_download']),
            'status' => $data['status'] ?? 'published',
            'downloads' => 0,
            'views' => 0,
        ]);
    }

    public function findResource(int $schoolId, int $id): DigitalLibraryResource
    {
        return $this->resources->findOrFailForSchool($schoolId, $id, [
            'category:id,name',
            'schoolClass:id,name',
            'subject:id,name',
        ]);
    }

    public function updateResource(DigitalLibraryResource $resource, array $data, ?UploadedFile $file = null): DigitalLibraryResource
    {
        $payload = [
            'digital_library_category_id' => (int) $data['digital_library_category_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'school_class_id' => ! empty($data['school_class_id']) ? (int) $data['school_class_id'] : null,
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'access_type' => self::ACCESS_MAP[$data['access_type'] ?? $resource->access_type] ?? $resource->access_type,
            'allow_download' => ! empty($data['allow_download']),
            'status' => $data['status'] ?? $resource->status,
        ];

        if ($file) {
            if ($resource->file_path) {
                Storage::disk('public')->delete($resource->file_path);
            }
            $payload['file_path'] = $file->store('digital-library/'.$resource->school_id, 'public');
        }

        return $this->resources->update($resource, $payload);
    }

    public function deleteResource(DigitalLibraryResource $resource): void
    {
        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }
        $this->resources->delete($resource);
    }

    public function downloadResource(DigitalLibraryResource $resource): DigitalLibraryResource
    {
        $resource->increment('downloads');
        $resource->increment('views');

        return $resource->fresh();
    }

    public function storeCategory(int $schoolId, array $data): DigitalLibraryCategory
    {
        return $this->categories->create([
            'school_id' => $schoolId,
            'name' => $data['name'],
            'status' => 'active',
        ]);
    }

    public function findCategory(int $schoolId, int $id): DigitalLibraryCategory
    {
        return $this->categories->findOrFailForSchool($schoolId, $id);
    }

    public function deleteCategory(DigitalLibraryCategory $category): void
    {
        foreach ($category->resources as $resource) {
            $this->deleteResource($resource);
        }
        $this->categories->delete($category);
    }

    public function teacherIndex(int $schoolId, int $teacherId): array
    {
        $all = $this->resources->listForSchool($schoolId);
        $mine = $all->where('uploaded_by', $teacherId)->values();
        $shared = $mine->where('status', 'published');
        $downloads = (int) $mine->sum('downloads');

        return [
            'stats' => [
                'uploads' => $mine->count(),
                'shared' => $shared->count(),
                'downloads' => $downloads,
                'pending' => $mine->where('status', 'draft')->count(),
            ],
            'recent' => $mine->take(5)->values()->map(fn (DigitalLibraryResource $r, int $i) => [
                'id' => $r->id,
                'title' => $r->title,
                'meta' => $r->category?->name ?? '—',
                'time' => $r->created_at?->diffForHumans() ?? '—',
                'icon' => 'fa-file-'.(strtolower(pathinfo((string) $r->file_path, PATHINFO_EXTENSION) ?: 'pdf') === 'pdf' ? 'pdf' : 'lines'),
                'tone' => self::CATEGORY_TONES[$i % count(self::CATEGORY_TONES)],
                'file_url' => $r->file_url,
                'allow_download' => (bool) $r->allow_download,
            ])->all(),
            'searchTags' => collect(['All'])->merge(
                $this->categories->listForSchool($schoolId)->pluck('name')
            )->unique()->values()->all(),
            'searchResults' => $this->formatTeacherSearchResults($all),
            'materials' => $mine->take(50)->map(function (DigitalLibraryResource $r) {
                $ext = strtolower(pathinfo((string) $r->file_path, PATHINFO_EXTENSION) ?: 'pdf');
                $category = strtolower($r->category?->name ?? '');

                return [
                    'id' => $r->id,
                    'title' => $r->title,
                    'type' => strtoupper($ext),
                    'ext' => $ext,
                    'category' => $r->category?->name ?? '—',
                    'class' => $r->schoolClass?->name ?? '—',
                    'school_class_id' => $r->school_class_id,
                    'subject' => $r->subject?->name ?? ($r->category?->name ?? '—'),
                    'downloads' => (int) $r->downloads,
                    'status' => $r->status === 'published' ? 'shared' : 'pending',
                    'raw_status' => $r->status,
                    'file_url' => $r->file_url,
                    'allow_download' => (bool) $r->allow_download,
                    'created_at' => $r->created_at?->timestamp ?? 0,
                    'tab' => match (true) {
                        str_contains($category, 'assign') => 'assignments',
                        str_contains($category, 'note') => 'notes',
                        $ext === 'pdf' => 'pdfs',
                        default => 'notes',
                    },
                ];
            })->values()->all(),
        ];
    }

    protected function formatResources(Collection $items): array
    {
        return $items->map(function (DigitalLibraryResource $res, int $index) {
            $ext = strtoupper(pathinfo($res->file_path, PATHINFO_EXTENSION) ?: 'FILE');

            return [
                'id' => $res->id,
                'title' => $res->title,
                'description' => $res->description,
                'file' => $ext,
                'file_url' => $res->file_url,
                'category' => $res->category?->name ?? '—',
                'category_id' => $res->digital_library_category_id,
                'category_tone' => self::CATEGORY_TONES[$index % count(self::CATEGORY_TONES)],
                'class' => $res->schoolClass?->name ?? '—',
                'school_class_id' => $res->school_class_id,
                'subject' => $res->subject?->name ?? '—',
                'subject_id' => $res->subject_id,
                'views' => (int) $res->views,
                'downloads' => (int) $res->downloads,
                'access_type' => $res->access_type,
                'allow_download' => (bool) $res->allow_download,
                'status' => $res->status,
            ];
        })->all();
    }

    protected function formatTeacherSearchResults(Collection $items): array
    {
        $icons = ['fa-book', 'fa-file-lines', 'fa-book-open', 'fa-flask', 'fa-atom'];

        return $items->take(20)->map(function (DigitalLibraryResource $res, int $index) use ($icons) {
            return [
                'id' => $res->id,
                'title' => $res->title,
                'type' => $res->category?->name ?? 'Resource',
                'class' => $res->schoolClass?->name ?? '—',
                'tag' => strtolower($res->category?->name ?? 'all'),
                'icon' => $icons[$index % count($icons)],
                'tone' => self::CATEGORY_TONES[$index % count(self::CATEGORY_TONES)],
                'file_url' => $res->file_url,
                'allow_download' => (bool) $res->allow_download,
            ];
        })->all();
    }

    public function findTeacherResource(int $schoolId, int $teacherId, int $id): DigitalLibraryResource
    {
        $resource = $this->findResource($schoolId, $id);
        abort_unless((int) $resource->uploaded_by === $teacherId, 403);

        return $resource;
    }

    public function shareResource(DigitalLibraryResource $resource, ?int $classId = null): DigitalLibraryResource
    {
        $resource->forceFill([
            'school_class_id' => $classId,
            'access_type' => $classId ? 'class_only' : 'all_students',
            'status' => 'published',
        ])->save();

        return $resource->fresh(['category', 'schoolClass', 'subject']);
    }
}
