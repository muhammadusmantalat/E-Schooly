@extends('web.layouts.school')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-end gap-3 mb-4">
        <div class="page-header__actions">
            @include('web.components.button', [
                'href' => '#',
                'text' => __('school.modules.create_exam'),
                'icon' => 'fa-plus',
                'variant' => 'primary',
            ])
        </div>
    </div>

    <div class="card card--flat">
        <div class="card__body p-0">
            <div class="table-wrapper border-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('school.table.name') }}</th>
                            <th>{{ __('school.table.class') }}</th>
                            <th>{{ __('school.table.date') }}</th>
                            <th>{{ __('school.table.status') }}</th>
                            <th>{{ __('school.table.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fa-solid fa-file-pen fa-2x mb-3 d-block opacity-50"></i>
                                {{ __('school.table.no_records') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
