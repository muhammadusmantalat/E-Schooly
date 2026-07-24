<?php

namespace App\Http\Controllers\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\DigitalLibraryCategory;
use App\Services\School\SchoolChatService;
use App\Services\School\SchoolDigitalLibraryService;
use App\Services\Teacher\TeacherClassService;
use App\Services\Teacher\TeacherOnlineClassService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModulePageController extends TeacherBaseController
{
    public function __construct(
        protected SchoolDigitalLibraryService $libraryService,
        protected TeacherOnlineClassService $onlineClassService,
        protected TeacherClassService $classService,
        protected SchoolChatService $chatService,
        protected TeacherRepositoryInterface $teachers,
    ) {
    }

    public function onlineClasses()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->onlineClassService->listForTeacher($teacher);

        return $this->teacherView('online-classes.index', [
            'pageTitle' => __('teacher.online_classes.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.online_classes.title')]]),
            ...$data,
        ]);
    }

    public function createOnlineClass()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->onlineClassService->listForTeacher($teacher);
        $options = $this->classService->formOptions($teacher);

        return $this->teacherView('online-classes.create', [
            'pageTitle' => __('teacher.online_classes.create_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.online_classes.title'), 'url' => route('teacher.online-classes.index')],
                ['label' => __('teacher.online_classes.create_title')],
            ]),
            'templates' => $data['templates'],
            'liveStudents' => [],
            ...$options,
        ]);
    }

    public function storeOnlineClass(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'auto_generate' => ['nullable', 'boolean'],
            'mark_live' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['auto_generate'] = $request->boolean('auto_generate', true);
        $data['mark_live'] = $request->boolean('mark_live');

        $this->onlineClassService->store($teacher, $data);

        return redirect()
            ->route('teacher.online-classes.index')
            ->with('success', __('teacher.online_classes.saved'));
    }

    public function chat(Request $request)
    {
        $data = $this->chatService->index(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->teacherView('chat.index', array_merge([
            'pageTitle' => __('teacher.chat.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.chat.title')]]),
            'hidePageHead' => true,
        ], $data));
    }

    public function aiChat()
    {
        return $this->teacherView('chat.ai', [
            'pageTitle' => __('teacher.chat.ai_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.chat.title'), 'url' => route('teacher.chat.index')],
                ['label' => __('teacher.chat.ai_title')],
            ]),
            'hidePageHead' => true,
            'threads' => [
                ['id' => 1, 'title' => __('teacher.chat.new_chat'), 'active' => true],
            ],
        ]);
    }

    public function digitalLibrary()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->libraryService->teacherIndex(
            SchoolContext::requireSchoolId(),
            (int) $teacher->id
        );

        $options = $this->classService->formOptions($teacher);
        $categories = DigitalLibraryCategory::query()
            ->where('school_id', $teacher->school_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        $students = $this->teachers->studentsForTeacher($teacher)
            ->where('status', 'active')
            ->values()
            ->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'initial' => strtoupper(substr($s->name, 0, 1)),
                'class' => $s->schoolClass?->name ?? ($s->class ?: '—'),
                'school_class_id' => $s->school_class_id,
                'shared' => false,
            ])
            ->all();

        $classOptions = collect($options['schoolClasses'] ?? [])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])
            ->values()
            ->all();

        return $this->teacherView('digital-library.index', array_merge([
            'pageTitle' => __('teacher.digital_library.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.digital_library.title')]]),
            'categories' => $categories,
            'students' => $students,
            'shareClasses' => $classOptions,
        ], $data, $options));
    }

    public function storeDigitalLibrary(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'digital_library_category_id' => ['required', 'integer', 'exists:digital_library_categories,id'],
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'access_type' => ['nullable', 'string', 'in:all_students,class_only,teacher_only,public,students,teachers'],
            'allow_download' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'in:draft,published'],
            'file' => ['required', 'file', 'max:51200', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,gif,webp,epub,mp4,mp3'],
        ]);

        $data['allow_download'] = $request->boolean('allow_download', true);
        $data['status'] = $data['status'] ?? 'published';
        $data['uploaded_by'] = $teacher->id;
        $data['access_type'] = $data['access_type'] ?? 'class_only';

        $this->libraryService->storeResource(
            SchoolContext::requireSchoolId(),
            $data,
            $request->file('file')
        );

        return redirect()
            ->route('teacher.digital-library.index')
            ->with('success', __('teacher.digital_library.saved'));
    }

    public function downloadDigitalLibrary(int $resource): StreamedResponse|RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $model = $this->libraryService->findResource(SchoolContext::requireSchoolId(), $resource);

        if (! $model->file_path || ! Storage::disk('public')->exists($model->file_path)) {
            return redirect()
                ->route('teacher.digital-library.index')
                ->with('error', __('teacher.digital_library.file_missing'));
        }

        if (! $model->allow_download) {
            return redirect()
                ->route('teacher.digital-library.index')
                ->with('error', __('teacher.digital_library.download_disabled'));
        }

        $this->libraryService->downloadResource($model);

        return Storage::disk('public')->download(
            $model->file_path,
            $model->title.'.'.pathinfo($model->file_path, PATHINFO_EXTENSION)
        );
    }

    public function destroyDigitalLibrary(int $resource): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $model = $this->libraryService->findTeacherResource(
            SchoolContext::requireSchoolId(),
            (int) $teacher->id,
            $resource
        );
        $this->libraryService->deleteResource($model);

        return redirect()
            ->route('teacher.digital-library.index')
            ->with('success', __('teacher.digital_library.deleted'));
    }

    public function shareDigitalLibrary(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'resource_id' => ['required', 'integer', 'exists:digital_library_resources,id'],
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
        ]);

        $model = $this->libraryService->findTeacherResource(
            SchoolContext::requireSchoolId(),
            (int) $teacher->id,
            (int) $data['resource_id']
        );

        $this->libraryService->shareResource(
            $model,
            ! empty($data['school_class_id']) ? (int) $data['school_class_id'] : null
        );

        return redirect()
            ->route('teacher.digital-library.index')
            ->with('success', __('teacher.digital_library.shared'));
    }
}
