<?php

namespace App\Http\Controllers\School;

use App\Services\School\FinanceService;
use App\Services\School\ReportService;
use App\Support\Currency;
use App\Support\SchoolContext;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends SchoolController
{
    public function __construct(
        protected ReportService $reportService,
        protected FinanceService $financeService
    ) {
    }

    public function index()
    {
        $data = $this->financeService->reportOverviewData(SchoolContext::requireSchoolId());

        return $this->schoolView('reports.index', array_merge([
            'pageTitle' => __('school.menu.reports'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.reports')],
            ],
        ], $data));
    }

    public function students(Request $request)
    {
        $filters = $request->only(['q', 'class', 'section', 'period', 'status']);
        $data = $this->reportService->studentsReport(
            SchoolContext::requireSchoolId(),
            $request->query('q'),
            $filters
        );

        return $this->schoolView('reports.students', array_merge([
            'pageTitle' => __('school.reports.student_remaining'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.reports'), 'url' => route('school.reports.index')],
                ['label' => __('school.students.title')],
            ],
        ], $data));
    }

    public function families(Request $request)
    {
        $filters = $request->only(['q', 'period']);
        $data = $this->reportService->familiesReport(
            SchoolContext::requireSchoolId(),
            $request->query('q'),
            $filters
        );

        return $this->schoolView('reports.families', array_merge([
            'pageTitle' => __('school.reports.family_remaining'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.reports'), 'url' => route('school.reports.index')],
                ['label' => __('school.families.title')],
            ],
        ], $data));
    }

    public function studentsDownload(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'class', 'section', 'period', 'status']);
        $data = $this->reportService->studentsReport(
            SchoolContext::requireSchoolId(),
            $request->query('q'),
            $filters
        );

        return $this->downloadReportHtml(
            'web.school.reports.print-students',
            $data,
            'student-remaining-report-'.now()->format('Ymd').'.html'
        );
    }

    public function familiesDownload(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'period']);
        $data = $this->reportService->familiesReport(
            SchoolContext::requireSchoolId(),
            $request->query('q'),
            $filters
        );

        return $this->downloadReportHtml(
            'web.school.reports.print-families',
            $data,
            'family-remaining-report-'.now()->format('Ymd').'.html'
        );
    }

    protected function downloadReportHtml(string $view, array $data, string $filename): StreamedResponse
    {
        $admin = auth('school')->user();
        $school = $admin?->school;
        $currency = Currency::resolve(
            $school?->currency ?? $admin?->currency,
            $school?->country ?? $admin?->country
        );

        $html = view($view, array_merge($data, [
            'schoolName' => $school?->name ?? 'E-School',
            'schoolAddress' => $school?->address ?? '',
            'schoolCurrency' => $currency,
            'generatedAt' => now(),
        ]))->render();

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, $filename, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
