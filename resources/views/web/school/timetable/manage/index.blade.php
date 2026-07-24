@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $sectionMap = collect($sectionsByClassId ?? [])->mapWithKeys(function ($sections, $classId) {
            return [(string) $classId => collect($sections)->map(fn ($s) => ['id' => $s['id'], 'name' => $s['name']])->values()->all()];
        });
        $exportQuery = http_build_query(array_filter($filters ?? []));
    @endphp

    <div class="timetable-module-page school-module-page students-page">
        <div class="timetable-module-page__top school-reveal">
            <a href="{{ route('school.timetable.manage.export') }}{{ $exportQuery ? '?' . $exportQuery : '' }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('school.timetable.export') }}</a>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('school.timetable.print') }}</button>
            @include('web.components.button', ['href' => route('school.timetable.create'), 'text' => __('school.timetable.create.title'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        @php
            $statCards = [
                ['label' => __('school.timetable.stats.slots'), 'value' => $stats['slots'], 'icon' => 'fa-calendar-check', 'tone' => 'blue'],
                ['label' => __('school.timetable.stats.published'), 'value' => $stats['published'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => __('school.timetable.stats.draft'), 'value' => $stats['draft'], 'icon' => 'fa-file-lines', 'tone' => 'orange'],
            ];
        @endphp
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal mb-4'])

        <form class="timetable-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.timetable.manage.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" for="filter_class">{{ __('school.timetable.class') }}</label>
                    <select class="form-select" id="filter_class" name="class" data-cascade-class data-sections-map='@json($sectionMap)'>
                        <option value="">{{ __('school.timetable.all_classes') }}</option>
                        @foreach (($schoolClasses ?? collect()) as $classOption)
                            <option value="{{ $classOption->id }}" @selected((string) ($filters['class'] ?? '') === (string) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_section">{{ __('school.timetable.section') }}</label>
                    <select class="form-select" id="filter_section" name="section" data-cascade-section data-selected="{{ $filters['section'] ?? '' }}">
                        <option value="">{{ __('school.timetable.all_sections') }}</option>
                        @foreach ($sectionMap[(string) ($filters['class'] ?? '')] ?? [] as $sectionOption)
                            <option value="{{ $sectionOption['id'] }}" @selected((string) ($filters['section'] ?? '') === (string) $sectionOption['id'])>{{ $sectionOption['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_teacher">{{ __('school.timetable.teacher') }}</label>
                    <select class="form-select" id="filter_teacher" name="teacher">
                        <option value="">{{ __('school.timetable.all_teachers') }}</option>
                        @foreach (($teachers ?? collect()) as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) ($filters['teacher'] ?? '') === (string) $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_q">{{ __('school.timetable.search') }}</label>
                    <div class="input-group">
                        <input type="search" class="form-control" id="filter_q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('school.timetable.search') }}">
                        <button type="submit" class="btn btn-navy">{{ __('school.exams.common.filter') }}</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.timetable.teacher') }}</th>
                                <th>{{ __('school.timetable.class') }}</th>
                                <th>{{ __('school.timetable.section') }}</th>
                                <th>{{ __('school.timetable.subject') }}</th>
                                <th>{{ __('school.timetable.day') }}</th>
                                <th>{{ __('school.timetable.period') }}</th>
                                <th>{{ __('school.timetable.time') }}</th>
                                <th>{{ __('school.timetable.room') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($entries as $entry)
                                <tr>
                                    <td class="fw-semibold">{{ $entry['teacher'] }}</td>
                                    <td>{{ $entry['class'] }}</td>
                                    <td>{{ $entry['section'] }}</td>
                                    <td>{{ $entry['subject'] }}</td>
                                    <td>{{ $entry['day'] }}</td>
                                    <td>{{ $entry['period'] }}</td>
                                    <td>{{ $entry['start'] }} – {{ $entry['end'] }}</td>
                                    <td>{{ $entry['room'] }}</td>
                                    <td><span class="timetable-status-badge timetable-status-badge--{{ $entry['status'] }}">{{ __('school.timetable.status.' . $entry['status']) }}</span></td>
                                    <td class="text-end">
                                        @include('web.school.timetable.partials.table-actions', [
                                            'entryId' => $entry['id'],
                                            'status' => $entry['status'],
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">{{ __('school.timetable.no_entries') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
