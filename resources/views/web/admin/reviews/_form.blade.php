@php $r = $review; @endphp
<div class="student-form__card school-reveal">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h3 class="student-form__card-title mb-0">{{ $r ? __('admin.reviews.edit') : __('admin.reviews.create') }}</h3>
        <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="author_name">{{ __('admin.reviews.author') }}</label>
            <input type="text" name="author_name" id="author_name" class="form-control" value="{{ old('author_name', $r?->author_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="role">{{ __('admin.reviews.role') }}</label>
            <input type="text" name="role" id="role" class="form-control" value="{{ old('role', $r?->role) }}" placeholder="School Owner">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="school_name">{{ __('admin.reviews.school_name') }}</label>
            <input type="text" name="school_name" id="school_name" class="form-control" value="{{ old('school_name', $r?->school_name) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="school_id">{{ __('admin.reviews.linked_school') }}</label>
            <select name="school_id" id="school_id" class="form-select">
                <option value="">—</option>
                @foreach ($schools as $school)
                    <option value="{{ $school->id }}" @selected(old('school_id', $r?->school_id) == $school->id)>{{ $school->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="quote">{{ __('admin.reviews.quote') }}</label>
            <textarea name="quote" id="quote" rows="4" class="form-control" required>{{ old('quote', $r?->quote) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="rating">{{ __('admin.reviews.rating') }}</label>
            <select name="rating" id="rating" class="form-select" required>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected(old('rating', $r?->rating ?? 5) == $i)>{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="sort_order">{{ __('admin.reviews.sort_order') }}</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control" min="0" value="{{ old('sort_order', $r?->sort_order ?? 0) }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check mb-2">
                <input type="checkbox" name="is_published" id="is_published" value="1" class="form-check-input" @checked(old('is_published', $r?->is_published))>
                <label class="form-check-label" for="is_published">{{ __('admin.reviews.published') }}</label>
            </div>
        </div>
    </div>
</div>
