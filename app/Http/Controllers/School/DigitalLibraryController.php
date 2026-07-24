<?php

namespace App\Http\Controllers\School;

use App\Services\School\SchoolDigitalLibraryService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DigitalLibraryController extends SchoolController
{
    public function __construct(protected SchoolDigitalLibraryService $libraryService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->libraryService->index(
            SchoolContext::requireSchoolId(),
            $request->query('q'),
            $request->query('category')
        );

        return $this->schoolView('digital-library.index', array_merge([
            'pageTitle' => __('school.digital_library.page_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.digital_library.page_title')],
            ],
        ], $data));
    }

    public function store(Request $request): RedirectResponse
    {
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

        $this->libraryService->storeResource(
            SchoolContext::requireSchoolId(),
            $data,
            $request->file('file')
        );

        return redirect()->route('school.digital-library.index')
            ->with('success', __('school.digital_library.saved'));
    }

    public function update(Request $request, int $resource): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'digital_library_category_id' => ['required', 'integer', 'exists:digital_library_categories,id'],
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'access_type' => ['nullable', 'string', 'in:all_students,class_only,teacher_only,public,students,teachers'],
            'allow_download' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'in:draft,published'],
            'file' => ['nullable', 'file', 'max:51200', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,gif,webp,epub,mp4,mp3'],
        ]);

        $data['allow_download'] = $request->boolean('allow_download', true);
        $model = $this->libraryService->findResource(SchoolContext::requireSchoolId(), $resource);
        $this->libraryService->updateResource($model, $data, $request->file('file'));

        return redirect()->route('school.digital-library.index')
            ->with('success', __('school.digital_library.updated'));
    }

    public function destroy(int $resource): RedirectResponse
    {
        $model = $this->libraryService->findResource(SchoolContext::requireSchoolId(), $resource);
        $this->libraryService->deleteResource($model);

        return redirect()->route('school.digital-library.index')
            ->with('success', __('school.digital_library.deleted'));
    }

    public function download(int $resource): StreamedResponse|RedirectResponse
    {
        $model = $this->libraryService->findResource(SchoolContext::requireSchoolId(), $resource);

        if (! $model->file_path || ! Storage::disk('public')->exists($model->file_path)) {
            return redirect()->route('school.digital-library.index')
                ->with('error', __('school.digital_library.file_missing'));
        }

        if (! $model->allow_download) {
            return redirect()->route('school.digital-library.index')
                ->with('error', __('school.digital_library.download_disabled'));
        }

        $this->libraryService->downloadResource($model);

        return Storage::disk('public')->download($model->file_path, $model->title.'.'.pathinfo($model->file_path, PATHINFO_EXTENSION));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $this->libraryService->storeCategory(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.digital-library.index')
            ->with('success', __('school.digital_library.category_saved'));
    }

    public function destroyCategory(int $category): RedirectResponse
    {
        $model = $this->libraryService->findCategory(SchoolContext::requireSchoolId(), $category);
        $this->libraryService->deleteCategory($model);

        return redirect()->route('school.digital-library.index')
            ->with('success', __('school.digital_library.category_deleted'));
    }
}
