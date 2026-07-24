@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <div class="student-form school-module-page">
            <div class="student-form__card school-reveal">
                <h3 class="student-form__card-title mb-4">{{ __('admin.contacts.show') }}</h3>
                <dl class="row">
                    <dt class="col-sm-3 text-muted">{{ __('admin.contacts.from') }}</dt>
                    <dd class="col-sm-9">{{ $message->name }} &lt;{{ $message->email }}&gt;</dd>
                    <dt class="col-sm-3 text-muted">{{ __('admin.contacts.phone') }}</dt>
                    <dd class="col-sm-9">{{ $message->phone ?? '—' }}</dd>
                    <dt class="col-sm-3 text-muted">{{ __('admin.contacts.subject') }}</dt>
                    <dd class="col-sm-9">{{ $message->subject ?? '—' }}</dd>
                    <dt class="col-sm-3 text-muted">{{ __('admin.contacts.received') }}</dt>
                    <dd class="col-sm-9">{{ $message->created_at?->format('d M Y H:i') }}</dd>
                    <dt class="col-sm-3 text-muted">{{ __('admin.contacts.message') }}</dt>
                    <dd class="col-sm-9"><div class="p-3 bg-light rounded">{{ $message->message }}</div></dd>
                </dl>
            </div>

            <form method="POST" action="{{ route('admin.contacts.update', $message) }}" class="student-form__card school-reveal" data-delay="80">
                @csrf
                @method('PUT')
                <h3 class="student-form__card-title mb-4">Update</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="status">{{ __('admin.contacts.status') }}</label>
                        <select name="status" id="status" class="form-select" required>
                            @foreach (['new', 'read', 'replied', 'archived'] as $status)
                                <option value="{{ $status }}" @selected(old('status', $message->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="admin_notes">{{ __('admin.contacts.notes') }}</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.back') }}</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
