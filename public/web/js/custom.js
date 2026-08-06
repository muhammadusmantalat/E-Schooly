/**
 * eSchooly — Custom JavaScript (jQuery)
 * Requires jQuery 3.x
 */
(function ($) {
    'use strict';

    /* =========================================================================
       Configuration
       ========================================================================= */
    var CONFIG = {
        sidebarBreakpoint: 768,
        counterDuration: 1500,
        counterEasing: 'swing',
        scrollOffset: 80,
        loginRoutes: {
            admin: '/school/login',
            teacher: '/teacher/login'
        },
        currencyRates: {
            AFN: 1,
            PKR: 1
        },
        currencySymbols: {
            AFN: 'Rs',
            PKR: 'Rs'
        }
    };

    /* =========================================================================
       Utility Helpers
       ========================================================================= */
    var Utils = {
        debounce: function (fn, delay) {
            var timer;
            return function () {
                var context = this;
                var args = arguments;
                clearTimeout(timer);
                timer = setTimeout(function () {
                    fn.apply(context, args);
                }, delay);
            };
        },

        throttle: function (fn, limit) {
            var waiting = false;
            return function () {
                if (waiting) return;
                var context = this;
                var args = arguments;
                waiting = true;
                fn.apply(context, args);
                setTimeout(function () {
                    waiting = false;
                }, limit);
            };
        },

        isMobile: function () {
            return $(window).width() < CONFIG.sidebarBreakpoint;
        },

        formatNumber: function (num) {
            if (num >= 1000000) {
                return (num / 1000000).toFixed(1) + 'M';
            }
            if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'K';
            }
            return Math.round(num).toLocaleString();
        }
    };

    /* =========================================================================
       Sidebar Toggle (Mobile)
       ========================================================================= */
    var Sidebar = {
        init: function () {
            var self = this;

            $(document).on('click', '.sidebar-toggle, [data-sidebar-toggle]', function (e) {
                e.preventDefault();
                self.toggle();
            });

            $(document).on('click', '.sidebar-overlay', function () {
                self.close();
            });

            $(document).on('click', '.sidebar__link:not(.sidebar__group-toggle)', function () {
                if (Utils.isMobile()) {
                    self.close();
                }
            });

            $(document).on('click', '.sidebar__group-toggle', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var $group = $(this).closest('.sidebar__group');
                $group.toggleClass('is-open');
                $(this).attr('aria-expanded', $group.hasClass('is-open'));
            });

            $(window).on('resize', Utils.debounce(function () {
                if (!Utils.isMobile()) {
                    self.close(false);
                }
            }, 200));
        },

        toggle: function () {
            var $sidebar = $('.sidebar');
            var $overlay = $('.sidebar-overlay');

            $sidebar.toggleClass('is-open');

            if ($sidebar.hasClass('is-open')) {
                $overlay.addClass('is-visible');
                $('body').css('overflow', 'hidden');
            } else {
                $overlay.removeClass('is-visible');
                $('body').css('overflow', '');
            }
        },

        close: function (animate) {
            $('.sidebar').removeClass('is-open');
            $('.sidebar-overlay').removeClass('is-visible');
            $('body').css('overflow', '');
        }
    };

    /* =========================================================================
       Dropdown Animations
       ========================================================================= */
    var Dropdown = {
        init: function () {
            $(document).on('click', '[data-dropdown-toggle]', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var $dropdown = $(this).closest('.dropdown');
                var isOpen = $dropdown.hasClass('is-open');

                $('.dropdown.is-open').not($dropdown).removeClass('is-open');

                if (!isOpen) {
                    $dropdown.addClass('is-open');
                } else {
                    $dropdown.removeClass('is-open');
                }
            });

            $(document).on('click', function (e) {
                if ($(e.target).closest('[data-bs-toggle="dropdown"], .dropdown-menu').length) {
                    return;
                }
                $('.dropdown.is-open').removeClass('is-open');
            });

            $(document).on('click', '.dropdown__menu', function (e) {
                e.stopPropagation();
            });

            $(document).on('keydown', function (e) {
                if (e.key === 'Escape') {
                    $('.dropdown.is-open').removeClass('is-open');
                }
            });
        }
    };

    /* =========================================================================
       Password Visibility Toggle
       ========================================================================= */
    var PasswordToggle = {
        init: function () {
            $(document).on('click', '.input-group__toggle, [data-password-toggle]', function (e) {
                e.preventDefault();

                var $btn = $(this);
                var $group = $btn.closest('.input-group');
                var $input = $group.find('input[type="password"], input[type="text"]').first();

                if (!$input.length) {
                    $input = $btn.siblings('input').first();
                }

                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $btn.find('i').removeClass('fa-eye').addClass('fa-eye-slash');
                    $btn.attr('aria-label', 'Hide password');
                } else {
                    $input.attr('type', 'password');
                    $btn.find('i').removeClass('fa-eye-slash').addClass('fa-eye');
                    $btn.attr('aria-label', 'Show password');
                }
            });
        }
    };

    /* =========================================================================
       Password Strength Meter
       ========================================================================= */
    var PasswordStrength = {
        init: function () {
            var self = this;

            $(document).on('input', '[data-password-strength]', function () {
                self.evaluate($(this));
            });

            $('[data-password-strength]').each(function () {
                PasswordStrength.evaluate($(this));
            });
        },

        evaluate: function ($input) {
            var password = $input.val();
            var $meter = $input.closest('.form-group, .input-group, .login-field').find('.password-strength');

            if (!$meter.length) {
                $meter = $input.siblings('.password-strength');
            }

            if (!$meter.length) {
                $meter = $input.closest('.login-field__wrap').siblings('.password-strength');
            }

            if (!$meter.length) {
                return;
            }

            var score = this.calculateScore(password);
            var level = this.getLevel(score);
            var $segments = $meter.find('.password-strength__segment');
            var $label = $meter.find('.password-strength__label');

            $segments.removeClass('is-active--weak is-active--fair is-active--good is-active--strong');

            if (password.length === 0) {
                $label.text('Enter a password').removeClass('is-weak is-fair is-good is-strong');
                return;
            }

            var activeClass = 'is-active--' + level;
            var labels = {
                weak: 'Weak password',
                fair: 'Fair password',
                good: 'Good password',
                strong: 'Strong password'
            };

            for (var i = 0; i < score && i < $segments.length; i++) {
                $segments.eq(i).addClass(activeClass);
            }

            $label.text(labels[level]).removeClass('is-weak is-fair is-good is-strong').addClass('is-' + level);
        },

        calculateScore: function (password) {
            if (!password) return 0;

            var score = 0;

            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
            if (/\d/.test(password)) score++;
            if (/[^a-zA-Z0-9]/.test(password)) score++;

            return Math.min(score, 4);
        },

        getLevel: function (score) {
            if (score <= 1) return 'weak';
            if (score === 2) return 'fair';
            if (score === 3) return 'good';
            return 'strong';
        }
    };

    /* =========================================================================
       Role Toggle on Login (Admin / Teacher)
       ========================================================================= */
    var RoleToggle = {
        init: function () {
            var self = this;
            var $form = $('.role-toggle').closest('form');

            $(document).on('click', '.role-toggle__btn', function (e) {
                e.preventDefault();

                var $btn = $(this);
                var role = $btn.data('role') || 'admin';

                $('.role-toggle__btn').removeClass('active');
                $btn.addClass('active');

                self.updateForm(role, $form);
            });

            var $activeBtn = $('.role-toggle__btn.active');
            if ($activeBtn.length) {
                this.updateForm($activeBtn.data('role') || 'admin', $form);
            }
        },

        updateForm: function (role, $form) {
            var action = CONFIG.loginRoutes[role];

            if ($form.length && action) {
                $form.attr('action', action);
            }

            $('[data-role-field]').val(role);

            var $roleInput = $form.find('input[name="role"]');
            if ($roleInput.length) {
                $roleInput.val(role);
            }

            var forgotLink = '/' + role + '/forgot-password';
            $('[data-forgot-link]').attr('href', forgotLink);

            $(document).trigger('roleChanged', [role]);
        }
    };

    /* =========================================================================
       Currency Toggle (AFN / PKR) on Pricing
       ========================================================================= */
    var CurrencyToggle = {
        currentCurrency: 'AFN',
        basePrices: {},

        init: function () {
            var self = this;

            this.cacheBasePrices();

            $(document).on('click', '.currency-toggle__btn', function (e) {
                e.preventDefault();

                var currency = $(this).data('currency') || 'AFN';

                $('.currency-toggle__btn').removeClass('active');
                $(this).addClass('active');

                self.switchCurrency(currency, true);
            });

            var $active = $('.currency-toggle__btn.active');
            if ($active.length) {
                this.switchCurrency($active.data('currency') || 'AFN', false);
            }
        },

        cacheBasePrices: function () {
            var self = this;

            $('[data-price-afn]').each(function () {
                var $el = $(this);
                var key = $el.data('price-key') || $el.closest('.pricing-card').index();

                self.basePrices[key] = parseFloat($el.data('price-afn')) || parseFloat($el.text().replace(/[^0-9.]/g, '')) || 0;
            });
        },

        switchCurrency: function (currency, animate) {
            this.currentCurrency = currency;

            $('[data-price-afn]').each(function () {
                var $el = $(this);
                var price = currency === 'PKR'
                    ? parseFloat($el.data('price-pkr')) || 0
                    : parseFloat($el.data('price-afn')) || 0;
                var formatted = Math.round(price).toLocaleString();
                var $amount = $el.find('.pricing-card__amount');

                if (animate) {
                    $amount.addClass('is-flipping');
                    setTimeout(function () {
                        $amount.text(formatted);
                        $el.find('.pricing-card__currency-prefix').text('Rs ');
                    }, 180);
                    setTimeout(function () {
                        $amount.removeClass('is-flipping');
                    }, 450);
                } else {
                    $amount.text(formatted);
                    $el.find('.pricing-card__currency-prefix').text('Rs ');
                }
            });

            $('[data-currency-label]').text(currency);

            $(document).trigger('currencyChanged', [currency]);
        }
    };

    /* =========================================================================
       FAQ Accordion
       ========================================================================= */
    var FaqAccordion = {
        init: function () {
            $(document).on('click', '.faq-item__question, .landing-faq-item__question, [data-faq-toggle]', function (e) {
                e.preventDefault();

                var $item = $(this).closest('.faq-item, .landing-faq-item');
                var isOpen = $item.hasClass('is-open');
                var allowMultiple = $item.closest('.faq-list, .landing-faq-list').data('allow-multiple');

                if (!allowMultiple) {
                    $item.siblings('.faq-item.is-open, .landing-faq-item.is-open').removeClass('is-open');
                }

                if (!isOpen) {
                    $item.addClass('is-open');
                } else {
                    $item.removeClass('is-open');
                }
            });
        }
    };

    /* =========================================================================
       Smooth Counter Animation for Stat Numbers
       ========================================================================= */
    var CounterAnimation = {
        init: function () {
            var self = this;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            self.animate($(entry.target));
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.3 });

                $('[data-counter]').each(function () {
                    observer.observe(this);
                });
            } else {
                $('[data-counter]').each(function () {
                    self.animate($(this));
                });
            }
        },

        animate: function ($el) {
            if ($el.data('counted')) return;

            var target = parseFloat($el.data('counter')) || 0;
            var decimals = ($el.data('counter-decimals') !== undefined) ? parseInt($el.data('counter-decimals'), 10) : 0;
            var prefix = $el.data('counter-prefix') || '';
            var suffix = $el.data('counter-suffix') || '';
            var duration = parseInt($el.data('counter-duration'), 10) || CONFIG.counterDuration;

            $el.data('counted', true);

            $({ value: 0 }).animate({ value: target }, {
                duration: duration,
                easing: CONFIG.counterEasing,
                step: function (now) {
                    var display = decimals > 0 ? now.toFixed(decimals) : Math.round(now);
                    $el.text(prefix + display.toLocaleString() + suffix);
                },
                complete: function () {
                    var finalVal = decimals > 0 ? target.toFixed(decimals) : Math.round(target);
                    $el.text(prefix + parseFloat(finalVal).toLocaleString() + suffix);
                }
            });
        }
    };

    /* =========================================================================
       Form Focus Animations
       ========================================================================= */
    var FormFocus = {
        init: function () {
            $(document).on('focus', '.input-group .form-control', function () {
                $(this).closest('.input-group').addClass('is-focused');
            });

            $(document).on('blur', '.input-group .form-control', function () {
                $(this).closest('.input-group').removeClass('is-focused');
            });

            $(document).on('focus', '.form-control:not(.input-group .form-control)', function () {
                $(this).addClass('is-focused');
            });

            $(document).on('blur', '.form-control:not(.input-group .form-control)', function () {
                $(this).removeClass('is-focused');
            });
        }
    };

    /* =========================================================================
       Modal Show / Hide
       ========================================================================= */
    var Modal = {
        init: function () {
            var self = this;

            $(document).on('click', '[data-modal-open]', function (e) {
                e.preventDefault();
                var target = $(this).data('modal-open');
                self.open(target);
            });

            $(document).on('click', '[data-modal-close], .es-modal__close', function (e) {
                e.preventDefault();
                self.close($(this).closest('.es-modal-backdrop'));
            });

            $(document).on('click', '.es-modal-backdrop', function (e) {
                if ($(e.target).is('.es-modal-backdrop')) {
                    self.close($(this));
                }
            });

            $(document).on('keydown', function (e) {
                if (e.key === 'Escape') {
                    self.close($('.es-modal-backdrop.is-open'));
                }
            });
        },

        open: function (target) {
            var $modal = $(target);
            if (!$modal.length) return;

            $modal.addClass('is-open');
            $('body').css('overflow', 'hidden');

            $modal.find('.form-control:first').focus();
        },

        close: function ($modal) {
            if (!$modal || !$modal.length) return;

            $modal.removeClass('is-open');
            $('body').css('overflow', '');

            if ($('.es-modal-backdrop.is-open').length === 0) {
                $('body').css('overflow', '');
            }
        }
    };

    /* =========================================================================
       Language Switcher
       ========================================================================= */
    var LanguageSwitcher = {
        init: function () {
            $(document).on('click', '.lang-toggle__btn, [data-locale]', function (e) {
                var $el = $(this);
                var href = $el.attr('href');

                // Use Laravel-generated route URL (works in subfolders like /eschool/public)
                if (href && href !== '#') {
                    e.preventDefault();
                    window.location.href = href;
                    return;
                }

                var locale = $el.data('locale');
                if (!locale) return;

                e.preventDefault();
                var base = (window.APP_URL || window.location.origin).replace(/\/$/, '');
                window.location.href = base + '/locale/' + locale;
            });
        }
    };

    /* =========================================================================
       Card Entrance on Scroll
       ========================================================================= */
    var ScrollReveal = {
        init: function () {
            var $elements = $('.card-animate, [data-animate], .landing-reveal, .school-reveal');

            if (!$elements.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            var delay = parseInt($(entry.target).data('delay'), 10) || 0;

                            setTimeout(function () {
                                $(entry.target).addClass('is-visible');

                                if ($(entry.target).find('.landing-stars-animate').length) {
                                    $(entry.target).find('.landing-stars-animate').addClass('is-visible');
                                }
                            }, delay);

                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -30px 0px'
                });

                $elements.each(function () {
                    var $el = $(this);
                    if ($el.closest('.landing-hero__content').length
                        || $el.hasClass('pricing-hero-item')
                        || $el.data('animate') === 'fade-left') {
                        return;
                    }
                    observer.observe(this);
                });
            } else {
                $elements.addClass('is-visible');
            }
        }
    };

    /* =========================================================================
       Admin Dashboard — Luxury animations
       ========================================================================= */
    var AdminDashboardAnimations = {
        init: function () {
            if (!$('.school-dashboard').length && !$('.branch-dashboard').length && !$('.school-module-page').length) return;

            this.progressBars();
            this.tableRows();

            if ($('.branch-dashboard').length) {
                this.radialRings();
                this.areaChart();
                this.donutChart();
                this.sparklines();
                this.financeFilters();
                this.cardTilt();
                this.branchLuxury();
            }

            if ($('.students-page').length || $('.student-detail-page').length) {
                this.moduleStatCards();
                this.studentsTabs();
            }
        },

        progressBars: function () {
            var $bars = $('.school-progress__bar');

            if (!$bars.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;

                        var $bar = $(entry.target);
                        var width = $bar.data('progress') || 0;

                        setTimeout(function () {
                            $bar.css('width', width + '%');
                        }, 200);

                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.4 });

                $bars.each(function () {
                    observer.observe(this);
                });
            } else {
                $bars.each(function () {
                    $(this).css('width', ($(this).data('progress') || 0) + '%');
                });
            }
        },

        tableRows: function () {
            var $rows = $('.school-panel--no-sidebar .school-dashboard .school-table tbody tr.school-table__row, .branch-dashboard .school-table tbody tr.school-table__row, .school-module-page .school-table tbody tr.school-table__row');

            if (!$rows.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;

                        var $row = $(entry.target);
                        var index = parseInt($row.css('--row-index'), 10) || 0;

                        setTimeout(function () {
                            $row.addClass('is-visible');
                        }, index * 70);

                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.15, rootMargin: '0px 0px -20px 0px' });

                $rows.each(function () {
                    observer.observe(this);
                });
            } else {
                $rows.addClass('is-visible');
            }
        },

        radialRings: function () {
            var $rings = $('.school-dash__ring');
            if (!$rings.length) return;

            var animateRing = function ($ring) {
                var percent = parseInt($ring.data('ring'), 10) || 0;
                var $fill = $ring.find('.school-dash__ring-fill');
                $fill.css({ strokeDasharray: percent + ' 100', strokeDashoffset: 100 });
                setTimeout(function () { $fill.css('stroke-dashoffset', 100 - percent); }, 120);
            };

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        animateRing($(entry.target));
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.4 });
                $rings.each(function () { observer.observe(this); });
            } else {
                $rings.each(function () { animateRing($(this)); });
            }
        },

        areaChart: function () {
            var $chart = $('.school-dash__dot-chart, .school-dash__area-chart');
            if (!$chart.length) return;
            var run = function ($el) {
                $el.addClass('is-drawn');
                $el.find('.school-dash__dot-line, .school-dash__area-line').addClass('is-drawn');
                $el.find('.school-dash__area-fill').addClass('is-visible');
            };
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        run($(entry.target));
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.3 });
                $chart.each(function () { observer.observe(this); });
            } else {
                $chart.each(function () { run($(this)); });
            }
        },

        donutChart: function () {
            var $donut = $('.school-dash__donut');
            if (!$donut.length) return;
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        $(entry.target).addClass('is-visible');
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.35 });
                $donut.each(function () { observer.observe(this); });
            } else { $donut.addClass('is-visible'); }
        },

        sparklines: function () {
            var $lines = $('.school-dash__sparkline');
            if (!$lines.length) return;
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        $(entry.target).addClass('is-animated');
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.3 });
                $lines.each(function () { observer.observe(this); });
            } else { $lines.addClass('is-animated'); }
        },

        financeFilters: function () {
            $(document).on('click', '.school-dash__filter', function () {
                var $btn = $(this);
                var filter = $btn.data('filter');
                $btn.addClass('is-active').siblings('.school-dash__filter').removeClass('is-active');
                $('.branch-dashboard .school-table tbody tr.school-table__row').each(function () {
                    var $row = $(this);
                    var show = filter === 'all' || $row.data('type') === filter;
                    $row.stop(true, true);
                    show ? $row.css('display', '').hide().fadeIn(280) : $row.fadeOut(200);
                });
            });
        },

        cardTilt: function () {
            if (window.matchMedia('(max-width: 991px)').matches) return;
            $(document).on('mousemove', '.school-dash__stat, .school-dash__hero, .school-dash__card', function (e) {
                var rect = this.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                this.style.transform = 'perspective(700px) rotateY(' + (x * 5) + 'deg) rotateX(' + (-y * 5) + 'deg) translateY(-5px)';
            });
            $(document).on('mouseleave', '.school-dash__stat, .school-dash__hero, .school-dash__card', function () {
                this.style.transform = '';
            });
        },

        branchLuxury: function () {
            var $dashboard = $('.branch-dashboard');
            if (!$dashboard.length) return;

            $(document).on('mousemove', '.branch-dashboard', function (e) {
                var rect = this.getBoundingClientRect();
                var x = ((e.clientX - rect.left) / rect.width - 0.5) * 24;
                var y = ((e.clientY - rect.top) / rect.height - 0.5) * 24;
                $dashboard.find('.branch-dash__orb--1').css('transform', 'translate(' + x + 'px, ' + y + 'px)');
                $dashboard.find('.branch-dash__orb--2').css('transform', 'translate(' + (-x * 0.6) + 'px, ' + (-y * 0.6) + 'px)');
            });

            $(document).on('mouseenter', '.school-dash__quick-link', function () {
                $(this).css('transition', 'transform 0.35s cubic-bezier(0.22, 1, 0.36, 1)');
            });
        },

        moduleStatCards: function () {
            if (window.matchMedia('(max-width: 991px)').matches) return;

            var selector = '.students-stat, .student-detail__stat';

            $(document).on('mousemove', selector, function (e) {
                var rect = this.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                this.style.transform = 'perspective(700px) rotateY(' + (x * 5) + 'deg) rotateX(' + (-y * 5) + 'deg) translateY(-6px) scale(1.02)';
            });

            $(document).on('mouseleave', selector, function () {
                this.style.transform = '';
            });
        },

        studentsTabs: function () {
            $(document).on('click', '.students-tab[data-students-tab]', function () {
                var $tab = $(this);
                var target = $tab.data('students-tab');

                $tab.addClass('is-active').attr('aria-selected', 'true')
                    .siblings('.students-tab').removeClass('is-active').attr('aria-selected', 'false');

                $('.students-tab-panel').removeClass('is-active').prop('hidden', true);
                $('.students-tab-panel[data-students-panel="' + target + '"]')
                    .addClass('is-active').prop('hidden', false);
            });
        }
    };

    /* =========================================================================
       Landing Page — Ultra Pro Animations
       ========================================================================= */
    var LandingAnimations = {
        init: function () {
            if (!$('.landing-page').length) return;

            this.heroEntrance();
            this.navbarScroll();
            this.mockupTilt();
            this.chartBars();
            this.smoothScroll();
            this.magneticButtons();
            this.orbParallax();
            this.sectionNavHighlight();
            this.pricingCardLuxury();
        },

        heroEntrance: function () {
            $('.landing-hero .landing-reveal, .pricing-hero-item').each(function (index) {
                var $el = $(this);
                var delay = parseInt($el.data('delay'), 10) || index * 100;

                setTimeout(function () {
                    $el.addClass('is-visible');
                }, 400 + delay);
            });

            if (!$('.landing-hero').length) {
                return;
            }

            setTimeout(function () {
                LandingAnimations.animateChartBars();
                LandingAnimations.animateCounters();
            }, 1200);
        },

        animateCounters: function () {
            $('[data-counter]').each(function () {
                var $el = $(this);
                if ($el.data('counted')) return;

                var target = parseInt($el.data('counter'), 10);
                if (isNaN(target)) return;

                $el.data('counted', true);
                var duration = 1800;
                var start = performance.now();

                function tick(now) {
                    var progress = Math.min((now - start) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    var value = Math.round(target * eased);

                    $el.text(value.toLocaleString());

                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    }
                }

                requestAnimationFrame(tick);
            });
        },

        navbarScroll: function () {
            var $nav = $('#landingNavbar');
            if (!$nav.length) return;

            var onScroll = Utils.throttle ? Utils.throttle(function () {
                $nav.toggleClass('is-scrolled', window.scrollY > 24);
            }, 16) : function () {
                $nav.toggleClass('is-scrolled', window.scrollY > 24);
            };

            $(window).on('scroll', onScroll);
            onScroll();
        },

        mockupTilt: function () {
            var $mockup = $('#landingMockup');
            if (!$mockup.length || window.matchMedia('(max-width: 991px)').matches) return;

            $mockup.on('mousemove', function (e) {
                var rect = this.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;

                $(this).css({
                    transform: 'perspective(1000px) rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 8) + 'deg) translateY(-12px)',
                    animation: 'none'
                });
            });

            $mockup.on('mouseleave', function () {
                $(this).css({
                    transform: '',
                    animation: ''
                });
            });
        },

        chartBars: function () {
            var $bars = $('#landingChartBars');
            if (!$bars.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            LandingAnimations.animateChartBars();
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.3 });

                observer.observe($bars[0]);
            }
        },

        animateChartBars: function () {
            var $bars = $('#landingChartBars');
            if (!$bars.length || $bars.hasClass('is-animated')) return;

            $bars.addClass('is-animated');
            $bars.find('span').each(function () {
                var h = $(this).data('bar') || 50;
                this.style.setProperty('--bar-h', h + '%');
            });
        },

        smoothScroll: function () {
            $(document).on('click', 'a[href*="#"]', function (e) {
                var href = $(this).attr('href');
                if (!href || href === '#') return;

                var hash = href.indexOf('#') >= 0 ? href.split('#')[1] : '';
                if (!hash) return;

                var $target = $('#' + hash);
                if ($target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: $target.offset().top - 80
                    }, 800, 'swing');
                }
            });
        },

        magneticButtons: function () {
            if (window.matchMedia('(max-width: 767px)').matches) return;

            $(document).on('mousemove', '.btn-magnetic', function (e) {
                var $btn = $(this);
                var rect = this.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;

                $btn.css('transform', 'translate(' + (x * 0.15) + 'px, ' + (y * 0.15) + 'px)');
            });

            $(document).on('mouseleave', '.btn-magnetic', function () {
                $(this).css('transform', '');
            });
        },

        orbParallax: function () {
            var $orbs = $('.landing-bg__orb');
            if (!$orbs.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var onScroll = Utils.throttle(function () {
                var scrollY = window.scrollY;

                $orbs.each(function (index) {
                    var speed = (index + 1) * 0.04;
                    this.style.transform = 'translateY(' + (scrollY * speed) + 'px)';
                });
            }, 16);

            $(window).on('scroll', onScroll);
        },

        sectionNavHighlight: function () {
            if ($('.pricing-page').length) {
                return;
            }

            var sections = [
                { id: 'features', link: 'a[href*="#features"]' },
                { id: 'pricing', link: 'a[href*="#pricing"]' }
            ];

            var onScroll = Utils.throttle(function () {
                var scrollPos = window.scrollY + 120;

                $('.landing-nav__link').removeClass('active');

                if (window.scrollY < 200) {
                    $('.landing-nav__link[href$="/"], .landing-nav__link[href$="' + window.location.pathname + '"]').first().addClass('active');
                    return;
                }

                sections.forEach(function (section) {
                    var $section = $('#' + section.id);
                    if (!$section.length) return;

                    var top = $section.offset().top;
                    var bottom = top + $section.outerHeight();
                    var isActive = scrollPos >= top && scrollPos < bottom;

                    if (isActive) {
                        $(section.link).addClass('active');
                    }
                });
            }, 100);

            $(window).on('scroll', onScroll);
            onScroll();
        },

        pricingCardLuxury: function () {
            if (!$('.pricing-page').length || window.matchMedia('(max-width: 991px)').matches) return;

            $(document).on('mousemove', '.pricing-card--luxury', function (e) {
                var rect = this.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                var isRecommended = $(this).hasClass('pricing-card--recommended');
                var baseScale = isRecommended ? 1.02 : 1;

                this.style.transform = 'perspective(900px) rotateY(' + (x * 6) + 'deg) rotateX(' + (-y * 6) + 'deg) translateY(-10px) scale(' + baseScale + ')';
            });

            $(document).on('mouseleave', '.pricing-card--luxury', function () {
                this.style.transform = '';
            });
        }
    };

    /* =========================================================================
       Register Page — Luxury Animations
       ========================================================================= */
    var RegisterAnimations = {
        init: function () {
            if (!$('.register-page').length) return;

            this.sidebarReveal();
            this.magneticButtons();
            this.inputFocusRipple();
        },

        sidebarReveal: function () {
            $('.register-reveal').each(function (index) {
                var $el = $(this);
                var delay = parseInt($el.data('delay'), 10) || index * 80;

                setTimeout(function () {
                    $el.addClass('is-visible');
                }, 500 + delay);
            });
        },

        magneticButtons: function () {
            if (window.matchMedia('(max-width: 767px)').matches) return;

            $(document).on('mousemove', '.register-page .btn-magnetic', function (e) {
                var rect = this.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;

                $(this).css('transform', 'translate(' + (x * 0.12) + 'px, ' + (y * 0.12) + 'px)');
            });

            $(document).on('mouseleave', '.register-page .btn-magnetic', function () {
                $(this).css('transform', '');
            });
        },

        inputFocusRipple: function () {
            $(document).on('focus', '.register-field__input', function () {
                $(this).closest('.register-field__input-wrap').addClass('is-focused');
            });

            $(document).on('blur', '.register-field__input', function () {
                $(this).closest('.register-field__input-wrap').removeClass('is-focused');
            });
        }
    };

    /* =========================================================================
       Login Page — Luxury Animations
       ========================================================================= */
    var LoginAnimations = {
        init: function () {
            if (!$('.login-page').length && !$('.recovery-page').length && !$('.reset-password-page').length) return;

            this.sidebarReveal();
            this.magneticButtons();
        },

        sidebarReveal: function () {
            $('.login-reveal').each(function (index) {
                var $el = $(this);
                var delay = parseInt($el.data('delay'), 10) || index * 80;

                setTimeout(function () {
                    $el.addClass('is-visible');
                }, 500 + delay);
            });
        },

        magneticButtons: function () {
            if (window.matchMedia('(max-width: 767px)').matches) return;

            $(document).on('mousemove', '.login-page .btn-magnetic, .recovery-page .btn-magnetic', function (e) {
                var rect = this.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;

                $(this).css('transform', 'translate(' + (x * 0.12) + 'px, ' + (y * 0.12) + 'px)');
            });

            $(document).on('mouseleave', '.login-page .btn-magnetic, .recovery-page .btn-magnetic', function () {
                $(this).css('transform', '');
            });
        }
    };

    /* =========================================================================
       Registration Stepper Highlight
       ========================================================================= */
    var Stepper = {
        init: function () {
            var currentStep = this.getCurrentStep();
            this.highlight(currentStep);
        },

        getCurrentStep: function () {
            var $stepper = $('.stepper');
            if (!$stepper.length) return 1;

            var dataStep = parseInt($stepper.data('current-step'), 10);
            if (dataStep) return dataStep;

            var $active = $('.stepper__step.is-active');
            if ($active.length) {
                return $active.index() + 1;
            }

            var path = window.location.pathname;
            if (path.includes('payment') || path.includes('step-three')) return 3;
            if (path.includes('country') || path.includes('step-two')) return 2;

            return 1;
        },

        highlight: function (current) {
            var $steps = $('.stepper__step');
            var $connectors = $('.stepper__connector');

            $steps.each(function (index) {
                var stepNum = index + 1;
                var $step = $(this);

                $step.removeClass('is-active is-completed');

                if (stepNum < current) {
                    $step.addClass('is-completed');
                } else if (stepNum === current) {
                    $step.addClass('is-active');
                }
            });

            $connectors.each(function (index) {
                var $connector = $(this);
                $connector.removeClass('is-completed');

                if (index + 1 < current) {
                    $connector.addClass('is-completed');
                }
            });
        }
    };

    /* =========================================================================
       Table Row Hover Enhancement
       ========================================================================= */
    var TableHover = {
        init: function () {
            $(document).on('mouseenter', '.table-row-hover tbody tr, .table tbody tr', function () {
                $(this).addClass('is-highlighted');
            });

            $(document).on('mouseleave', '.table-row-hover tbody tr, .table tbody tr', function () {
                $(this).removeClass('is-highlighted');
            });

            $(document).on('click', '.table tbody tr[data-href]', function () {
                var href = $(this).data('href');
                if (href) {
                    window.location.href = href;
                }
            });
        }
    };

    /* =========================================================================
       Tabs
       ========================================================================= */
    var Tabs = {
        init: function () {
            $(document).on('click', '.tabs__item, [data-tab]', function (e) {
                e.preventDefault();

                var $tab = $(this);
                var target = $tab.data('tab');
                var $container = $tab.closest('.tabs').parent();

                $tab.siblings('.tabs__item, [data-tab]').removeClass('active');
                $tab.addClass('active');

                if (target) {
                    $container.find('.tab-panel').removeClass('active');
                    $(target).addClass('active');
                }
            });
        }
    };

    /* =========================================================================
       Alert Auto-dismiss
       ========================================================================= */
    var Alerts = {
        init: function () {
            $('.alert[data-auto-dismiss]').each(function () {
                var $alert = $(this);
                var delay = parseInt($alert.data('auto-dismiss'), 10) || 5000;

                setTimeout(function () {
                    $alert.fadeOut(300, function () {
                        $(this).remove();
                    });
                }, delay);
            });

            $(document).on('click', '.alert__close, [data-alert-close]', function () {
                $(this).closest('.alert').fadeOut(300, function () {
                    $(this).remove();
                });
            });
        }
    };

    /* =========================================================================
       Chart Placeholder Bar Animation
       ========================================================================= */
    var ChartPlaceholder = {
        init: function () {
            var $bars = $('.chart-area__bar');

            if (!$bars.length) return;

            $bars.each(function (index) {
                var $bar = $(this);
                var height = $bar.data('height') || (30 + Math.random() * 70);
                $bar.css('height', '0');

                setTimeout(function () {
                    $bar.css('height', height + '%');
                }, 100 + index * 80);
            });
        }
    };

    /* =========================================================================
       Active Sidebar Link
       ========================================================================= */
    var ActiveNav = {
        init: function () {
            var path = window.location.pathname;

            $('.sidebar__link').each(function () {
                var href = $(this).attr('href');
                if (href && path.indexOf(href) === 0 && href !== '/') {
                    $(this).addClass('active');
                }
            });

            $('.public-header__link').each(function () {
                var href = $(this).attr('href');
                if (href === path) {
                    $(this).addClass('active');
                }
            });
        }
    };

    /* =========================================================================
       Initialize All Modules
       ========================================================================= */
    /* Premium click ripple — Student/Staff card language */
    var PremiumRipple = {
        init: function () {
            var selector = '.students-stat, .settings-card, .btn-navy, .students-toolbar__btn, .premium-ripple';
            $(document).on('click', selector, function (e) {
                var $el = $(this);
                if ($el.css('position') === 'static') {
                    $el.css('position', 'relative');
                }
                $el.addClass('premium-ripple');
                var offset = $el.offset();
                var size = Math.max($el.outerWidth(), $el.outerHeight());
                var x = e.pageX - offset.left - size / 2;
                var y = e.pageY - offset.top - size / 2;
                var $wave = $('<span class="premium-ripple__wave"></span>').css({
                    width: size,
                    height: size,
                    left: x,
                    top: y
                });
                $el.append($wave);
                setTimeout(function () {
                    $wave.remove();
                }, 650);
            });
        }
    };

    $(document).ready(function () {
        Sidebar.init();
        Dropdown.init();
        PasswordToggle.init();
        PasswordStrength.init();
        RoleToggle.init();
        CurrencyToggle.init();
        FaqAccordion.init();
        CounterAnimation.init();
        FormFocus.init();
        Modal.init();
        LanguageSwitcher.init();
        ScrollReveal.init();
        LandingAnimations.init();
        RegisterAnimations.init();
        LoginAnimations.init();
        AdminDashboardAnimations.init();
        Stepper.init();
        TableHover.init();
        Tabs.init();
        Alerts.init();
        ChartPlaceholder.init();
        ActiveNav.init();
        PremiumRipple.init();
    });

    /* Expose for external use */
    window.eSchooly = {
        Modal: Modal,
        Sidebar: Sidebar,
        CounterAnimation: CounterAnimation,
        CurrencyToggle: CurrencyToggle,
        LandingAnimations: LandingAnimations,
        RegisterAnimations: RegisterAnimations,
        LoginAnimations: LoginAnimations,
        AdminDashboardAnimations: AdminDashboardAnimations,
        PasswordStrength: PasswordStrength,
        PremiumRipple: PremiumRipple,
        Utils: Utils,
        CONFIG: CONFIG
    };

})(jQuery);
