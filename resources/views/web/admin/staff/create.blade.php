@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form action="#" method="POST" enctype="multipart/form-data" class="student-form admin-module-page" id="staffForm" novalidate>
            @csrf

            <div class="student-form__hero admin-reveal">
                <span class="student-form__hero-glow" aria-hidden="true"></span>
                <span class="student-form__hero-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
                <div class="student-form__hero-body">
                    <span class="student-form__hero-label">{{ __('admin.staff.add_title') }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-xl-3 student-form__sidebar">
                    <div class="student-form__card admin-reveal">
                        <label class="student-form__photo" for="staffPhotoInput">
                            <input type="file" name="photo" id="staffPhotoInput" class="student-form__photo-input" accept=".jpeg,.jpg,.png,.gif,image/*">
                            <span class="student-form__photo-placeholder" id="staffPhotoPlaceholder">
                                <i class="fa-solid fa-camera"></i>
                                <span>{{ __('admin.staff.upload_photo') }}</span>
                                <small>{{ __('admin.staff.photo_formats') }}</small>
                            </span>
                            <img src="" alt="" class="student-form__photo-preview" id="staffPhotoPreview" hidden>
                        </label>
                    </div>
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="student-form__card admin-reveal">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="staffName">{{ __('admin.table.name') }}</label>
                                <input type="text" class="form-control" id="staffName" name="name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffFather">{{ __('admin.staff.father_name') }}</label>
                                <input type="text" class="form-control" id="staffFather" name="father_name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffEmail">{{ __('admin.table.email') }} ({{ __('admin.students.optional') ?? 'Optional' }})</label>
                                <input type="email" class="form-control" id="staffEmail" name="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffPhone">{{ __('admin.staff.phone_number') }}</label>
                                <input type="text" class="form-control" id="staffPhone" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffCnic">{{ __('admin.staff.cnic') }}</label>
                                <input type="text" class="form-control" id="staffCnic" name="cnic">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffWhatsapp">{{ __('admin.staff.whatsapp_number') }}</label>
                                <input type="text" class="form-control" id="staffWhatsapp" name="whatsapp">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffSubject">{{ __('admin.staff.subject') }} (Optional)</label>
                                <input type="text" class="form-control" id="staffSubject" name="subject">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffPay">{{ __('admin.staff.pay') }}</label>
                                <input type="number" class="form-control" id="staffPay" name="pay" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffRole">{{ __('admin.table.role') }}</label>
                                <select class="form-select" id="staffRole" name="role">
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffStatus">{{ __('admin.table.status') }}</label>
                                <select class="form-select" id="staffStatus" name="status">
                                    <option value="active">{{ __('admin.branches.active') }}</option>
                                    <option value="inactive">{{ __('admin.branches.inactive') }}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="staffHireDate">{{ __('admin.staff.hire_date') }}</label>
                                <input type="date" class="form-control" id="staffHireDate" name="hire_date" value="{{ now()->format('Y-m-d') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="staffAddress">{{ __('admin.staff.address') }}</label>
                                <textarea class="form-control" id="staffAddress" name="address" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="staffNote">{{ __('admin.staff.note_optional') }}</label>
                                <textarea class="form-control" id="staffNote" name="note" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="student-form__card admin-reveal" data-delay="80">
                        <h3 class="student-form__card-title mb-3">{{ __('admin.staff.assign_classes') }}</h3>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label" for="assignClass">{{ __('admin.staff.select_class') }}</label>
                                <select class="form-select" id="assignClass">
                                    <option value="">{{ __('admin.staff.select_class') }}</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class }}">Class {{ $class }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex flex-wrap gap-2" id="assignedSubjects">
                                    <span class="badge bg-primary-subtle text-primary border px-3 py-2">English <button type="button" class="btn-close btn-close-sm ms-2" aria-label="Remove"></button></span>
                                    <span class="badge bg-primary-subtle text-primary border px-3 py-2">Science <button type="button" class="btn-close btn-close-sm ms-2" aria-label="Remove"></button></span>
                                    <span class="badge bg-primary-subtle text-primary border px-3 py-2">Pak Study <button type="button" class="btn-close btn-close-sm ms-2" aria-label="Remove"></button></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="student-form__card admin-reveal" data-delay="120">
                        <h3 class="student-form__card-title mb-3">{{ __('admin.staff.class_teacher') }}</h3>
                        <div class="col-md-6">
                            <label class="form-label" for="classTeacher">{{ __('admin.staff.select_class') }}</label>
                            <select class="form-select" id="classTeacher" name="class_teacher">
                                <option value="">{{ __('admin.staff.select_class') }}</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class }}">Class {{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="student-form__card admin-reveal" data-delay="160">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="student-form__doc-upload">
                                    <input type="file" class="student-form__doc-input" accept="image/*,.pdf">
                                    <label class="student-form__doc-label">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        {{ __('admin.staff.upload_experience') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="student-form__doc-upload">
                                    <input type="file" class="student-form__doc-input" accept="image/*">
                                    <label class="student-form__doc-label">
                                        <i class="fa-solid fa-id-card"></i>
                                        {{ __('admin.staff.cnic_front') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="student-form__doc-upload">
                                    <input type="file" class="student-form__doc-input" accept="image/*">
                                    <label class="student-form__doc-label">
                                        <i class="fa-solid fa-id-card"></i>
                                        {{ __('admin.staff.cnic_back') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 admin-reveal" data-delay="200">
                        <button type="button" class="btn btn-navy px-4" id="staffFormSubmit">{{ __('admin.modules.add_staff') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="toast-container" id="staffToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
        window.staffFormMessages = { saved: @json(__('admin.staff.saved_preview')) };
    </script>
    <script src="{{ asset('web/js/admin-staff-form.js') }}?v={{ @filemtime(public_path('web/js/admin-staff-form.js')) ?: time() }}"></script>
@endpush
