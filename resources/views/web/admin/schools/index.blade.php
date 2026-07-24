@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.schools.create'),
                    'text' => __('admin.schools.create'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.schools.title') }}</h3>
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="students-toolbar__search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="{{ __('admin.schools.search_placeholder') }}">
                    </div>
                    <select name="country" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                        <option value="">{{ __('admin.table.country') }}</option>
                        <option value="AF" @selected($filters['country'] === 'AF')>AF</option>
                        <option value="PK" @selected($filters['country'] === 'PK')>PK</option>
                    </select>
                </form>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.table.email') }}</th>
                                <th>{{ __('admin.table.plan') }}</th>
                                <th>{{ __('admin.schools.branches_count') }}</th>
                                <th>{{ __('admin.table.country') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schools as $school)
                                <tr>
                                    <td><strong>{{ $school->name }}</strong></td>
                                    <td>{{ $school->email ?? '—' }}</td>
                                    <td>{{ $school->subscription?->plan?->name ?? '—' }}</td>
                                    <td>{{ $school->branches_count }}</td>
                                    <td>{{ $school->country }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.schools.show', $school) }}" class="students-table__action" title="View"><i class="fa-solid fa-eye"></i></a>
                                        <a href="{{ route('admin.schools.edit', $school) }}" class="students-table__action" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <form action="{{ route('admin.schools.destroy', $school) }}" method="POST" class="d-inline" onsubmit="return confirm(@json(__('admin.schools.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="students-table__action students-table__action--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('admin.schools.no_results') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($schools->hasPages())
                <div class="p-3">{{ $schools->links() }}</div>
            @endif
        </div>
    </div>
@endsection
