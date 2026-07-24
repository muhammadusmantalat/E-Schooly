<?php

namespace App\Http\Controllers\School;

use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Services\School\ClassService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClassController extends SchoolController
{
    public function __construct(protected ClassService $classService)
    {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $data = $this->classService->indexData($schoolId, $request->query('q'));

        return $this->schoolView('classes.index', array_merge([
            'pageTitle' => __('school.menu.classes'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.classes')],
            ],
        ], $data));
    }

    public function create()
    {
        return $this->schoolView('classes.create', $this->formData([
            'pageTitle' => __('school.classes.add_class_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.classes'), 'url' => route('school.classes.index')],
                ['label' => __('school.students.add_short')],
            ],
            'schoolClass' => null,
            'formAction' => route('school.classes.store'),
            'formMethod' => 'POST',
            'submitLabel' => __('school.classes.create_class'),
        ]));
    }

    public function store(StoreClassRequest $request): RedirectResponse
    {
        $this->classService->persist($request);

        return redirect()
            ->route('school.classes.index')
            ->with('success', __('school.classes.class_added'));
    }

    public function edit(SchoolClass $class)
    {
        $this->authorizeClass($class);
        $class->load('sections');

        return $this->schoolView('classes.create', $this->formData([
            'pageTitle' => __('school.classes.edit_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.classes'), 'url' => route('school.classes.index')],
                ['label' => __('common.buttons.edit')],
            ],
            'schoolClass' => $class,
            'formAction' => route('school.classes.update', $class),
            'formMethod' => 'PUT',
            'submitLabel' => __('common.buttons.save'),
        ]));
    }

    public function update(UpdateClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $this->authorizeClass($class);
        $this->classService->persist($request, $class);

        return redirect()
            ->route('school.classes.index')
            ->with('success', __('school.classes.updated'));
    }

    public function destroy(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorizeClass($class);

        if ($class->students()->exists()) {
            return redirect()
                ->route('school.classes.index')
                ->with('error', __('school.classes.cannot_delete_with_students'));
        }

        $class->sections()->delete();
        $class->delete();

        return redirect()
            ->route('school.classes.index')
            ->with('success', __('school.classes.deleted'));
    }

    public function destroySection(Request $request, Section $section): RedirectResponse
    {
        $class = $section->schoolClass;
        abort_unless($class, 404);
        $this->authorizeClass($class);

        if ($section->students()->exists()) {
            return redirect()
                ->route('school.classes.index')
                ->with('error', __('school.classes.cannot_delete_section_with_students'));
        }

        $section->delete();

        return redirect()
            ->route('school.classes.index')
            ->with('success', __('school.classes.section_deleted'));
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:school_classes,id'],
        ]);

        $schoolId = auth('school')->user()->school_id;

        foreach ($data['order'] as $index => $id) {
            SchoolClass::where('id', $id)
                ->where('school_id', $schoolId)
                ->update(['numeric_order' => $index + 1]);
        }

        return redirect()
            ->route('school.classes.index')
            ->with('success', __('school.classes.order_saved'));
    }

    protected function authorizeClass(SchoolClass $class): void
    {
        abort_unless(
            (int) $class->school_id === (int) auth('school')->user()->school_id,
            404
        );
    }

    protected function formData(array $extra = []): array
    {
        return $extra;
    }
}
