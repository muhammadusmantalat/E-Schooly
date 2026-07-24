@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="student-form school-module-page">
            @csrf
            @method('PUT')
            @include('web.admin.reviews._form', ['review' => $review])
        </form>
    </div>
@endsection
