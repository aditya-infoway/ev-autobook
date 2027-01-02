$(function () {
    const form = document.querySelector('.day-filters');
    const results = document.getElementById('dayResults');
    const error = document.getElementById('dayError');
    const button = form.querySelector('[type=submit]');
    const reset = document.getElementById('dayReset');
    const download = document.getElementById('dayExport');
    const employee = $('#day-employee');
    const original = button.innerHTML;

    async function search(url) {
        if (button.disabled) return;
        button.disabled = reset.disabled = true;
        employee.prop('disabled', true);
        download.classList.add('disabled');
        download.setAttribute('aria-disabled','true');
        download.removeAttribute('href');
        results.replaceChildren();
        button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';
        results.setAttribute('aria-busy','true');
        error.hidden = true;
        try {
            const response = await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest',Accept:'application/json'}});
            if (!response.ok || response.redirected || !response.headers.get('content-type')?.includes('text/html')) {
                throw Error('Could not refresh attendance. Check your session and filters.');
            }
            results.innerHTML = await response.text();
            form.querySelector('.day-range span').textContent = results.querySelector('[data-range]').dataset.range;
            history.replaceState(null,'',url);
            url.searchParams.set('export','1');
            if (results.querySelector('.day-card')) {
                download.href = url;
                download.classList.remove('disabled');
                download.removeAttribute('aria-disabled');
            }
        } catch (err) {
            error.textContent = err.message;
            error.hidden = false;
        } finally {
            employee.prop('disabled', false);
            button.disabled = reset.disabled = false;
            button.innerHTML = original;
            results.removeAttribute('aria-busy');
        }
    }
    reset.addEventListener('click', () => {
        for (const field of form.querySelectorAll('select')) {
            $(field).val(field.name === 'month' ? form.dataset.month : '').trigger('change.select2');
        }
        search(new URL(form.action));
    });
    employee.on('change', () => form.requestSubmit());
    form.addEventListener('submit',event=>{
        event.preventDefault();
        const url = new URL(form.action);
        url.search = new URLSearchParams(new FormData(form));
        search(url);
    });
    results.addEventListener('click',event=>{
        const punch = event.target.closest('[data-punch]');
        if (punch) {
            punch.dataset.count ??= punch.textContent;
            punch.textContent = punch.textContent === punch.dataset.punch ? punch.dataset.count : punch.dataset.punch;
        }
    });
});
