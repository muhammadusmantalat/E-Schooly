@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-module-page school-module-page students-page">
        <div class="transport-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.transport.allocations.create'),
                'text' => __('school.transport.allocations.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.transport.allocations.vehicle_number') }}</th>
                                <th>{{ __('school.transport.allocations.route') }}</th>
                                <th>{{ __('school.transport.allocations.point') }}</th>
                                <th>{{ __('school.transport.allocations.students') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allocations as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item['vehicle'] }}</td>
                                    <td>{{ $item['route'] }}</td>
                                    <td>{{ $item['point'] }}</td>
                                    <td>{{ $item['student'] ?? $item['students'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.transport.partials.table-actions', [
                                            'deleteUrl' => route('school.transport.allocations.destroy', $item['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">{{ __('school.dashboard.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.transport.partials.pagination', ['total' => count($allocations)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
