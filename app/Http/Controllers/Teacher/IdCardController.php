<?php

namespace App\Http\Controllers\Teacher;

use App\Models\AcademicSession;
use App\Support\SchoolContext;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IdCardController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('id-card.index', array_merge([
            'pageTitle' => __('teacher.id_card.my_digital_id'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.id_card.my_digital_id')]]),
        ], ['card' => $this->cardPayload()]));
    }

    public function print(): Response
    {
        return response()->view('web.teacher.id-card.print', [
            'card' => $this->cardPayload(),
            'autoPrint' => true,
        ]);
    }

    public function download(): StreamedResponse
    {
        $card = $this->cardPayload();
        $html = view('web.teacher.id-card.print', [
            'card' => $card,
            'autoPrint' => false,
        ])->render();

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, 'teacher-id-card-'.now()->format('Ymd').'.html', [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    protected function cardPayload(): array
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $teacher->loadMissing('school:id,name,address');
        $activeSession = AcademicSession::query()
            ->where('school_id', $teacher->school_id)
            ->where('is_active', true)
            ->first();

        return [
            'school_name' => $teacher->school?->name ?? 'E-School',
            'name' => $teacher->name,
            'role' => $teacher->role_title ?: ucfirst($teacher->staff_type ?? 'teacher'),
            'department' => $teacher->department ?: '—',
            'employee_id' => $teacher->employee_id ?: ('EMP-'.str_pad((string) $teacher->id, 4, '0', STR_PAD_LEFT)),
            'issue_date' => $teacher->hire_date?->format('M d, Y') ?? '—',
            'valid_until' => $activeSession?->end_date?->format('M d, Y') ?? '—',
            'blood_group' => $teacher->blood_group ?: '—',
            'emergency' => $teacher->emergency_contact ?: ($teacher->phone ?: '—'),
            'address' => $teacher->address ?: ($teacher->school?->address ?: '—'),
            'phone' => $teacher->phone ?: '—',
            'session' => $activeSession?->title ?? '—',
            'status' => strtoupper($teacher->status ?? 'active'),
        ];
    }
}
