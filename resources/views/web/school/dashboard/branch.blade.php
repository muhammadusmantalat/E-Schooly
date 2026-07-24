@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/branch-dashboard.css') }}?v={{ filemtime(public_path('web/css/branch-dashboard.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @include('web.school.partials.branch-dashboard', ['branch' => $branch])
@endsection
