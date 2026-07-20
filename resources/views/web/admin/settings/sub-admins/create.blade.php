@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page admin-module-page">
        @include('web.admin.settings.partials.tabs', [
            'activeTab' => 'sub_admins',
            'tabs' => ['overview', 'settings', 'sub_admins'],
        ])

        <div class="settings-section__card admin-reveal">
            <div class="settings-create-layout">
                <div class="settings-photo-upload">
                    <div class="settings-photo-upload__circle" id="photoUploadTrigger">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <span class="settings-photo-upload__text">{{ __('admin.settings.upload_logo') }}</span>
                    <span class="settings-photo-upload__hint">Allowed *.jpeg, *.jpg, *.png, *.gif</span>
                    <input type="file" class="d-none" id="subAdminPhoto" accept="image/*">
                </div>

                <div>
                    <div class="settings-form-grid">
                        <div>
                            <label class="form-label" for="subAdminName">{{ __('admin.table.name') }}</label>
                            <input type="text" class="form-control" id="subAdminName">
                        </div>
                        <div>
                            <label class="form-label" for="subAdminEmail">{{ __('admin.settings.email') }}</label>
                            <input type="email" class="form-control" id="subAdminEmail">
                        </div>
                        <div>
                            <label class="form-label" for="subAdminPhone">{{ __('admin.settings.phone') }}</label>
                            <input type="text" class="form-control" id="subAdminPhone">
                        </div>
                        <div>
                            <label class="form-label" for="subAdminStatus">{{ __('admin.table.status') }}</label>
                            <select class="form-select" id="subAdminStatus">
                                <option selected>{{ __('admin.students.active') }}</option>
                                <option>{{ __('admin.students.inactive') }}</option>
                            </select>
                        </div>
                        <div class="span-full">
                            <label class="form-label" for="subAdminRole">{{ __('admin.students.role') }}</label>
                            <select class="form-select" id="subAdminRole">
                                <option value="accountant">{{ __('admin.settings_pages.accountant') }}</option>
                                <option value="teacher">teacher</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="settings-form-actions justify-content-start">
                        <button type="button" class="btn btn-dark" id="createSubAdminBtn">{{ __('admin.settings_pages.create_employee') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="settings-permissions-card admin-reveal" data-delay="80">
            <div class="table-responsive">
                <table class="table settings-permissions-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('admin.settings_pages.permissions') }}</th>
                            <th>{{ __('admin.settings_pages.full_control') }}</th>
                            <th>{{ __('admin.settings_pages.view') }}</th>
                            <th>{{ __('admin.settings_pages.add_edit_delete') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $module)
                            <tr data-perm-module="{{ $module['name'] }}">
                                <td><strong>{{ $module['name'] }}</strong></td>
                                <td>
                                    @if (in_array('full', $module['perms']))
                                        <div class="form-check">
                                            <input class="form-check-input perm-full" type="checkbox" id="full-{{ $loop->index }}">
                                            <label class="form-check-label" for="full-{{ $loop->index }}">{{ __('admin.settings_pages.full_control') }}</label>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if (in_array('view', $module['perms']))
                                        <div class="form-check">
                                            <input class="form-check-input perm-view" type="checkbox" id="view-{{ $loop->index }}">
                                            <label class="form-check-label" for="view-{{ $loop->index }}">{{ __('admin.settings_pages.view') }}</label>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="settings-perm-checks">
                                        @if (in_array('add_edit_delete', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-aed" type="checkbox" id="aed-{{ $loop->index }}">
                                                <label class="form-check-label" for="aed-{{ $loop->index }}">{{ __('admin.settings_pages.add_edit_delete') }}</label>
                                            </div>
                                        @endif
                                        @if (in_array('add_edit', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-ae" type="checkbox" id="ae-{{ $loop->index }}">
                                                <label class="form-check-label" for="ae-{{ $loop->index }}">{{ __('admin.settings_pages.add') }}/{{ __('admin.settings_pages.edit_perm') }}</label>
                                            </div>
                                        @endif
                                        @if (in_array('add', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-add" type="checkbox" id="add-{{ $loop->index }}">
                                                <label class="form-check-label" for="add-{{ $loop->index }}">{{ __('admin.settings_pages.add') }}</label>
                                            </div>
                                        @endif
                                        @if (in_array('delete', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-del" type="checkbox" id="del-{{ $loop->index }}">
                                                <label class="form-check-label" for="del-{{ $loop->index }}">{{ __('admin.settings_pages.delete') }}</label>
                                            </div>
                                        @endif
                                        @if (in_array('edit', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-edit" type="checkbox" id="edit-{{ $loop->index }}">
                                                <label class="form-check-label" for="edit-{{ $loop->index }}">{{ __('admin.settings_pages.edit_perm') }}</label>
                                            </div>
                                        @endif
                                        @if (in_array('stats', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-stats" type="checkbox" id="stats-{{ $loop->index }}">
                                                <label class="form-check-label" for="stats-{{ $loop->index }}">{{ __('admin.settings_pages.stats') }}</label>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                <div class="settings-form-actions">
                    <button type="button" class="btn btn-dark" data-settings-save="permissions">{{ __('admin.settings_pages.save_settings') }}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="settingsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
        window.settingsPageMessages = {
            saved: @json(__('admin.settings_pages.saved_preview')),
            employeeCreated: @json(__('admin.settings_pages.employee_created')),
        };
    </script>
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
