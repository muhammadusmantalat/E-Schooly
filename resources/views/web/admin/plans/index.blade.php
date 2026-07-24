@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.plans.create'),
                    'text' => __('admin.plans.create'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.plans.title') }}</h3>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.plans.duration') }}</th>
                                <th>{{ __('admin.plans.price_afn') }}</th>
                                <th>{{ __('admin.plans.price_pkr') }}</th>
                                <th>{{ __('admin.plans.max_students') }}</th>
                                <th>{{ __('admin.plans.recommended') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($plans as $plan)
                                <tr>
                                    <td>
                                        <strong>{{ $plan->name }}</strong>
                                        <div class="small text-muted">{{ $plan->slug }}</div>
                                    </td>
                                    <td>{{ $plan->duration_days }}</td>
                                    <td>{{ number_format($plan->price_afn, 0) }}</td>
                                    <td>{{ number_format($plan->price_pkr, 0) }}</td>
                                    <td>{{ $plan->max_students ?? __('admin.plans.unlimited') }}</td>
                                    <td>
                                        @if ($plan->is_recommended)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.plans.edit', $plan) }}" class="students-table__action"><i class="fa-solid fa-pen"></i></a>
                                        <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="d-inline" onsubmit="return confirm(@json(__('admin.plans.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="students-table__action students-table__action--danger"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('admin.plans.no_results') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
