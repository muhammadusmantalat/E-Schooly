@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form action="{{ route('school.families.store') }}" method="POST" enctype="multipart/form-data" class="student-form school-module-page" id="familyForm" novalidate>
            @csrf

            <div class="student-form__hero school-reveal">
                <span class="student-form__hero-glow" aria-hidden="true"></span>
                <span class="student-form__hero-icon"><i class="fa-solid fa-people-roof"></i></span>
                <div class="student-form__hero-body">
                    <span class="student-form__hero-label">{{ __('school.families.add_title') }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-xl-3 student-form__sidebar">
                    <div class="student-form__card school-reveal">
                        <label class="student-form__photo" for="familyPhotoInput">
                            <input type="file" name="photo" id="familyPhotoInput" class="student-form__photo-input" accept=".jpeg,.jpg,.png,.gif,image/*">
                            <span class="student-form__photo-placeholder" id="familyPhotoPlaceholder">
                                <i class="fa-solid fa-camera"></i>
                                <span>{{ __('school.families.upload_photo') }}</span>
                                <small>{{ __('school.families.photo_formats') }}</small>
                            </span>
                            <img src="" alt="" class="student-form__photo-preview" id="familyPhotoPreview" hidden>
                        </label>
                    </div>
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="student-form__card school-reveal">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="fatherName">{{ __('school.families.father_guardian') }}</label>
                                <input type="text" class="form-control" id="fatherName" name="father_name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="familyEmail">{{ __('school.families.email') }}</label>
                                <input type="email" class="form-control" id="familyEmail" name="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="familyCnic">{{ __('school.families.cnic_number') }}</label>
                                <input type="text" class="form-control" id="familyCnic" name="cnic">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="familyPhone">{{ __('school.families.phone') }}</label>
                                <input type="text" class="form-control" id="familyPhone" name="phone">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="occupation">{{ __('school.families.occupation_optional') }}</label>
                                <input type="text" class="form-control" id="occupation" name="occupation">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="familyWhatsapp">{{ __('school.families.whatsapp_optional') }}</label>
                                <input type="text" class="form-control" id="familyWhatsapp" name="whatsapp">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="whatsappVerified" name="whatsapp_verified">
                                    <label class="form-check-label" for="whatsappVerified">{{ __('school.families.whatsapp_verified') }}</label>
                                </div>
                                <small class="text-muted">{{ __('school.families.whatsapp_verified_hint') }}</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="familyAddress">{{ __('school.families.address_optional') }}</label>
                                <textarea class="form-control" id="familyAddress" name="address" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="familyNote">{{ __('school.families.note_optional') }}</label>
                                <textarea class="form-control" id="familyNote" name="note" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <div class="student-form__doc-upload">
                                    <input type="file" class="student-form__doc-input" accept="image/*">
                                    <label class="student-form__doc-label">
                                        <i class="fa-solid fa-id-card"></i>
                                        {{ __('school.families.cnic_front') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="student-form__doc-upload">
                                    <input type="file" class="student-form__doc-input" accept="image/*">
                                    <label class="student-form__doc-label">
                                        <i class="fa-solid fa-id-card"></i>
                                        {{ __('school.families.cnic_back') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 school-reveal" data-delay="80">
                        <button type="submit" class="btn btn-navy px-4" id="familyFormSubmit">{{ __('school.families.add_family') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="toast-container" id="familyToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
        window.familyFormMessages = { saved: @json(__('school.families.saved_preview')) };
    </script>
    <script src="{{ asset('web/js/admin-family-form.js') }}?v={{ @filemtime(public_path('web/js/admin-family-form.js')) ?: time() }}"></script>
@endpush
