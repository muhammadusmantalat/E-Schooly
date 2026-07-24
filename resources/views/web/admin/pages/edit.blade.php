@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
    <style>
        .ck-editor__editable_inline {
            min-height: 360px;
        }
        .ck.ck-editor {
            max-width: 100%;
        }
    </style>
@endpush

@section('content')
    <div class="student-form-page">
        <form method="POST" action="{{ route('admin.pages.update', $page->slug) }}" class="student-form school-module-page" id="sitePageForm">
            @csrf
            @method('PUT')
            <div class="student-form__card school-reveal">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h3 class="student-form__card-title mb-0">{{ $page->title }}</h3>
                    <button type="submit" class="btn btn-navy">{{ __('admin.pages.save') }}</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input type="checkbox" name="is_published" id="is_published" value="1" class="form-check-input" @checked(old('is_published', $page->is_published))>
                            <label class="form-check-label" for="is_published">{{ __('admin.pages.published') }}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="content">{{ __('admin.pages.content') }}</label>
                        <textarea name="content" id="content" rows="16" class="form-control">{{ old('content', $page->content) }}</textarea>
                        <div class="form-text">
                            Public URL:
                            <a href="{{ $page->slug === 'privacy-policy' ? route('privacy') : route('terms') }}" target="_blank" rel="noopener">
                                {{ $page->slug === 'privacy-policy' ? route('privacy') : route('terms') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        (function () {
            const textarea = document.querySelector('#content');
            if (!textarea || typeof ClassicEditor === 'undefined') return;

            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'undo', 'redo'
                    ]
                })
                .then(function (editor) {
                    const form = document.getElementById('sitePageForm');
                    if (!form) return;

                    form.addEventListener('submit', function () {
                        textarea.value = editor.getData();
                    });
                })
                .catch(function (error) {
                    console.error(error);
                });
        })();
    </script>
@endpush
