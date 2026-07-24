<?php

namespace App\Http\Controllers\School;

use App\Services\School\LedgerService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LedgerController extends SchoolController
{
    public function __construct(protected LedgerService $ledgerService)
    {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $year = (int) ($request->query('year') ?: now()->year);
        $data = $this->ledgerService->indexData($schoolId, $request->query('q'), $year);

        return $this->schoolView('ledger.index', array_merge([
            'pageTitle' => __('school.menu.ledger'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.ledger')],
            ],
        ], $data));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:incoming,outgoing,income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
            'payment_type' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->ledgerService->store(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.ledger.index')
            ->with('success', __('school.ledger.saved'));
    }

    public function update(Request $request, int $entry): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:incoming,outgoing,income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
            'payment_type' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->ledgerService->update(SchoolContext::requireSchoolId(), $entry, $data);

        return redirect()
            ->route('school.ledger.index')
            ->with('success', __('school.ledger.updated'));
    }

    public function destroy(int $entry): RedirectResponse
    {
        $this->ledgerService->destroy(SchoolContext::requireSchoolId(), $entry);

        return redirect()
            ->route('school.ledger.index')
            ->with('success', __('school.ledger.deleted'));
    }
}
