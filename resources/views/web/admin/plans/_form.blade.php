@php
    $p = $plan;
@endphp
<div class="student-form__card school-reveal">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h3 class="student-form__card-title mb-0">{{ $p ? __('admin.plans.edit') : __('admin.plans.create') }}</h3>
        <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">{{ __('admin.table.name') }}</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $p?->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">{{ __('admin.plans.slug') }}</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $p?->slug) }}" placeholder="auto from name">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="duration_days">{{ __('admin.plans.duration') }}</label>
            <input type="number" name="duration_days" id="duration_days" class="form-control" min="1" value="{{ old('duration_days', $p?->duration_days ?? 30) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="price_afn">{{ __('admin.plans.price_afn') }}</label>
            <input type="number" step="0.01" name="price_afn" id="price_afn" class="form-control" value="{{ old('price_afn', $p?->price_afn) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="price_pkr">{{ __('admin.plans.price_pkr') }}</label>
            <input type="number" step="0.01" name="price_pkr" id="price_pkr" class="form-control" value="{{ old('price_pkr', $p?->price_pkr) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="max_students">{{ __('admin.plans.max_students') }}</label>
            <input type="number" name="max_students" id="max_students" class="form-control" min="1" value="{{ old('max_students', $p?->max_students) }}" placeholder="{{ __('admin.plans.unlimited') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="max_branches">{{ __('admin.plans.max_branches') }}</label>
            <input type="number" name="max_branches" id="max_branches" class="form-control" min="1" value="{{ old('max_branches', $p?->max_branches) }}" placeholder="{{ __('admin.plans.unlimited') }}">
        </div>
        <div class="col-12">
            <label class="form-label" for="description">{{ __('admin.plans.description') }}</label>
            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $p?->description) }}</textarea>
        </div>
        <div class="col-md-4">
            <div class="form-check">
                <input type="checkbox" name="has_ai_assistant" id="has_ai_assistant" value="1" class="form-check-input" @checked(old('has_ai_assistant', $p?->has_ai_assistant))>
                <label class="form-check-label" for="has_ai_assistant">{{ __('admin.plans.ai') }}</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-check">
                <input type="checkbox" name="has_advanced_analytics" id="has_advanced_analytics" value="1" class="form-check-input" @checked(old('has_advanced_analytics', $p?->has_advanced_analytics))>
                <label class="form-check-label" for="has_advanced_analytics">{{ __('admin.plans.analytics') }}</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-check">
                <input type="checkbox" name="is_recommended" id="is_recommended" value="1" class="form-check-input" @checked(old('is_recommended', $p?->is_recommended))>
                <label class="form-check-label" for="is_recommended">{{ __('admin.plans.recommended') }}</label>
            </div>
        </div>
    </div>
</div>
