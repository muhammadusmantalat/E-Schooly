@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.exams.questions.update', $question) }}" novalidate>
            @csrf
            @method('PUT')
            <div class="exams-form-card school-reveal">
                @include('web.school.exams.questions._form')
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('school.exams.questions.index'),
                    'saveLabel' => __('common.buttons.update'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
@endpush
