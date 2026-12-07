(function () {
    'use strict';

    function initTextarea(el) {
        if (el.dataset.aaeResizeReady === '1') return;
        el.dataset.aaeResizeReady = '1';

        function fitHeight() {
            if (el.dataset.userResized === '1') return;
            el.style.height = 'auto';
            el.style.height = Math.max(el.scrollHeight, parseFloat(getComputedStyle(el).minHeight) || 0) + 'px';
        }

        // Detect a drag on the native resize grip before the browser changes dimensions.
        el.addEventListener('pointerdown', function (event) {
            var rect = el.getBoundingClientRect();
            var nearBottom = event.clientY >= rect.bottom - 24;
            var nearSide = event.clientX <= rect.left + 24 || event.clientX >= rect.right - 24;
            if (nearBottom && nearSide && el.dataset.customizingDimensions === 'yes') {
                el.dataset.userResized = '1';
            }
        });

        fitHeight();
        el.addEventListener('input', function () {
            if (el.dataset.userResized !== '1') {
                el.style.height = 'auto';
                el.style.height = Math.max(el.scrollHeight, parseFloat(getComputedStyle(el).minHeight) || 0) + 'px';
            }
        });
    }

    function validMobile(value, format) {
        var patterns = {
            plus98: /^\+989\d{9}$/,
            zero: /^09\d{9}$/,
            nozero: /^9\d{9}$/
        };
        if (!value) return true;
        if (format === 'all') return patterns.plus98.test(value) || patterns.zero.test(value) || patterns.nozero.test(value);
        return patterns[format] ? patterns[format].test(value) : false;
    }

    function validate(el) {
        var value = (el.value || '').trim();
        var valid = true;
        if (value !== '') {
            if (el.classList.contains('aae-after-form-email')) {
                valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
            } else if (el.classList.contains('aae-after-form-mobile')) {
                valid = validMobile(value, el.getAttribute('data-mobile-format') || 'all');
            }
        }
        el.classList.toggle('aae-input-invalid', !valid);
        el.setAttribute('aria-invalid', valid ? 'false' : 'true');
        return valid;
    }

    function init(scope) {
        scope = scope || document;

        scope.querySelectorAll('.aae-after-form-textarea').forEach(initTextarea);

        scope.querySelectorAll('.aae-secret-toggle').forEach(function (button) {
            if (button.dataset.aaeEyeReady === '1') return;
            button.dataset.aaeEyeReady = '1';
            button.addEventListener('click', function () {
                var input = button.parentElement.querySelector('.aae-after-form-secret');
                if (!input) return;
                var reveal = input.type === 'password';
                input.type = reveal ? 'text' : 'password';
                button.classList.toggle('is-visible', reveal);
                button.setAttribute('aria-pressed', reveal ? 'true' : 'false');
                button.setAttribute('aria-label', reveal ? 'مخفی کردن متن' : 'نمایش متن');
            });
        });

        scope.querySelectorAll('.aae-after-form-number').forEach(function (input) {
            if (input.dataset.aaeNumberReady === '1') return;
            input.dataset.aaeNumberReady = '1';
            input.addEventListener('keydown', function (event) {
                if (['e', 'E', '+', '-', '.', ','].indexOf(event.key) !== -1) event.preventDefault();
            });
            input.addEventListener('input', function () {
                if (input.value !== '' && Number(input.value) < 0) input.value = '0';
                if (input.value !== '' && !/^\d+$/.test(input.value)) input.value = input.value.replace(/[^\d]/g, '');
            });
        });

        scope.querySelectorAll('.aae-after-form-email, .aae-after-form-mobile').forEach(function (input) {
            if (input.dataset.aaeValidationReady === '1') return;
            input.dataset.aaeValidationReady = '1';
            input.addEventListener('input', function () { validate(input); });
            input.addEventListener('blur', function () { validate(input); });
            input.addEventListener('change', function () { validate(input); });
        });
    }

    function boot(scope) { init(scope || document); }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { boot(document); });
    } else {
        boot(document);
    }

    if (window.jQuery) {
        window.jQuery(window).on('elementor/frontend/init', function () {
            if (window.elementorFrontend && window.elementorFrontend.hooks) {
                ['after_form_text_box', 'aae_after_form_text_box', 'aae_checkbox'].forEach(function (name) {
                    window.elementorFrontend.hooks.addAction('frontend/element_ready/' + name + '.default', function ($scope) {
                        boot($scope && $scope[0] ? $scope[0] : document);
                    });
                });
            }
        });
    }
})();
