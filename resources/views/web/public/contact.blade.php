@extends('web.layouts.public')

@section('title', __('public.contact.title'))

@section('content')
    <section class="landing-hero landing-hero--compact py-5">
        <div class="container">
            <div class="text-center mb-4">
                <span class="landing-badge landing-badge--center landing-badge--blue">{{ __('public.contact.badge') }}</span>
                <h1 class="landing-section-title">{{ __('public.contact.title') }}</h1>
                <p class="text-muted">{{ __('public.contact.subtitle') }}</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-7">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="students-panel card card--flat p-4 p-md-5">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">{{ __('public.contact.name') }}</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">{{ __('public.contact.email') }}</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">{{ __('public.contact.phone') }}</label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="subject">{{ __('public.contact.subject') }}</label>
                                <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">{{ __('public.contact.message') }}</label>
                                <textarea name="message" id="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-landing-primary btn-lg">
                                    <i class="fa-solid fa-paper-plane me-2"></i>{{ __('public.contact.submit') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
