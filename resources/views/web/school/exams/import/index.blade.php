@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page school-module-page">
        <form class="exams-form-card school-reveal" method="POST" action="{{ route('school.exams.import.store') }}" enctype="multipart/form-data">
            @csrf
            <p class="text-muted mb-4">{{ __('school.exams.import.instructions') }}</p>
            @include('web.school.exams.partials.file-upload')
            @error('file')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('school.exams.import.sample') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('school.exams.import.sample_file') }}</a>
                <button type="submit" class="btn btn-navy"><i class="fa-solid fa-file-import me-1"></i>{{ __('school.exams.import.import_btn') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
