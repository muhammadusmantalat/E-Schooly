<form action="{{ route('school.exams.results.store') }}" method="POST" id="recordResultForm">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="record_exam_id">{{ __('school.exams.common.exam_name') }}</label>
        <select class="form-select" id="record_exam_id" name="exam_id" required>
            <option value="">{{ __('school.exams.common.exam_name') }}</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam['id'] }}">{{ $exam['name'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="record_student_id">{{ __('school.exams.common.student') }}</label>
        <select class="form-select" id="record_student_id" name="student_id" required>
            <option value="">{{ __('school.exams.report.select_student') }}</option>
            @foreach ($students as $student)
                <option value="{{ $student['id'] }}">{{ $student['label'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="record_marks">{{ __('school.exams.common.obtained') }}</label>
        <input type="number" class="form-control" id="record_marks" name="marks_obtained" min="0" step="0.01" required>
    </div>
    <div class="mb-0">
        <label class="form-label" for="record_remarks">{{ __('school.exams.common.remarks') }}</label>
        <input type="text" class="form-control" id="record_remarks" name="remarks" maxlength="500">
    </div>
</form>
