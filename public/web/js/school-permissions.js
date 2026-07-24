/**
 * Hide create/edit/delete UI across the school panel based on sub-admin permissions.
 * Backend middleware remains the real security layer.
 */
(function () {
    var auth = window.schoolPermUi;
    if (!auth || auth.isOwner) {
        return;
    }

    function currentModule() {
        var parts = (window.location.pathname || '').split('/').filter(Boolean);
        var idx = parts.indexOf('school');
        if (idx === -1 || !parts[idx + 1]) {
            return null;
        }
        var segment = parts[idx + 1];
        return (auth.pathModules && auth.pathModules[segment]) || null;
    }

    function hide(el) {
        if (!el || el.dataset.permHidden === '1') {
            return;
        }
        el.dataset.permHidden = '1';
        el.classList.add('d-none');
        el.setAttribute('aria-hidden', 'true');
        if (el.tagName === 'A') {
            el.setAttribute('tabindex', '-1');
        }
        if (el.tagName === 'BUTTON' || el.tagName === 'INPUT') {
            el.disabled = true;
        }
    }

    function apply() {
        var module = currentModule();
        if (!module) {
            return;
        }

        var perms = (auth.modules && auth.modules[module]) || {};

        if (!perms.create) {
            document.querySelectorAll(
                'a[href*="/create"], [data-perm="create"], [data-school-perm="create"]'
            ).forEach(hide);

            document.querySelectorAll('.students-page__top-actions .btn-navy, .settings-page__top .btn-navy, .school-module-page > .d-flex .btn-navy, .card__header .btn-navy')
                .forEach(function (btn) {
                    if (btn.querySelector('.fa-plus') || /add|create|new/i.test(btn.textContent || '')) {
                        hide(btn);
                    }
                });
        }

        if (!perms.edit) {
            document.querySelectorAll(
                '.table-action--edit, [data-perm="edit"], [data-school-perm="edit"], a[href*="/edit"]'
            ).forEach(hide);
        }

        if (!perms.delete) {
            document.querySelectorAll(
                '.table-action--delete, [data-perm="delete"], [data-school-perm="delete"], [data-delete-confirm]'
            ).forEach(hide);
        }
    }

    window.applySchoolPermUi = apply;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', apply);
    } else {
        apply();
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery) {
            window.jQuery(document).on('draw.dt', apply);
        }
    });
})();
