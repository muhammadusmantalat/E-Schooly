@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $isEdit = !empty($admin);
        $savedPerms = $admin?->permissions ?? [];
    @endphp

    <div class="settings-module-page school-module-page">
        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'sub_admins',
            'tabs' => ['overview', 'settings', 'sub_admins'],
        ])

        <form method="POST" action="{{ $isEdit ? route('school.settings.sub-admins.update', $admin->id) : route('school.settings.sub-admins.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="settings-section__card school-reveal">
                <div class="settings-create-layout">
                    <div class="settings-photo-upload">
                        <div class="settings-photo-upload__circle">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <span class="settings-photo-upload__text">{{ $isEdit ? __('school.settings_pages.edit_sub_admin') : __('school.settings_pages.create_sub_admin') }}</span>
                    </div>

                    <div>
                        <div class="settings-form-grid">
                            <div>
                                <label class="form-label" for="subAdminName">{{ __('school.table.name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="subAdminName" value="{{ old('name', $admin->name ?? '') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="subAdminEmail">{{ __('school.settings.email') }} <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="subAdminEmail" value="{{ old('email', $admin->email ?? '') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="subAdminPhone">{{ __('school.settings.phone') }}</label>
                                <input type="text" name="phone" class="form-control" id="subAdminPhone" value="{{ old('phone', $admin->phone ?? '') }}">
                            </div>
                            <div>
                                <label class="form-label" for="subAdminStatus">{{ __('school.table.status') }}</label>
                                <select name="status" class="form-select" id="subAdminStatus">
                                    <option value="active" @selected(old('status', $admin->status ?? 'active') === 'active')>{{ __('common.status.active') }}</option>
                                    <option value="inactive" @selected(old('status', $admin->status ?? '') === 'inactive')>{{ __('common.status.inactive') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="subAdminPassword">{{ __('school.settings_pages.password') }} @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="subAdminPassword" @unless($isEdit) required @endunless>
                                @if ($isEdit)<small class="text-muted">{{ __('school.settings_pages.password_optional') }}</small>@endif
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="subAdminPasswordConfirm">{{ __('school.settings_pages.password_confirm') }}</label>
                                <input type="password" name="password_confirmation" class="form-control" id="subAdminPasswordConfirm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="settings-permissions-card school-reveal" data-delay="80">
                <div class="px-3 pt-3">
                    <p class="text-muted small mb-0">{{ __('school.settings_pages.permissions_hint') }}</p>
                </div>
                <div class="table-responsive">
                    <table class="table settings-permissions-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('school.settings_pages.permissions') }}</th>
                                <th>{{ __('school.settings_pages.full_control') }}</th>
                                <th>{{ __('school.settings_pages.view') }}</th>
                                <th>{{ __('school.settings_pages.add_edit_delete') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modules as $module)
                                @php
                                    $modulePerms = old('permissions.'.$module['key'], $savedPerms[$module['key']] ?? []);
                                    if (! is_array($modulePerms)) { $modulePerms = []; }
                                @endphp
                                <tr data-perm-module="{{ $module['key'] }}">
                                    <td><strong>{{ $module['name'] }}</strong></td>
                                    <td>
                                        @if (in_array('full', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-full" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="full" id="full-{{ $loop->index }}" @checked(in_array('full', $modulePerms))>
                                                <label class="form-check-label" for="full-{{ $loop->index }}">{{ __('school.settings_pages.full_control') }}</label>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array('view', $module['perms']))
                                            <div class="form-check">
                                                <input class="form-check-input perm-view" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="view" id="view-{{ $loop->index }}" @checked(in_array('view', $modulePerms) || in_array('full', $modulePerms))>
                                                <label class="form-check-label" for="view-{{ $loop->index }}">{{ __('school.settings_pages.view') }}</label>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="settings-perm-checks">
                                            @if (in_array('add_edit_delete', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="add_edit_delete" id="aed-{{ $loop->index }}" @checked(in_array('add_edit_delete', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="aed-{{ $loop->index }}">{{ __('school.settings_pages.add_edit_delete') }}</label>
                                                </div>
                                            @endif
                                            @if (in_array('add_edit', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="add_edit" id="ae-{{ $loop->index }}" @checked(in_array('add_edit', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="ae-{{ $loop->index }}">{{ __('school.settings_pages.add') }}/{{ __('school.settings_pages.edit_perm') }}</label>
                                                </div>
                                            @endif
                                            @if (in_array('add', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="add" id="add-{{ $loop->index }}" @checked(in_array('add', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="add-{{ $loop->index }}">{{ __('school.settings_pages.add') }}</label>
                                                </div>
                                            @endif
                                            @if (in_array('delete', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="delete" id="del-{{ $loop->index }}" @checked(in_array('delete', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="del-{{ $loop->index }}">{{ __('school.settings_pages.delete') }}</label>
                                                </div>
                                            @endif
                                            @if (in_array('edit', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="edit" id="edit-{{ $loop->index }}" @checked(in_array('edit', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="edit-{{ $loop->index }}">{{ __('school.settings_pages.edit_perm') }}</label>
                                                </div>
                                            @endif
                                            @if (in_array('stats', $module['perms']))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $module['key'] }}][]" value="stats" id="stats-{{ $loop->index }}" @checked(in_array('stats', $modulePerms) || in_array('full', $modulePerms))>
                                                    <label class="form-check-label" for="stats-{{ $loop->index }}">{{ __('school.settings_pages.stats') }}</label>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top d-flex gap-2 justify-content-end">
                    <a href="{{ route('school.settings.sub-admins') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
                    <button type="submit" class="btn btn-dark">
                        {{ $isEdit ? __('school.settings_pages.update_employee') : __('school.settings_pages.create_employee') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
