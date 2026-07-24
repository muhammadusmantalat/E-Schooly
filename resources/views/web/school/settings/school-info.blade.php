@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $logoUrl = $school?->logo ? asset('storage/'.$school->logo) : null;
        $planName = $subscription?->plan?->name ?? __('school.settings_pages.plus_tier');
        $planPrice = $subscription?->amount_paid ?? $subscription?->plan?->price ?? 0;
    @endphp

    <div class="settings-module-page school-module-page">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'school_info',
            'tabs' => ['overview', 'settings', 'school_info'],
        ])

        <div class="settings-sections">
            <section class="settings-section school-reveal">
                <div class="settings-section__desc">
                    <h2>{{ __('school.settings_pages.subscription_tier') }}</h2>
                    <p>{{ __('school.settings_pages.subscription_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <div class="settings-tier">
                        <div>
                            <p class="settings-tier__name">{{ $planName }}</p>
                            <p class="settings-tier__desc">{{ __('school.settings_pages.plus_tier_desc') }}</p>
                        </div>
                        <div class="settings-tier__meta">
                            <div><strong>{{ __('school.settings_pages.price') }}</strong>{{ $school?->displayCurrency() ?? 'AFN' }} {{ number_format((float) $planPrice) }}</div>
                            <div><strong>{{ __('school.settings_pages.type') }}</strong>{{ ucfirst($subscription?->status ?? '—') }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="settings-section school-reveal" data-delay="60">
                <div class="settings-section__desc">
                    <h2>{{ __('school.settings_pages.public_website') }}</h2>
                    <p>{{ __('school.settings_pages.public_website_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <form method="POST" action="{{ route('school.settings.school-info.subdomain') }}">
                        @csrf
                        @method('PUT')
                        <p class="settings-site-url">{{ __('school.settings_pages.your_site') }}:
                            <strong>{{ ($school->subdomain ?? 'demo-eschool') }}.e2host.com</strong>
                        </p>
                        <label class="form-label" for="subdomainSlug">{{ __('school.settings_pages.subdomain_slug') }}</label>
                        <div class="input-group mb-2">
                            <input type="text" name="subdomain" class="form-control @error('subdomain') is-invalid @enderror" id="subdomainSlug" value="{{ old('subdomain', $school->subdomain ?? '') }}" minlength="3">
                            <span class="input-group-text">.e2host.com</span>
                        </div>
                        @error('subdomain')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                        <p class="form-text text-muted mb-3">{{ __('school.settings_pages.subdomain_hint') }}</p>
                        <div class="settings-form-actions">
                            <button type="submit" class="btn btn-primary">{{ __('school.settings_pages.save_slug') }}</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="settings-section school-reveal" data-delay="80">
                <div class="settings-section__desc">
                    <h2>{{ __('school.settings_pages.general_information') }}</h2>
                    <p>{{ __('school.settings_pages.general_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <form method="POST" action="{{ route('school.settings.school-info.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="settings-logo-upload mb-3">
                            <label for="schoolLogo" class="settings-logo-upload__circle mb-0" style="{{ $logoUrl ? 'background-image:url('.$logoUrl.');background-size:cover;background-position:center;cursor:pointer;' : 'cursor:pointer;' }}">
                                @unless($logoUrl)<i class="fa-solid fa-image"></i>@endunless
                            </label>
                            <div>
                                <input type="file" name="logo" id="schoolLogo" class="form-control form-control-sm" accept="image/*">
                                <span class="settings-logo-upload__hint">{{ __('school.settings_pages.logo_hint') }}</span>
                            </div>
                        </div>
                        <div class="settings-form-grid">
                            <div>
                                <label class="form-label" for="schoolName">{{ __('school.settings.school_name') }}</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="schoolName" value="{{ old('name', $school->name ?? '') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="schoolEmail">{{ __('school.settings.email') }}</label>
                                <input type="email" name="email" class="form-control" id="schoolEmail" value="{{ old('email', $school->email ?? '') }}">
                            </div>
                            <div>
                                <label class="form-label" for="schoolPhone">{{ __('school.settings.phone') }}</label>
                                <input type="text" name="phone" class="form-control" id="schoolPhone" value="{{ old('phone', $school->phone ?? '') }}">
                            </div>
                            <div>
                                <label class="form-label" for="schoolWhatsapp">{{ __('school.students.whatsapp') }}</label>
                                <input type="text" name="whatsapp" class="form-control" id="schoolWhatsapp" value="{{ old('whatsapp', $school->whatsapp ?? '') }}">
                            </div>
                            <div class="span-full">
                                <label class="form-label" for="schoolAddress">{{ __('school.settings.address') }}</label>
                                <input type="text" name="address" class="form-control" id="schoolAddress" value="{{ old('address', $school->address ?? '') }}">
                            </div>
                            <div>
                                <label class="form-label" for="schoolStatus">{{ __('school.table.status') }}</label>
                                <select name="status" class="form-select" id="schoolStatus">
                                    <option value="active" @selected(old('status', $school->status ?? 'active') === 'active')>{{ __('common.status.active') }}</option>
                                    <option value="inactive" @selected(old('status', $school->status ?? '') === 'inactive')>{{ __('common.status.inactive') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="settings-form-actions">
                            <button type="submit" class="btn btn-dark">{{ __('school.settings_pages.save_general') }}</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="settings-section school-reveal" data-delay="100">
                <div class="settings-section__desc">
                    <h2>{{ __('school.settings_pages.invoicing_fees') }}</h2>
                    <p>{{ __('school.settings_pages.invoicing_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <form method="POST" action="{{ route('school.settings.school-info.invoicing') }}">
                        @csrf
                        @method('PUT')
                        <div class="settings-form-grid">
                            <div>
                                <label class="form-label" for="invoiceStyle">{{ __('school.settings_pages.invoice_style') }}</label>
                                <select name="invoice_style" class="form-select" id="invoiceStyle">
                                    <option value="Classic" @selected(old('invoice_style', $invoice['style']) === 'Classic')>Classic</option>
                                    <option value="Modern" @selected(old('invoice_style', $invoice['style']) === 'Modern')>Modern</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="feeCollectionDate">{{ __('school.settings_pages.fee_collection_date') }}</label>
                                <input type="number" name="fee_collection_date" class="form-control" id="feeCollectionDate" value="{{ old('fee_collection_date', $invoice['fee_collection_date']) }}" min="1" max="28">
                            </div>
                            <div>
                                <label class="form-label" for="challanExpiry">{{ __('school.settings_pages.challan_expiry') }}</label>
                                <input type="number" name="challan_expiry" class="form-control" id="challanExpiry" value="{{ old('challan_expiry', $invoice['challan_expiry']) }}" min="1">
                            </div>
                        </div>
                        <div class="settings-toggle-row">
                            <span>{{ __('school.settings_pages.show_logo_invoices') }}</span>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" name="show_logo_invoices" value="1" id="showLogoInvoices" @checked(old('show_logo_invoices', $invoice['show_logo']))>
                            </div>
                        </div>
                        <div class="settings-form-actions">
                            <button type="submit" class="btn btn-dark">{{ __('school.settings_pages.save_invoicing') }}</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="settings-section school-reveal" data-delay="120">
                <div class="settings-section__desc">
                    <h2>{{ __('school.settings_pages.grade_rules') }}</h2>
                    <p>{{ __('school.settings_pages.grade_rules_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <form method="POST" action="{{ route('school.settings.school-info.grades') }}">
                        @csrf
                        @method('PUT')
                        <div class="settings-grade-head">
                            <span></span>
                            <button type="button" class="btn btn-link btn-sm text-decoration-none" id="resetGrades">{{ __('school.settings_pages.reset') }}</button>
                        </div>
                        <div class="table-responsive settings-grade-table">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.settings_pages.grade') }}</th>
                                        <th>{{ __('school.settings_pages.min_percentage') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="gradeRulesBody">
                                    @foreach ($grades as $i => $row)
                                        <tr>
                                            <td>
                                                <strong>{{ $row['grade'] }}</strong>
                                                <input type="hidden" name="grades[{{ $i }}][grade]" value="{{ $row['grade'] }}">
                                            </td>
                                            <td>
                                                <input type="number" name="grades[{{ $i }}][min]" class="form-control form-control-sm grade-min-input"
                                                       value="{{ old('grades.'.$i.'.min', $row['min']) }}" min="0" max="100" style="max-width:120px">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="settings-form-actions">
                            <button type="submit" class="btn btn-dark">{{ __('school.settings_pages.save_settings') }}</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
