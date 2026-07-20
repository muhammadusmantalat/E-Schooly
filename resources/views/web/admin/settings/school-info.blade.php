@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page admin-module-page">
        @include('web.admin.settings.partials.tabs', [
            'activeTab' => 'school_info',
            'tabs' => ['overview', 'settings', 'school_info'],
        ])

        <div class="settings-sections">
            {{-- Subscription Tier --}}
            <section class="settings-section admin-reveal">
                <div class="settings-section__desc">
                    <h2>{{ __('admin.settings_pages.subscription_tier') }}</h2>
                    <p>{{ __('admin.settings_pages.subscription_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <div class="settings-tier">
                        <div>
                            <p class="settings-tier__name">{{ __('admin.settings_pages.plus_tier') }}</p>
                            <p class="settings-tier__desc">{{ __('admin.settings_pages.plus_tier_desc') }}</p>
                        </div>
                        <div class="settings-tier__meta">
                            <div><strong>{{ __('admin.settings_pages.price') }}</strong>$125</div>
                            <div><strong>{{ __('admin.settings_pages.type') }}</strong>{{ __('admin.settings_pages.monthly') }}</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Public Website --}}
            <section class="settings-section admin-reveal" data-delay="60">
                <div class="settings-section__desc">
                    <h2>{{ __('admin.settings_pages.public_website') }}</h2>
                    <p>{{ __('admin.settings_pages.public_website_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <p class="settings-site-url">{{ __('admin.settings_pages.your_site') }}: <strong>demo-eschool.e2host.com</strong></p>
                    <label class="form-label" for="subdomainSlug">{{ __('admin.settings_pages.subdomain_slug') }}</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" id="subdomainSlug" value="demo-eschool">
                        <span class="input-group-text">.e2host.com</span>
                    </div>
                    <p class="form-text text-muted mb-3">{{ __('admin.settings_pages.subdomain_hint') }}</p>
                    <div class="settings-form-actions">
                        <button type="button" class="btn btn-primary" data-settings-save="slug">{{ __('admin.settings_pages.save_slug') }}</button>
                    </div>
                </div>
            </section>

            {{-- General Information --}}
            <section class="settings-section admin-reveal" data-delay="80">
                <div class="settings-section__desc">
                    <h2>{{ __('admin.settings_pages.general_information') }}</h2>
                    <p>{{ __('admin.settings_pages.general_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <div class="settings-logo-upload">
                        <div class="settings-logo-upload__circle"><i class="fa-solid fa-image"></i></div>
                        <span class="settings-logo-upload__hint">{{ __('admin.settings_pages.logo_hint') }}</span>
                    </div>
                    <div class="settings-form-grid">
                        <div>
                            <label class="form-label" for="schoolName">{{ __('admin.settings.school_name') }}</label>
                            <input type="text" class="form-control" id="schoolName" value="{{ $school->name ?? 'Demo School' }}">
                        </div>
                        <div>
                            <label class="form-label" for="schoolEmail">{{ __('admin.settings.email') }}</label>
                            <input type="email" class="form-control" id="schoolEmail" value="{{ $school->email ?? 'school@gmail.com' }}">
                        </div>
                        <div>
                            <label class="form-label" for="schoolPhone">{{ __('admin.settings.phone') }}</label>
                            <input type="text" class="form-control" id="schoolPhone" value="{{ $school->phone ?? '03001234567' }}">
                        </div>
                        <div>
                            <label class="form-label" for="schoolWhatsapp">{{ __('admin.students.whatsapp') }}</label>
                            <input type="text" class="form-control" id="schoolWhatsapp" value="">
                        </div>
                        <div class="span-full">
                            <label class="form-label" for="schoolAddress">{{ __('admin.settings.address') }}</label>
                            <input type="text" class="form-control" id="schoolAddress" value="{{ $school->address ?? 'Samundri, Faisalabad' }}">
                        </div>
                        <div>
                            <label class="form-label" for="schoolStatus">{{ __('admin.table.status') }}</label>
                            <select class="form-select" id="schoolStatus">
                                <option selected>{{ __('admin.students.active') }}</option>
                                <option>{{ __('admin.students.inactive') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="settings-form-actions">
                        <button type="button" class="btn btn-dark" data-settings-save="general">{{ __('admin.settings_pages.save_general') }}</button>
                    </div>
                </div>
            </section>

            {{-- Invoicing & Fees --}}
            <section class="settings-section admin-reveal" data-delay="100">
                <div class="settings-section__desc">
                    <h2>{{ __('admin.settings_pages.invoicing_fees') }}</h2>
                    <p>{{ __('admin.settings_pages.invoicing_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <div class="settings-form-grid">
                        <div>
                            <label class="form-label" for="invoiceStyle">{{ __('admin.settings_pages.invoice_style') }}</label>
                            <select class="form-select" id="invoiceStyle">
                                <option selected>Classic</option>
                                <option>Modern</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="feeCollectionDate">{{ __('admin.settings_pages.fee_collection_date') }}</label>
                            <input type="number" class="form-control" id="feeCollectionDate" value="5" min="1" max="28">
                        </div>
                        <div>
                            <label class="form-label" for="challanExpiry">{{ __('admin.settings_pages.challan_expiry') }}</label>
                            <input type="number" class="form-control" id="challanExpiry" value="15" min="1">
                        </div>
                    </div>
                    <div class="settings-toggle-row">
                        <span>{{ __('admin.settings_pages.show_logo_invoices') }}</span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="showLogoInvoices" checked>
                        </div>
                    </div>
                    <div class="settings-form-actions">
                        <button type="button" class="btn btn-dark" data-settings-save="invoicing">{{ __('admin.settings_pages.save_invoicing') }}</button>
                    </div>
                </div>
            </section>

            {{-- Grade Rules --}}
            <section class="settings-section admin-reveal" data-delay="120">
                <div class="settings-section__desc">
                    <h2>{{ __('admin.settings_pages.grade_rules') }}</h2>
                    <p>{{ __('admin.settings_pages.grade_rules_desc') }}</p>
                </div>
                <div class="settings-section__card">
                    <div class="settings-grade-head">
                        <span></span>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none" id="resetGrades">{{ __('admin.settings_pages.reset') }}</button>
                    </div>
                    <div class="table-responsive settings-grade-table">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('admin.settings_pages.grade') }}</th>
                                    <th>{{ __('admin.settings_pages.min_percentage') }}</th>
                                </tr>
                            </thead>
                            <tbody id="gradeRulesBody">
                                @foreach ($grades as $row)
                                    <tr>
                                        <td><strong>{{ $row['grade'] }}</strong></td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm grade-min-input"
                                                   value="{{ $row['min'] }}" min="0" max="100" style="max-width:120px">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="settings-form-actions">
                        <button type="button" class="btn btn-dark" data-settings-save="grades">{{ __('admin.settings_pages.save_settings') }}</button>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div class="toast-container" id="settingsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.settingsPageMessages = { saved: @json(__('admin.settings_pages.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
