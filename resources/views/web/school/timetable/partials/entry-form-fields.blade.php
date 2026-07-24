@php
    $entry = $entry ?? null;
    $sectionMap = collect($sectionsByClassId ?? [])->mapWithKeys(function ($sections, $classId) {
        return [(string) $classId => collect($sections)->map(fn ($s) => ['id' => $s['id'], 'name' => $s['name']])->values()->all()];
    });
    $selectedClassId = old('school_class_id', $entry['school_class_id'] ?? '');
    $selectedSectionId = old('section_id', $entry['section_id'] ?? '');
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="teacher_id">{{ __('school.timetable.teacher') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('teacher_id') is-invalid @enderror" id="teacher_id" name="teacher_id" required>
            <option value="">{{ __('school.timetable.all_teachers') }}</option>
            @forelse (($teachers ?? collect()) as $teacher)
                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $entry['teacher_id'] ?? '') === (string) $teacher->id)>{{ $teacher->name }}</option>
            @empty
                <option value="" disabled>No teachers yet</option>
            @endforelse
        </select>
        @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="school_class_id">{{ __('school.timetable.class') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('school_class_id') is-invalid @enderror" id="school_class_id" name="school_class_id" data-cascade-class data-sections-map='@json($sectionMap)' required>
            <option value="">{{ __('school.students.select_class') }}</option>
            @foreach (($schoolClasses ?? collect()) as $classOption)
                <option value="{{ $classOption->id }}" @selected((string) $selectedClassId === (string) $classOption->id)>{{ $classOption->name }}</option>
            @endforeach
        </select>
        @error('school_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="section_id">{{ __('school.timetable.section') }}</label>
        <select class="form-select @error('section_id') is-invalid @enderror" id="section_id" name="section_id" data-cascade-section data-selected="{{ $selectedSectionId }}">
            <option value="">{{ __('school.students.select_section') }}</option>
            @foreach ($sectionMap[(string) $selectedClassId] ?? [] as $sectionOption)
                <option value="{{ $sectionOption['id'] }}" @selected((string) $selectedSectionId === (string) $sectionOption['id'])>{{ $sectionOption['name'] }}</option>
            @endforeach
        </select>
        @error('section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="subject_id">{{ __('school.timetable.subject') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
            <option value="">{{ __('school.exams.common.select_subject') }}</option>
            @foreach (($subjectModels ?? collect()) as $subject)
                <option value="{{ $subject->id }}" @selected((string) old('subject_id', $entry['subject_id'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>
            @endforeach
        </select>
        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="day_of_week">{{ __('school.timetable.day') }} <span class="text-danger">*</span></label>
        <select class="form-select @error('day_of_week') is-invalid @enderror" id="day_of_week" name="day_of_week" required>
            @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                <option value="{{ $day }}" @selected(old('day_of_week', $entry['day'] ?? 'Monday') === $day)>{{ $day }}</option>
            @endforeach
        </select>
        @error('day_of_week')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="period_number">{{ __('school.timetable.period') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('period_number') is-invalid @enderror" id="period_number" name="period_number" min="1" value="{{ old('period_number', $entry['period'] ?? 1) }}" required>
        @error('period_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="starts_at">{{ __('school.timetable.start_time') }} <span class="text-danger">*</span></label>
        <input type="time" class="form-control @error('starts_at') is-invalid @enderror" id="starts_at" name="starts_at" value="{{ old('starts_at', $entry['starts_at'] ?? '08:00') }}" required>
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="ends_at">{{ __('school.timetable.end_time') }} <span class="text-danger">*</span></label>
        <input type="time" class="form-control @error('ends_at') is-invalid @enderror" id="ends_at" name="ends_at" value="{{ old('ends_at', $entry['ends_at'] ?? '08:45') }}" required>
        @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="room">{{ __('school.timetable.room') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room', $entry['room_raw'] ?? '') }}" placeholder="Room" required>
        @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
