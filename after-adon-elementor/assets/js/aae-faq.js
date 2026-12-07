(function () {
    'use strict';
    function init(root) {
        if (!root || root.dataset.aaeInitialized === '1') return;
        root.dataset.aaeInitialized = '1';
        var type = root.dataset.type || 'accordion';
        var speed = Math.max(0, parseInt(root.dataset.speed || '300', 10));
        var openIcon = '', closeIcon = '';
        try { openIcon = atob(root.dataset.openIcon || ''); } catch (e) {}
        try { closeIcon = atob(root.dataset.closeIcon || ''); } catch (e) {}
        var items = Array.prototype.slice.call(root.querySelectorAll('.aae-faq-item'));

        function setState(item, open) {
            var button = item.querySelector('.aae-faq-question');
            var panel = item.querySelector('.aae-faq-answer-wrap');
            var icon = item.querySelector('.aae-faq-toggle');
            if (!button || !panel) return;
            item.classList.toggle('is-open', open);
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (icon) icon.innerHTML = open ? (closeIcon || '−') : (openIcon || '+');
            if (open) {
                panel.hidden = false;
                panel.style.maxHeight = '0px';
                panel.style.overflow = 'hidden';
                panel.style.transition = 'max-height ' + speed + 'ms ease';
                requestAnimationFrame(function () {
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                });
                window.setTimeout(function () {
                    if (item.classList.contains('is-open')) {
                        panel.style.maxHeight = 'none';
                        panel.style.overflow = '';
                    }
                }, speed);
            } else {
                panel.style.overflow = 'hidden';
                panel.style.maxHeight = panel.scrollHeight + 'px';
                panel.style.transition = 'max-height ' + speed + 'ms ease';
                requestAnimationFrame(function () { panel.style.maxHeight = '0px'; });
                window.setTimeout(function () {
                    if (!item.classList.contains('is-open')) {
                        panel.hidden = true;
                        panel.style.maxHeight = '';
                        panel.style.overflow = '';
                    }
                }, speed);
            }
        }

        items.forEach(function (item) {
            var button = item.querySelector('.aae-faq-question');
            var panel = item.querySelector('.aae-faq-answer-wrap');
            var opened = item.classList.contains('is-open');
            if (panel) {
                if (opened) { panel.hidden = false; panel.style.maxHeight = 'none'; }
                else { panel.hidden = true; panel.style.maxHeight = ''; }
            }
            if (!button) return;
            button.addEventListener('click', function () {
                var currentlyOpen = item.classList.contains('is-open');
                if (type === 'accordion' && !currentlyOpen) {
                    items.forEach(function (other) { if (other !== item) setState(other, false); });
                }
                setState(item, !currentlyOpen);
            });
        });
    }

    function boot(scope) {
        (scope || document).querySelectorAll('.aae-faq').forEach(init);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { boot(document); });
    else boot(document);
    if (window.jQuery) {
        window.jQuery(window).on('elementor/frontend/init', function () {
            if (window.elementorFrontend && window.elementorFrontend.hooks) {
                window.elementorFrontend.hooks.addAction('frontend/element_ready/aae_faq.default', function ($scope) {
                    boot($scope[0]);
                });
            }
        });
    }
})();
