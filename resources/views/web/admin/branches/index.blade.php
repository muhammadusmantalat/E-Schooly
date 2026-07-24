@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-panel card card--flat school-reveal">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.branches.title') }}</h3>
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="students-toolbar__search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="{{ __('admin.branches.search_placeholder') }}">
                    </div>
                    <select name="school_id" class="form-select form-select-sm" style="min-width:180px" onchange="this.form.submit()">
                        <option value="">{{ __('admin.branches.all_schools') }}</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) $filters['school_id'] === (string) $school->id)>{{ $school->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.branches.school') }}</th>
                                <th>{{ __('admin.branches.city') }}</th>
                                <th>{{ __('admin.branches.principal') }}</th>
                                <th>{{ __('admin.branches.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr>
                                    <td><strong>{{ $branch->name }}</strong></td>
                                    <td>
                                        @if ($branch->school)
                                            <a href="{{ route('admin.schools.show', $branch->school) }}">{{ $branch->school->name }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $branch->city }}</td>
                                    <td>{{ $branch->principal_name ?? '—' }}</td>
                                    <td><span class="badge bg-{{ $branch->status === 'active' ? 'success' : 'secondary' }}">{{ $branch->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('admin.branches.no_results') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($branches->hasPages())
                <div class="p-3">{{ $branches->links() }}</div>
            @endif
        </div>
    </div>
@endsection
