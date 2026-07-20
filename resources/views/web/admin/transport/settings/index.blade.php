@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-module-page admin-module-page students-page">
        <div class="transport-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.transport.settings.create'),
                'text' => __('admin.transport.settings.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.transport.settings.driver_mobile') }}</th>
                                <th>{{ __('admin.transport.settings.distance_type') }}</th>
                                <th>{{ __('admin.transport.settings.fee_type') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($settings as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item['mobile'] }}</td>
                                    <td>{{ $item['distance'] }}</td>
                                    <td>{{ $item['fee_type'] }}</td>
                                    <td class="text-end">@include('web.admin.transport.partials.table-actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.transport.partials.pagination', ['total' => count($settings)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.transportMessages = { saved: @json(__('admin.transport.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
