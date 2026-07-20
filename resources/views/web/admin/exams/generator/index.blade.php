@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.exams.generator.create'),
                'text' => __('admin.exams.generator.add_btn'),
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
                                <th>{{ __('admin.exams.common.class') }}</th>
                                <th>{{ __('admin.exams.common.subject') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($papers as $paper)
                                <tr>
                                    <td class="fw-semibold">{{ $paper['class'] }}</td>
                                    <td>{{ $paper['subject'] }}</td>
                                    <td class="text-end">
                                        <div class="exams-table-actions">
                                            <button type="button" class="exams-table-actions__btn" title="{{ __('common.buttons.view') }}"><i class="fa-solid fa-eye"></i></button>
                                            <button type="button" class="exams-table-actions__btn" title="{{ __('common.buttons.download') }}"><i class="fa-solid fa-download"></i></button>
                                            <button type="button" class="exams-table-actions__btn exams-table-actions__btn--danger" data-exams-delete title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.exams.partials.pagination', ['total' => count($papers)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
