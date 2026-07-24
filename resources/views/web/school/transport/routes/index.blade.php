@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-module-page school-module-page students-page">
        <div class="transport-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.transport.routes.create'),
                'text' => __('school.transport.routes.add_btn'),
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
                                <th>{{ __('school.transport.routes.route_name') }}</th>
                                <th>{{ __('school.transport.routes.vehicle_number') }}</th>
                                <th>{{ __('school.transport.routes.start') }}</th>
                                <th>{{ __('school.transport.routes.stop') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($routes as $route)
                                <tr>
                                    <td class="fw-semibold">{{ $route['name'] }}</td>
                                    <td>{{ $route['vehicle'] }}</td>
                                    <td>{{ $route['start'] }}</td>
                                    <td>{{ $route['stop'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.transport.partials.table-actions', [
                                            'deleteUrl' => route('school.transport.routes.destroy', $route['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">{{ __('school.dashboard.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.transport.partials.pagination', ['total' => count($routes)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
