<?php

namespace App\Http\Controllers\School;

use App\Services\School\FeeService;
use App\Support\Currency;
use App\Support\SchoolContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FeeController extends SchoolController
{
    public function __construct(protected FeeService $feeService)
    {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $data = $this->feeService->indexData($schoolId, $request->query('q'));

        return $this->schoolView('fees.index', array_merge([
            'pageTitle' => __('school.menu.fees'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.fees')],
            ],
        ], $data));
    }

    public function families(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $data = $this->feeService->familiesData($schoolId, $request->query('q'));

        return $this->schoolView('fees.families', array_merge([
            'pageTitle' => __('school.fees.fee_families'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.fees'), 'url' => route('school.fees.index')],
                ['label' => __('school.families.title')],
            ],
        ], $data));
    }

    public function printInvoice(int $student): Response
    {
        $invoice = $this->invoiceOrAbort($student);

        return response()->view('web.school.fees.invoice', [
            'invoice' => $invoice,
            'schoolCurrency' => $this->currency(),
            'mode' => 'print',
            'autoPrint' => true,
        ]);
    }

    public function downloadInvoice(int $student): StreamedResponse
    {
        $invoice = $this->invoiceOrAbort($student);
        $currency = $this->currency();
        $filename = 'fee-invoice-'.$invoice['student']['id'].'-'.now()->format('Ymd').'.html';

        $html = view('web.school.fees.invoice', [
            'invoice' => $invoice,
            'schoolCurrency' => $currency,
            'mode' => 'download',
            'autoPrint' => false,
        ])->render();

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, $filename, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    protected function invoiceOrAbort(int $studentId): array
    {
        $invoice = $this->feeService->invoiceData(SchoolContext::requireSchoolId(), $studentId);
        abort_unless($invoice, 404);

        return $invoice;
    }

    protected function currency(): string
    {
        $admin = auth('school')->user();
        $school = $admin?->school;

        return Currency::resolve(
            $school?->currency ?? $admin?->currency,
            $school?->country ?? $admin?->country
        );
    }
}
