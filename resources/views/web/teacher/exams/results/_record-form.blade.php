<form action="{{ route('teacher.exams.results.store') }}" method="POST" id="recordResultForm">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="record_exam_id">{{ __('teacher.exams.common.exam_name') }}</label>
        <select class="form-select" id="record_exam_id" name="exam_id" required>
            <option value="">{{ __('teacher.exams.common.exam_name') }}</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam['id'] }}">{{ $exam['name'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="record_student_id">{{ __('teacher.students.table.name') }}</label>
        <select class="form-select" id="record_student_id" name="student_id" required>
            <option value="">{{ __('teacher.exams.report.select_student') ?? 'Select student' }}</option>
            @foreach ($students as $student)
                <option value="{{ $student['id'] }}">{{ $student['label'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="record_marks">{{ __('teacher.exams.results.marks') }}</label>
        <input type="number" class="form-control" id="record_marks" name="marks_obtained" min="0" step="0.01" required>
    </div>
    <div class="mb-0">
        <label class="form-label" for="record_remarks">Remarks</label>
        <input type="text" class="form-control" id="record_remarks" name="remarks" maxlength="500">
    </div>
</form>
