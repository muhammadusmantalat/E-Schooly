<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\School;
use Illuminate\Http\Request;

class BranchController extends AdminController
{
    public function index(Request $request)
    {
        $query = Branch::query()->with('school')->latest();

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->integer('school_id'));
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('principal_name', 'like', "%{$search}%");
            });
        }

        return $this->adminView('branches.index', [
            'pageTitle' => __('admin.branches.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.branches')],
            ],
            'branches' => $query->paginate(20)->withQueryString(),
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'q' => $request->string('q')->toString(),
                'school_id' => $request->input('school_id'),
            ],
        ]);
    }
}
