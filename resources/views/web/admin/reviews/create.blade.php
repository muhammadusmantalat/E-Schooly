@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form method="POST" action="{{ route('admin.reviews.store') }}" class="student-form school-module-page">
            @csrf
            @include('web.admin.reviews._form', ['review' => null])
        </form>
    </div>
@endsection
