@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $isEdit = (bool) ($staff ?? null);
        $photoUrl = $isEdit ? ($staff->photo_url ?? null) : null;
    @endphp

    <div class="student-form-page">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data"
              class="student-form school-module-page" id="staffForm" novalidate>
            @csrf
            @if (($formMethod ?? 'POST') !== 'POST')
                @method($formMethod)
            @endif

            <div class="student-form__hero school-reveal">
                <span class="student-form__hero-glow" aria-hidden="true"></span>
                <span class="student-form__hero-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
                <div class="student-form__hero-body">
                    <span class="student-form__hero-label">{{ $pageTitle }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-xl-3 student-form__sidebar">
                    <div class="student-form__card school-reveal">
                        <label class="student-form__photo{{ $photoUrl ? ' has-preview' : '' }}" for="staffPhotoInput">
                            <input type="file" name="photo" id="staffPhotoInput" class="student-form__photo-input" accept=".jpeg,.jpg,.png,.gif,image/*">
                            <span class="student-form__photo-placeholder" id="staffPhotoPlaceholder" @if($photoUrl) hidden @endif>
                                <i class="fa-solid fa-camera"></i>
                                <span>{{ __('school.staff.upload_photo') }}</span>
                                <small>{{ __('school.staff.photo_formats') }}</small>
                            </span>
                            <img src="{{ $photoUrl ?? '' }}" alt="" class="student-form__photo-preview" id="staffPhotoPreview" @if(!$photoUrl) hidden @endif>
                        </label>
                    </div>
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="student-form__card school-reveal">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="staffName">{{ __('school.table.name') }}</label>
                                <input type="text" class="form-control" id="staffName" name="name" value="{{ old('name', $staff->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffFather">{{ __('school.staff.father_name') }}</label>
                                <input type="text" class="form-control" id="staffFather" name="father_name" value="{{ old('father_name', $staff->father_name ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffEmail">{{ __('school.table.email') }} ({{ __('school.students.optional') ?? 'Optional' }})</label>
                                <input type="email" class="form-control" id="staffEmail" name="email" value="{{ old('email', $staff->email ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffPhone">{{ __('school.staff.phone_number') }}</label>
                                <input type="text" class="form-control" id="staffPhone" name="phone" value="{{ old('phone', $staff->phone ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffCnic">{{ __('school.staff.cnic') }}</label>
                                <input type="text" class="form-control" id="staffCnic" name="cnic" value="{{ old('cnic', $staff->cnic ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffWhatsapp">{{ __('school.staff.whatsapp_number') }}</label>
                                <input type="text" class="form-control" id="staffWhatsapp" name="whatsapp" value="{{ old('whatsapp', $staff->whatsapp ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffSubject">{{ __('school.staff.subject') }} (Optional)</label>
                                <input type="text" class="form-control" id="staffSubject" name="subject" value="{{ old('subject', $staff->subject ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffPay">{{ __('school.staff.pay') }}</label>
                                <input type="number" class="form-control" id="staffPay" name="pay" min="0" step="0.01" value="{{ old('pay', $staff->pay ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffRole">{{ __('school.table.role') }}</label>
                                <select class="form-select" id="staffRole" name="role">
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}" @selected(old('role', $staff->staff_type ?? 'teacher') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffStatus">{{ __('school.table.status') }}</label>
                                <select class="form-select" id="staffStatus" name="status">
                                    <option value="active" @selected(old('status', $staff->status ?? 'active') === 'active')>{{ __('school.branches.active') }}</option>
                                    <option value="inactive" @selected(old('status', $staff->status ?? '') === 'inactive')>{{ __('school.branches.inactive') }}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffHireDate">{{ __('school.staff.hire_date') }}</label>
                                <input type="date" class="form-control" id="staffHireDate" name="hire_date"
                                       value="{{ old('hire_date', optional($staff->hire_date ?? null)->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="staffAddress">{{ __('school.staff.address') }}</label>
                                <textarea class="form-control" id="staffAddress" name="address" rows="2">{{ old('address', $staff->address ?? '') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="staffNote">{{ __('school.staff.note_optional') }}</label>
                                <textarea class="form-control" id="staffNote" name="note" rows="2">{{ old('note', $staff->note ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="student-form__card school-reveal" data-delay="80">
                        <h3 class="student-form__card-title mb-3">{{ __('school.staff.assign_classes') }}</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="subjectsTaught">{{ __('school.staff.subjects') }}</label>
                                <select class="form-select" id="subjectsTaught" name="subjects_taught">
                                    <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                    @foreach (($subjects ?? collect()) as $subject)
                                        <option value="{{ $subject }}" @selected(old('subjects_taught', $staff->subjects_taught ?? $staff->subject ?? '') == $subject)>{{ $subject }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="student-form__card school-reveal" data-delay="120">
                        <h3 class="student-form__card-title mb-3">{{ __('school.staff.class_teacher') }}</h3>
                        <div class="col-md-6">
                            <label class="form-label" for="classTeacher">{{ __('school.staff.select_class') }}</label>
                            <select class="form-select" id="classTeacher" name="class_teacher">
                                <option value="">{{ __('school.staff.select_class') }}</option>
                                @foreach (($classes ?? collect()) as $class)
                                    <option value="{{ $class }}" @selected(old('class_teacher', $staff->class_teacher ?? '') == $class)>{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 school-reveal" data-delay="200">
                        <a href="{{ route('school.staff.index') }}" class="btn btn-outline-secondary px-4">{{ __('common.buttons.cancel') }}</a>
                        <button type="submit" class="btn btn-navy px-4" id="staffFormSubmit">{{ $submitLabel }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-staff-form.js') }}?v={{ @filemtime(public_path('web/js/admin-staff-form.js')) ?: time() }}"></script>
@endpush
