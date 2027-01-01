(() => {
    const menu = document.querySelector('#sidebar-menu > ul');
    if (!menu || !window.Capacitor?.nativePromise) return;
    const native = (action, args = {}) => window.Capacitor.nativePromise('EmployeeLocation', action, args);
    async function get(path) {
        const response = await fetch('/employee/mobile-tracking/' + path, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', cache: 'no-store'
        });
        if (response.redirected || [401,419].includes(response.status)) {
            throw Error('Session expired. Close this screen and sign in again.');
        }
        if (response.status === 403) throw Error('Check your HR access and selected company.');
        if (response.status === 429) throw Error('Too many requests. Retry in one minute.');
        if (!response.ok) throw Error('Request failed (' + response.status + '). Tap refresh to retry.');
        return response.json();
    }
    function item(icon, title, action) {
        const row = document.createElement('li');
        row.innerHTML = '<a href="#"><i class="ti ti-' + icon + ' fs-16 me-2"></i><span></span></a>';
        row.querySelector('span').textContent = title;
        row.firstElementChild.onclick = e => { e.preventDefault(); action(); };
        menu.firstElementChild.after(row);
        return row.querySelector('span');
    }
    const sharing = document.createElement('button');
    sharing.id = 'ev-share';
    sharing.type = 'button';
    sharing.innerHTML = '<svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
    (document.querySelector('.header') || document.body).append(sharing);
    sharing.addEventListener('click', async () => {
        try {
            if ((await native('state')).active) await native('stop');
            else {
                const {shift} = await get('status');
                if (!shift) return alert('Check in for work before sharing your location.');
                await native('start', {shift});
            }
            setTimeout(sync, 600);
        } catch (e) { alert(e.message); }
    });
    async function sync() {
        const active = (await native('state')).active;
        sharing.title = active ? 'Stop location sharing' : 'Share my location';
        sharing.setAttribute('aria-label', sharing.title);
        sharing.setAttribute('aria-pressed', String(active));
    }
    async function post(path) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!token) throw Error('Session unavailable.');
        const response = await fetch('/employee/mobile-tracking/'+path,{
            method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':token}
        });
        if (!response.ok || response.redirected) throw Error('Could not request location.');
        return response.json();
    }
    async function checkRequests() {
        if (document.hidden) return;
        try {
            if ((await post('reminders')).requested) await native('reminder');
        } catch (error) { console.warn('Location request unavailable', error.message); }
    }
    checkRequests();
    document.addEventListener('visibilitychange',checkRequests);
    setInterval(checkRequests,60000);
    const addresses = new Map();
    async function address(point) {
        const lat = Number(point.latitude), lng = Number(point.longitude);
        const key = lat.toFixed(4)+'/'+lng.toFixed(4);
        if (addresses.has(key)) return addresses.get(key);
        const result = await native('address',{lat,lng});
        if (!result.name) throw Error();
        addresses.set(key,result.name);
        return result.name;
    }
    sync();
    window.addEventListener('focus', sync);
    setInterval(() => { if (!document.hidden) sync(); }, 10000);
    document.addEventListener('click', e => {
        if (e.target.closest('a[href*="logout"],form[action*="logout"]')) native('stop');
    }, true);
    if (menu.querySelector('a[href$="/employee/hr/dashboard"]')) {
        item('map-pin', 'Employee Tracking', open);
    }

    async function open() {
        const panel = document.createElement('dialog');
        panel.id = 'ev-track';
        panel.innerHTML = '<header><strong>Employee Tracking</strong><button aria-label="Close">×</button></header>'+
            '<section><label for="ev-person">Select employee</label><select id="ev-person" class="form-select"><option value="">Choose name or code</option></select>'+
            '<div class="ev-line"><span role="status"></span><button aria-label="Refresh"><i class="ti ti-refresh"></i></button></div>'+
            '<article hidden><div class="ev-pair"><div>Location<b aria-live="polite"></b></div></div>'+
            '<p></p><div id="ev-map"></div><small>Map tiles by OpenStreetMap</small>'+
            '<h5>Location history · 30 days</h5><div class="ev-list"></div></article></section>';
        document.body.append(panel);
        panel.showModal();
        const find = s => panel.querySelector(s);
        const select = find('select'), status = find('[role=status]'), article = find('article');
        let map, marker, version = 0;
        const timer = setInterval(refresh, 1800000);
        const resume = () => { if (!document.hidden) refresh(); };
        document.addEventListener('visibilitychange', resume);
        find('header button').onclick = () => panel.close();
        panel.onclose = () => {
            version++;
            clearInterval(timer);
            document.removeEventListener('visibilitychange', resume);
            map?.remove();
            if (select.classList.contains('select2-hidden-accessible')) window.jQuery(select).select2('destroy');
            panel.remove();
        };
        find('.ev-line button').onclick = refresh;
        let addressVersion = 0;
        function show(point, index) {
            const coords = [Number(point.latitude), Number(point.longitude)];
            const requested = ++addressVersion;
            const label = find('.ev-pair b');
            label.textContent = 'Finding address…';
            const row = find('.ev-list').children[index];
            address(point).then(name => {
                row.textContent = point.captured_at+' · '+name;
                if (requested === addressVersion) label.textContent = name;
            }).catch(() => {
                if (requested === addressVersion) label.textContent = 'Address unavailable · See map pin';
            });
            find('p').textContent = (index ? 'Selected' : 'Last reported')+' · '+point.captured_at+' · ±'+Math.round(point.accuracy)+' m';
            if (!map) {
                map = L.map(find('#ev-map'));
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).on('tileerror', () => find('small').textContent = 'Map unavailable. Coordinates are shown above.').addTo(map);
                marker = L.marker(coords, {icon:L.divIcon({className:'ev-pin',iconSize:[22,22]})}).addTo(map);
            }
            map.invalidateSize().setView(coords, 15);
            marker.setLatLng(coords);
            find('section').scrollTop = 0;
        }
        function selected() {
            const id = select.value;
            refresh();
            if (id) post('remind/'+id).catch(() => {
                if (select.value===id) status.textContent = 'Unable to send location request.';
            });
        }
        async function refresh() {
            const current = ++version;
            article.hidden = true;
            select.disabled = select.options.length === 1;
            status.innerHTML = '<i class="spinner-border spinner-border-sm"></i>';
            try {
                if (select.options.length === 1) {
                    const staff = await get('employees');
                    if (version !== current) return;
                    select.disabled = !staff.length;
                    staff.forEach(e => select.add(new Option(e.name+' · '+(e.code || e.id), e.id)));
                    if (staff.length && window.jQuery?.fn.select2) {
                        window.jQuery(select).select2({width:'100%',dropdownParent:window.jQuery(panel)}).on('change',selected);
                    } else select.onchange = selected;
                }
                if (!select.value) {
                    status.textContent = select.options.length > 1 ? 'Choose an employee to see their last location.' : 'No active employees.';
                    return;
                }
                const points = await get('history/'+select.value);
                if (version !== current) return;
                status.textContent = points.length ? 'Updates every 30 min while sharing' : 'No locations shared in the last 30 days.';
                if (!points.length) return;
                article.hidden = false;
                find('.ev-list').replaceChildren(...points.map((p,i) => {
                    const row = document.createElement('button');
                    row.textContent = p.captured_at+' · View location';
                    row.onclick = () => show(p,i);
                    return row;
                }));
                show(points[0],0);
            } catch (e) {
                if (version === current) status.textContent = e instanceof TypeError ? 'Cannot connect. Check Wi-Fi and tap refresh.' : e.message;
            }
        }
        refresh();
    }
})();