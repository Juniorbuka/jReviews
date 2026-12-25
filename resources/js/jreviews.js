(function () {
    'use strict';

    function refreshToken(form) {
        var tokenUrl = form.getAttribute('data-jreviews-token-url');
        var tokenInput = form.querySelector('input[name="_jreviews_token"]');
        if (!tokenUrl || !tokenInput) return;

        fetch(tokenUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (data && data.token) {
                    tokenInput.value = data.token;
                }
            })
            .catch(function () {});
    }

    function showStatus(form, text, isError) {
        var box = form.querySelector('[data-jreviews-status]');
        if (!box) return;
        box.textContent = text;
        box.hidden = false;
        box.classList.remove('is-success', 'is-error');
        box.classList.add(isError ? 'is-error' : 'is-success');
    }

    function initForm(form) {
        if (form.getAttribute('data-jreviews-init') === '1') return;
        form.setAttribute('data-jreviews-init', '1');

        // Refresh signed token on load so full-page cached forms always submit cleanly.
        refreshToken(form);

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data && result.data.ok) {
                        showStatus(form, result.data.message || 'OK', false);
                        form.reset();
                        var tokenInput = form.querySelector('input[name="_jreviews_token"]');
                        if (tokenInput && result.data.next_token) {
                            tokenInput.value = result.data.next_token;
                        }
                        form.dispatchEvent(new CustomEvent('jreviews:submitted', { detail: result.data }));
                    } else {
                        var msg = (result.data && result.data.message) ? result.data.message : 'Submission error.';
                        showStatus(form, msg, true);
                    }
                })
                .catch(function () {
                    showStatus(form, 'Network error. Please try again.', true);
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                });
        });
    }

    function boot() {
        document.querySelectorAll('[data-jreviews-form]').forEach(initForm);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
