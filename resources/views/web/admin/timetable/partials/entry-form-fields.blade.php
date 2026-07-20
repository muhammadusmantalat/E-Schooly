<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">{{ __('admin.timetable.teacher') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="timetableTeacher"><option>Sara Ahmed</option><option>Ali Hassan</option><option>Fatima Noor</option></select>
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('admin.timetable.class') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="timetableClass"><option>8</option><option>9</option><option>10</option></select>
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('admin.timetable.section') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="timetableSection"><option>A</option><option>B</option><option>C</option></select>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('admin.timetable.subject') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="timetableSubject"><option>Mathematics</option><option>Science</option><option>English</option></select>
    </div>
    <div class="col-md-3">
        <label class="form-label">{{ __('admin.timetable.day') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="timetableDay"><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option></select>
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('admin.timetable.period') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" id="timetablePeriod" min="1" value="{{ $entry['period'] ?? 1 }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('admin.timetable.start_time') }} <span class="text-danger">*</span></label>
        <input type="time" class="form-control" id="timetableStart" value="{{ $entry['start'] ?? '08:00' }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('admin.timetable.end_time') }} <span class="text-danger">*</span></label>
        <input type="time" class="form-control" id="timetableEnd" value="{{ $entry['end'] ?? '08:45' }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">{{ __('admin.timetable.room') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="timetableRoom" value="{{ $entry['room'] ?? 'Room 204' }}">
    </div>
</div>
