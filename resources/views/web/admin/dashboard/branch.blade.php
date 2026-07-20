@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/branch-dashboard.css') }}?v={{ filemtime(public_path('web/css/branch-dashboard.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @include('web.admin.partials.branch-dashboard', ['branch' => $branch])
@endsection
