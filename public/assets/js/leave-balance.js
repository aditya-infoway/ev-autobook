(() => {
    const form = document.getElementById('lb-filters');
    const trigger = $('#lb-range');
    const format = 'YYYY-MM-DD';
    const {from, to} = form.elements;
    const min = moment(trigger.attr('data-min'), format);
    const max = moment(trigger.attr('data-max'), format);
    const start = moment(from.value, format);
    const end = moment(to.value, format);
    const today = moment().startOf('day');
    const ranges = {'Full year': [min, max]};
    if (today.isBetween(min, max, 'day', '[]')) {
        ranges['Year to date'] = [min, today];
        ranges['This month'] = [today.clone().startOf('month'), today.clone().endOf('month')];
        ranges['Last 30 days'] = [today.clone().subtract(29, 'days'), today];
    }

    const results = document.getElementById('lb-results');
    const error = document.getElementById('lb-error');
    let current;

    function syncFilters(url) {
        const params = url.searchParams;
        for (const field of form.querySelectorAll('[name]')) {
            field.value = params.get(field.name) || '';
        }
        $(form).find('select').trigger('change.select2');
        from.value ||= min.format(format);
        to.value ||= max.format(format);
        picker.setStartDate(moment(from.value, format));
        picker.setEndDate(moment(to.value, format));
        trigger.find('span').text(picker.startDate.format('DD MMM YYYY') + ' – ' + picker.endDate.format('DD MMM YYYY'));
    }

    async function refresh(url, push = true) {
        current?.abort();
        const request = new AbortController();
        current = request;
        results.setAttribute('aria-busy', 'true');
        error.hidden = true;
        try {
            const response = await fetch(url, {
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html'},
                signal: request.signal,
                cache: 'no-store'
            });
            if (!response.ok || response.redirected) throw new Error('Report unavailable');
            const fragment = document.createElement('template');
            fragment.innerHTML = await response.text();
            if (request !== current) return;
            if (!fragment.content.querySelector('.lb-tools')) throw new Error('Invalid report');
            results.replaceChildren(fragment.content);
            if (push && url.href !== location.href) history.pushState(null, '', url);
            syncFilters(url);
            if (url.searchParams.has('page')) results.scrollIntoView({block: 'start'});
        } catch (err) {
            if (request !== current) return;
            syncFilters(new URL(location.href));
            error.textContent = 'Report could not be refreshed. Previous results are still shown. Please retry or sign in again.';
            error.hidden = false;
        } finally {
            if (request === current) results.setAttribute('aria-busy', 'false');
        }
    }

    results.addEventListener('change', event => {
        if (event.target.id === 'lb-size') form.requestSubmit();
    });

    form.addEventListener('submit', event => {
        event.preventDefault();
        const url = new URL(form.action);
        url.searchParams.set('per_page', document.getElementById('lb-size').value);
        for (const [name, value] of new FormData(form)) {
            if (value !== '') url.searchParams.set(name, value);
        }
        refresh(url);
    });
    document.querySelector('.lb-sheet').addEventListener('click', event => {
        const link = event.target.closest('a[href]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin || url.pathname !== new URL(form.action).pathname) return;
        event.preventDefault();
        refresh(url);
    });
    window.addEventListener('popstate', () => refresh(new URL(location.href), false));

    trigger.daterangepicker({
        startDate: start, endDate: end, minDate: min, maxDate: max,
        opens: 'left', autoUpdateInput: false, alwaysShowCalendars: true,
        linkedCalendars: false, showDropdowns: true,
        ranges,
        locale: { format: 'DD MMM YYYY', firstDay: 1, applyLabel: 'Apply dates' }
    });
    const picker = trigger.data('daterangepicker');
    picker.container.addClass('lb-calendar');
    // Native buttons already emit click on Enter and Space.
    trigger.off('keydown.daterangepicker')
        .on('show.daterangepicker', () => trigger.attr('aria-expanded', 'true'))
        .on('hide.daterangepicker', () => trigger.attr('aria-expanded', 'false'))
        .on('apply.daterangepicker', (_, range) => {
            from.value = range.startDate.format(format);
            to.value = range.endDate.format(format);
            form.requestSubmit();
        });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && picker.isShowing) {
            picker.clickCancel();
            trigger.trigger('focus');
        }
    });
})();
