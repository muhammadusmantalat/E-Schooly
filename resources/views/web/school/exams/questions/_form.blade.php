@php
    $isEdit = ! empty($question);
    $options = $question?->options ?? [];
    $choices = $options['choices'] ?? (is_array($options) && ! isset($options['explanation']) ? $options : []);
    $explanation = $options['explanation'] ?? '';
    $typeMap = [
        'mcq' => 'MCQ',
        'short' => 'Short Question',
        'true_false' => 'True/False',
        'fill_blank' => 'Fill in the Blanks',
        'long' => 'Long Question',
    ];
    $sectionMap = collect($sectionsByClassId ?? [])->mapWithKeys(function ($sections, $classId) {
        return [(string) $classId => collect($sections)->pluck('name')->values()->all()];
    });
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="question_type">{{ __('school.exams.common.select_type') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('type') is-invalid @enderror" id="question_type" name="type" required>
            @foreach ($typeMap as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $question?->type ?? 'mcq') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="school_class_id">{{ __('school.exams.common.class') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('school_class_id') is-invalid @enderror" id="school_class_id" name="school_class_id" data-cascade-class data-sections-map='@json($sectionMap)' required>
            <option value="">{{ __('school.exams.common.select_class') }}</option>
            @foreach (($schoolClasses ?? collect()) as $classOption)
                <option value="{{ $classOption->id }}" @selected((string) old('school_class_id', $question?->school_class_id) === (string) $classOption->id)>{{ $classOption->name }}</option>
            @endforeach
        </select>
        @error('school_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="section">{{ __('school.exams.common.section') }}</label>
        <select class="form-select @error('section') is-invalid @enderror" id="section" name="section" data-cascade-section data-selected="{{ old('section', $question?->section) }}">
            <option value="">{{ __('school.exams.common.select_section') }}</option>
        </select>
        @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="subject_id">{{ __('school.exams.common.subject') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
            <option value="">{{ __('school.exams.common.select_subject') }}</option>
            @foreach (($subjectModels ?? collect()) as $subject)
                <option value="{{ $subject->id }}" @selected((string) old('subject_id', $question?->subject_id) === (string) $subject->id)>{{ $subject->name }}</option>
            @endforeach
        </select>
        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="chapter">{{ __('school.exams.common.chapter') }}</label>
        <input type="text" class="form-control @error('chapter') is-invalid @enderror" id="chapter" name="chapter" value="{{ old('chapter', $question?->chapter) }}" placeholder="{{ __('school.exams.common.chapter') }}">
        @error('chapter')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="marks">{{ __('school.exams.common.marks') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('marks') is-invalid @enderror" id="marks" name="marks" min="1" value="{{ old('marks', $question?->marks ?? 2) }}" required>
        @error('marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="question">{{ __('school.exams.common.question') }} <span class="text-danger">*</span></label>
        <textarea class="form-control @error('question') is-invalid @enderror" id="question" name="question" rows="3" required placeholder="{{ __('school.exams.common.question') }}">{{ old('question', $question?->question) }}</textarea>
        @error('question')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('school.exams.questions.options') }}</label>
        <input type="text" class="form-control mb-2 @error('option_a') is-invalid @enderror" name="option_a" value="{{ old('option_a', $choices[0] ?? '') }}" placeholder="Option A">
        <input type="text" class="form-control mb-2 @error('option_b') is-invalid @enderror" name="option_b" value="{{ old('option_b', $choices[1] ?? '') }}" placeholder="Option B">
        <input type="text" class="form-control mb-2 @error('option_c') is-invalid @enderror" name="option_c" value="{{ old('option_c', $choices[2] ?? '') }}" placeholder="Option C">
        <input type="text" class="form-control @error('option_d') is-invalid @enderror" name="option_d" value="{{ old('option_d', $choices[3] ?? '') }}" placeholder="Option D">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="answer">{{ __('school.exams.questions.correct_answer') }}</label>
        <input type="text" class="form-control mb-3 @error('answer') is-invalid @enderror" id="answer" name="answer" value="{{ old('answer', $question?->answer) }}" placeholder="{{ __('school.exams.questions.correct_answer') }}">
        <label class="form-label" for="explanation">{{ __('school.exams.questions.explanation') }}</label>
        <textarea class="form-control @error('explanation') is-invalid @enderror" id="explanation" name="explanation" rows="4" placeholder="{{ __('school.exams.questions.explanation') }}">{{ old('explanation', $explanation) }}</textarea>
    </div>
</div>
