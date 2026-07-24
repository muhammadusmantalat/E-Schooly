@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <div class="student-form__ambient" aria-hidden="true">
            <div class="student-form__orb student-form__orb--1"></div>
            <div class="student-form__orb student-form__orb--2"></div>
            <div class="student-form__orb student-form__orb--3"></div>
            <div class="student-form__grid"></div>
        </div>

        <form action="{{ $formAction ?? route('school.students.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="student-form school-module-page"
              id="studentForm"
              novalidate>
            @csrf
            @if (($formMethod ?? 'POST') !== 'POST')
                @method($formMethod)
            @endif

            <div class="student-form__hero school-reveal">
                <span class="student-form__hero-glow" aria-hidden="true"></span>
                <span class="student-form__hero-icon"><i class="fa-solid fa-user-graduate"></i></span>
                <div class="student-form__hero-body">
                    <span class="student-form__hero-label">{{ $pageTitle ?? __('school.students.add_title') }}</span>
                    <p class="student-form__hero-desc">{{ __('school.students.form_subtitle') }}</p>
                </div>
                <div class="student-form__hero-steps">
                    <span class="student-form__step"><i class="fa-solid fa-camera"></i>{{ __('school.students.step_profile') }}</span>
                    <span class="student-form__step"><i class="fa-solid fa-id-card"></i>{{ __('school.students.step_details') }}</span>
                    <span class="student-form__step"><i class="fa-solid fa-coins"></i>{{ __('school.students.step_fees') }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-xl-3 student-form__sidebar">
                    <div class="student-form__card school-reveal">
                        <div class="student-form__card-head">
                            <span class="student-form__card-icon"><i class="fa-solid fa-camera"></i></span>
                            <h3 class="student-form__card-title">{{ __('school.students.photo') }}</h3>
                        </div>
                        <label class="student-form__photo {{ !empty($student?->photo_url) ? 'has-preview' : '' }}" for="photoInput">
                            <input type="file" name="photo" id="photoInput" class="student-form__photo-input" accept=".jpeg,.jpg,.png,.gif,image/*">
                            <span class="student-form__photo-placeholder" id="photoPlaceholder" @if(!empty($student?->photo_url)) hidden @endif>
                                <i class="fa-solid fa-camera"></i>
                                <span>{{ __('school.students.upload_photo') }}</span>
                                <small>{{ __('school.students.photo_formats') }}</small>
                            </span>
                            <img src="{{ $student?->photo_url ?? '' }}" alt="" class="student-form__photo-preview" id="photoPreview" @if(empty($student?->photo_url)) hidden @endif>
                        </label>
                        @error('photo')
                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="student-form__card school-reveal" data-delay="80">
                        <div class="student-form__card-head">
                            <span class="student-form__card-icon student-form__card-icon--gold"><i class="fa-solid fa-percent"></i></span>
                            <h3 class="student-form__card-title">{{ __('school.students.fee_discount') }}</h3>
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="discount_type">{{ __('school.students.discount_type') }}</label>
                            <select name="discount_type" id="discount_type" class="form-select @error('discount_type') is-invalid @enderror">
                                @foreach ($discountTypes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('discount_type', $student?->discount_type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('discount_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="student-form__card school-reveal" data-delay="120">
                        <div class="student-form__card-head student-form__card-head--split">
                            <div class="d-flex align-items-center gap-3">
                                <span class="student-form__card-icon student-form__card-icon--violet"><i class="fa-solid fa-folder-open"></i></span>
                                <h3 class="student-form__card-title mb-0">{{ __('school.students.documents') }}</h3>
                            </div>
                            <button type="button" class="student-form__add-doc" id="addDocumentRow">
                                <i class="fa-solid fa-plus"></i>{{ __('school.students.add_document') }}
                            </button>
                        </div>
                        <div id="documentRows">
                            <div class="student-form__doc-row" data-doc-row>
                                <div class="mb-2">
                                    <label class="form-label">{{ __('school.students.document_name') }}</label>
                                    <input type="text" name="documents[0][name]" class="form-control" value="{{ old('documents.0.name') }}" placeholder="{{ __('school.students.document_name') }}">
                                </div>
                                <div class="student-form__doc-upload">
                                    <input type="file" name="documents[0][file]" id="docFile0" class="student-form__doc-input" accept=".pdf,.jpeg,.jpg,.png,.doc,.docx">
                                    <label for="docFile0" class="student-form__doc-label">
                                        <i class="fa-regular fa-file"></i>
                                        <span>{{ __('school.students.upload_document') }}</span>
                                    </label>
                                    <button type="button" class="student-form__doc-remove" data-remove-doc hidden aria-label="{{ __('common.buttons.remove') }}">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="student-form__card school-reveal" data-delay="60">
                        <div class="student-form__card-head">
                            <span class="student-form__card-icon"><i class="fa-solid fa-id-card"></i></span>
                            <h3 class="student-form__card-title">{{ __('school.students.student_detail') }}</h3>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">{{ __('school.students.name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $student?->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="roll_no">{{ __('school.students.roll_no') }} <span class="text-danger">*</span></label>
                                <input type="text" name="roll_no" id="roll_no" class="form-control @error('roll_no') is-invalid @enderror" value="{{ old('roll_no', $student?->roll_no) }}" required>
                                @error('roll_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="class">{{ __('school.table.class') }} <span class="text-danger">*</span></label>
                                <select name="class" id="class" class="form-select @error('class') is-invalid @enderror" required
                                        data-sections-map='@json($sectionsByClass ?? [])'>
                                    <option value="">{{ __('school.students.select_class') }}</option>
                                    @forelse (($classes ?? collect()) as $classOption)
                                        <option value="{{ $classOption }}" @selected(old('class', $student?->class) === $classOption)>{{ $classOption }}</option>
                                    @empty
                                        <option value="" disabled>{{ __('school.classes.add_class_title') }} first</option>
                                    @endforelse
                                </select>
                                @error('class')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="section">{{ __('school.table.section') }}</label>
                                <select name="section" id="section" class="form-select @error('section') is-invalid @enderror"
                                        data-selected="{{ old('section', $student?->section) }}">
                                    <option value="">{{ __('school.students.select_section') }}</option>
                                    @php $currentClass = old('class', $student?->class); @endphp
                                    @foreach (($sectionsByClass[$currentClass] ?? []) as $sectionOption)
                                        <option value="{{ $sectionOption }}" @selected(old('section', $student?->section) === $sectionOption)>{{ $sectionOption }}</option>
                                    @endforeach
                                </select>
                                @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="date_of_birth">{{ __('school.students.dob') }} <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', optional($student?->date_of_birth)->format('Y-m-d')) }}" required>
                                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="religion">{{ __('school.students.religion') }} <span class="text-danger">*</span></label>
                                <select name="religion" id="religion" class="form-select @error('religion') is-invalid @enderror" required>
                                    <option value="">{{ __('school.students.select_religion') }}</option>
                                    @foreach ($religions as $religion)
                                        <option value="{{ $religion }}" @selected(old('religion', $student?->religion) === $religion)>{{ $religion }}</option>
                                    @endforeach
                                </select>
                                @error('religion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="gender">{{ __('school.students.gender') }} <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="">{{ __('school.students.select_gender') }}</option>
                                    <option value="male" @selected(old('gender', $student?->gender) === 'male')>{{ __('school.students.gender_male') }}</option>
                                    <option value="female" @selected(old('gender', $student?->gender) === 'female')>{{ __('school.students.gender_female') }}</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="fee_starts_from">{{ __('school.students.fee_starts_from') }} <span class="text-danger">*</span></label>
                                <input type="date" name="fee_starts_from" id="fee_starts_from" class="form-control @error('fee_starts_from') is-invalid @enderror" value="{{ old('fee_starts_from', optional($student?->fee_starts_from)->format('Y-m-d')) }}" required>
                                @error('fee_starts_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="cnic">{{ __('school.students.cnic') }}</label>
                                <input type="text" name="cnic" id="cnic" class="form-control @error('cnic') is-invalid @enderror" value="{{ old('cnic', $student?->cnic) }}">
                                @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="guardian_name">{{ __('school.students.guardian') }}</label>
                                <input type="text" name="guardian_name" id="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" value="{{ old('guardian_name', $student?->guardian_name) }}">
                                @error('guardian_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="previous_school">{{ __('school.students.previous_school') }}</label>
                                <input type="text" name="previous_school" id="previous_school" class="form-control @error('previous_school') is-invalid @enderror" value="{{ old('previous_school', $student?->previous_school) }}">
                                @error('previous_school')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="previous_class">{{ __('school.students.previous_class') }}</label>
                                <input type="text" name="previous_class" id="previous_class" class="form-control @error('previous_class') is-invalid @enderror" value="{{ old('previous_class', $student?->previous_class) }}">
                                @error('previous_class')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="previous_result">{{ __('school.students.previous_result') }}</label>
                                <input type="text" name="previous_result" id="previous_result" class="form-control @error('previous_result') is-invalid @enderror" value="{{ old('previous_result', $student?->previous_result) }}">
                                @error('previous_result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="reference">{{ __('school.students.reference') }}</label>
                                <input type="text" name="reference" id="reference" class="form-control @error('reference') is-invalid @enderror" value="{{ old('reference', $student?->reference) }}">
                                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="note">{{ __('school.students.note') }}</label>
                                <textarea name="note" id="note" rows="3" class="form-control @error('note') is-invalid @enderror">{{ old('note', $student?->note) }}</textarea>
                                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            @if ($branches->isNotEmpty())
                                <div class="col-md-6">
                                    <label class="form-label" for="branch_id">{{ __('school.branches.title') }}</label>
                                    <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                        <option value="">{{ __('school.students.select_branch') }}</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}" @selected(old('branch_id', $student?->branch_id) == $branch->id)>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="student-form__card student-form__card--fees school-reveal" data-delay="100">
                        <div class="student-form__card-head">
                            <span class="student-form__card-icon student-form__card-icon--emerald"><i class="fa-solid fa-coins"></i></span>
                            <h3 class="student-form__card-title">{{ __('school.students.admission_fee') }}</h3>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="admission_fee">{{ __('school.students.admission_fee') }}</label>
                                <div class="student-form__fee-field">
                                    <span class="student-form__fee-prefix">{{ $schoolCurrency ?? 'AFN' }}</span>
                                    <input type="number" step="0.01" min="0" name="admission_fee" id="admission_fee" class="form-control @error('admission_fee') is-invalid @enderror" value="{{ old('admission_fee', $student?->admission_fee) }}" placeholder="0.00">
                                </div>
                                @error('admission_fee')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="paid_amount">{{ __('school.students.paid_amount') }}</label>
                                <div class="student-form__fee-field">
                                    <span class="student-form__fee-prefix">{{ $schoolCurrency ?? 'AFN' }}</span>
                                    <input type="number" step="0.01" min="0" name="paid_amount" id="paid_amount" class="form-control" value="{{ old('paid_amount') }}" placeholder="0.00">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="fund">{{ __('school.students.fund') }}</label>
                                <div class="student-form__fee-field">
                                    <span class="student-form__fee-prefix">{{ $schoolCurrency ?? 'AFN' }}</span>
                                    <input type="number" step="0.01" min="0" name="fund" id="fund" class="form-control @error('fund') is-invalid @enderror" value="{{ old('fund', $student?->fund) }}" placeholder="0.00">
                                </div>
                                @error('fund')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="security">{{ __('school.students.security') }}</label>
                                <div class="student-form__fee-field">
                                    <span class="student-form__fee-prefix">{{ $schoolCurrency ?? 'AFN' }}</span>
                                    <input type="number" step="0.01" min="0" name="security" id="security" class="form-control @error('security') is-invalid @enderror" value="{{ old('security', $student?->security) }}" placeholder="0.00">
                                </div>
                                @error('security')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="pending_dues">{{ __('school.students.pending_dues') }}</label>
                                <div class="student-form__fee-field">
                                    <span class="student-form__fee-prefix">{{ $schoolCurrency ?? 'AFN' }}</span>
                                    <input type="number" step="0.01" min="0" name="pending_dues" id="pending_dues" class="form-control @error('pending_dues') is-invalid @enderror" value="{{ old('pending_dues', $student?->pending_dues) }}" placeholder="0.00">
                                </div>
                                @error('pending_dues')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <p class="student-form__hint mb-0 mt-3">
                            <i class="fa-regular fa-circle-info"></i>
                            <span>{{ __('school.students.fine_note') }}</span>
                        </p>
                    </div>

                    <div class="student-form__actions school-reveal" data-delay="140">
                        <a href="{{ route('school.students.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
                        <button type="submit" class="btn btn-navy" id="studentSubmitBtn">
                            <i class="fa-solid fa-user-plus me-2"></i>{{ $submitLabel ?? __('school.modules.add_student') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-student-form.js') }}?v={{ filemtime(public_path('web/js/admin-student-form.js')) }}"></script>
@endpush
