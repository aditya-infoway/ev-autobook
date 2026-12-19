<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @hasSection('title')
        EV AUTOBOOK - @yield('title')
        @else
        EV AUTOBOOK
        @endif
    </title>

    {{-- CSRF meta for AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- theme script (kept as you had it) --}}
    <script src="{{ asset('assets/js/theme-script.js') }}"></script>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png') }}">

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />


</head>

<style>
    .toast {
        opacity: 0.9 !important;
    }

    .toast-success {
        background-color: rgba(0, 51, 153) !important;
    }
</style>
<style>
    /* Match your theme's pagination style */
    #dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.75rem;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        color: #6c757d;
        background-color: #fff;
        border-radius: 0.25rem;
        font-size: 0.875rem;
    }

    #dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }

    #dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
        background-color: #e9ecef;
        border-color: #dee2e6;
    }

    #dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        color: #6c757d;
        opacity: 0.65;
        cursor: not-allowed;
    }

    /* Proper border for select2 dropdown */
    .select2-container .select2-selection--single {
        border: 1px solid #333;
        /* main border */
        border-radius: 6px;
        /* rounded corners */
        height: 38px;
        /* match Bootstrap input height */
        display: flex;
        align-items: center;
    }

    /* optional: keep text vertically centered */
    .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 10px !important;
    }

    /* focus (when opened or selected) */
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #0d6efd;
        /* blue focus like Bootstrap */
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    /* fix arrow alignment */
    .select2-selection__arrow {
        height: 36px !important;
    }

    .verticalAlignTop {
        vertical-align: top !important;
    }

    .section-title {
        color: #003399;
        font-weight: 700;
        border-bottom: 2px solid #003399;
    }

    .readonly-select .select2-selection {
        background-color: #e9ecef !important;
        pointer-events: none !important;
    }

    .module-toggle {
        position: relative;
        display: inline-grid;
        grid-template-columns: repeat(3, 1fr);
        align-items: center;
        background: #f2f4f7;
        border-radius: 30px;
        padding: 4px;
        width: 260px;
        height: 40px;
        font-size: 14px;
    }

    .module-toggle input {
        display: none;
    }

    .module-toggle label {
        position: relative;
        z-index: 2;
        text-align: center;
        cursor: pointer;
        font-weight: 500;
        color: #667085;
        user-select: none;
    }

    .module-toggle .toggle-bg {
        position: absolute;
        top: 4px;
        left: 4px;
        width: calc(33.333% - 4px);
        height: calc(100% - 8px);
        background: #003399;
        border-radius: 30px;
        transition: transform 0.3s ease;
        z-index: 1;
    }

    /* Slider Movement */
    #mod_sales:checked~.toggle-bg {
        transform: translateX(100%);
    }

    #mod_workshop:checked~.toggle-bg {
        transform: translateX(200%);
    }

    /* Active text color */
    #mod_all:checked~label[for="mod_all"],
    #mod_sales:checked~label[for="mod_sales"],
    #mod_workshop:checked~label[for="mod_workshop"] {
        color: #fff;
    }

    .account-image-preview-wrapper {
        position: relative;
        width: 100%;
        height: 120px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #ddd;
    }

    .account-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .account-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: 0.3s;
    }

    .account-image-preview-wrapper:hover .account-image-overlay {
        opacity: 1;
    }
    .wrap-250 {
        max-width: 250px;
        width: 250px;
        display: block;
        white-space: normal;
        overflow-wrap: break-word;
    }
    .offcanvas-btn-close {
        filter: invert(1);
        opacity: 1;
    }
    /* Fixed width offcanvas (content ke hisab se width change nahi hogi) */
    .offcanvas.offcanvas-fixed {
        width: var(--oc-width, 800px) !important;
        max-width: 100% !important;
    }

    .offcanvas.offcanvas-fixed .offcanvas-body {
        overflow-x: hidden;
    }

    .offcanvas.offcanvas-fixed .row > [class*="col-"] {
        min-width: 0;
    }

    .offcanvas.offcanvas-fixed .input-group {
        flex-wrap: nowrap;
    }

    .offcanvas.offcanvas-fixed .input-group .form-control {
        min-width: 0;
    }
</style>

<body>
    <div id="global-loader">
        <div class="loader-wrapper">
            <div class="loader-circle"></div>
            <img src="{{ asset('assets/img/favicon.png') }}" alt="Loading..." class="loader-image">
        </div>
    </div>

    <div class="main-wrapper">
        @if(session('app_mode') === 'workshop')
        @include('partials.workshop_header')
        @else
        @include('partials.header')
        @endif

        @yield('content')
    </div>

    {{-- Host URL variable (optional) --}}
    <script>
        var hostUrl = "{{ asset('assets/') }}";
    </script>

    {{-- jQuery (MUST be first for jQuery plugins) --}}
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" data-cfasync="false"></script>

    {{-- Bootstrap & dependent libs --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/feather.min.js') }}" data-cfasync="false"></script>

    {{-- DataTables / Moment / Datepicker --}}
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/moment.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}" data-cfasync="false"></script>

    {{-- Select2 --}}
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}" data-cfasync="false"></script>

    {{-- Other plugins --}}
    <script src="{{ asset('assets/plugins/quill/quill.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/@simonwep/pickr/pickr.es5.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/js/theme-colorpicker.js') }}" data-cfasync="false"></script>

    <script src="{{ asset('assets/plugins/apexchart/apexcharts.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/apexchart/chart-data.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/chartjs/chart.min.js') }}" data-cfasync="false"></script>
    <script src="{{ asset('assets/plugins/chartjs/chart-data.js') }}" data-cfasync="false"></script>

    <!-- Chart JS -->
    <script src="{{ asset('assets/plugins/c3-chart/d3.v5.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/c3-chart/c3.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/c3-chart/chart-data.js') }}"></script>

    <!-- Color Picker JS -->
    <script src="{{ asset('assets/plugins/%40simonwep/pickr/pickr.es5.min.js') }}"></script>

    {{-- Flatpickr (JS) - after jQuery so we can init safely --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    {{-- jQuery Validate (MUST be after jQuery) --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>

    {{-- Your theme / custom JS --}}
    <script src="{{ asset('assets/js/script.js') }}" data-cfasync="false"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    {{-- Initialize small common things after all libs are loaded --}}
    <script>
        // initialize flatpickr for any .datepicker present
        if (typeof flatpickr !== 'undefined') {
            flatpickr(".datepicker", {
                dateFormat: "d-m-Y",
                allowInput: true,
                clickOpens: true
            });

            // Initialize Flatpickr for the time input
            flatpickr(".flatpickr-time", {
                enableTime: true,
                allowInput: true,
                noCalendar: true,
                dateFormat: "h:i K", // 12-hour format with AM/PM
            });
        }

        document.querySelectorAll('input[name="displayType"]').forEach(el => {
            el.addEventListener('change', function() {

                fetch("{{ url('/switch-mode') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            mode: this.value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        window.location.href = data.redirect;
                    });
            });
        });

        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };

        function getFinancialYearRange() {

            const today = moment();
            let start, end;

            // Agar month April (4) se bada ya equal hai
            if (today.month() >= 3) { // month index starts from 0
                start = moment([today.year(), 3, 1]); // 01-Apr-currentYear
                end = moment([today.year() + 1, 2, 31]); // 31-Mar-nextYear
            } else {
                start = moment([today.year() - 1, 3, 1]); // 01-Apr-lastYear
                end = moment([today.year(), 2, 31]); // 31-Mar-currentYear
            }

            return {
                start,
                end
            };
        }

        function indian(num) {
            num = parseFloat(num).toFixed(2); // 2 decimal fix
            let parts = num.split('.');
            let intPart = parts[0];
            let decPart = parts[1];

            let last3 = intPart.slice(-3);
            let rest = intPart.slice(0, -3);

            if (rest !== '') {
                rest = rest.replace(/\B(?=(\d{2})+(?!\d))/g, ",");
                return rest + ',' + last3 + '.' + decPart;
            } else {
                return last3 + '.' + decPart;
            }
        }

        // Show only a few page-number buttons then ellipses (e.g. 1 2 3 ... N)
        // Increase/decrease this number to show more/less numeric buttons
        $.fn.DataTable.ext.pager.numbers_length = 5; // try 3 for "1 2 3 ... 20"

        // call this inside $(function(){ ... })
        (function enableGlobalSelect2() {

            // init a single select element with smart options
            function initSelect($select) {
                if (!$select || !$select.length) return;

                if ($select.hasClass('select2-hidden-accessible')) {
                    try { $select.select2('destroy'); } catch (e) { /* ignore */ }
                }

                // ✅ ab modal AND offcanvas dono check honge
                let $container = $select.closest('.modal, .offcanvas');
                let dropdownParent = $container.length ? $container : $(document.body);

                $select.select2({
                    placeholder: $select.attr('data-placeholder') || 'Select',
                    allowClear: $select.data('allow-clear') === true || $select.data('allow-clear') === 'true',
                    width: '100%',
                    dropdownParent: dropdownParent,
                    selectOnClose: $select.data('select-on-close') === true || $select.data('select-on-close') === 'true',
                    tags: $select.data('tags') === true || $select.data('tags') === 'true',
                });

                if ($container.length && $select.data('autofocus')) {
                    $container.on('shown.bs.modal.once shown.bs.offcanvas.once', function () {
                        $select.select2('open');
                    });
                }
            }

            // Init all selects with class "select2" present on page now
            $('select.select2').each(function(){
                initSelect($(this));
            });

            // Re-init selects added later (delegation): observe DOM and init new select2 elements
            // Using MutationObserver for robustness
            const observer = new MutationObserver(function(mutationsList) {
                for (const mutation of mutationsList) {
                    if (mutation.type !== 'childList') continue;
                    mutation.addedNodes.forEach(node => {
                        if (!(node instanceof HTMLElement)) return;
                        // find any select.select2 inside node
                        const $newSelects = $(node).find('select.select2');
                        if ($(node).is('select.select2')) $newSelects.push(node);
                        $newSelects.each(function() { initSelect($(this)); });
                    });
                }
            });

            observer.observe(document.body, { childList: true, subtree: true });

            // Prevent Enter from submitting form when user is typing in Select2 search field.z
            // Instead, pick the highlighted option.
            $(document).on('keydown', '.select2-search__field', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault(); // stop form submit
                    const $highlight = $('.select2-results__option--highlighted');
                    if ($highlight.length) {
                        // Trigger the same event Select2 listens for to select option
                        $highlight.trigger('mouseup');
                    } else {
                        // If dropdown has only 1 result, select it
                        const $results = $(this).closest('body').find('.select2-results__option');
                        if ($results.length === 1) $results.trigger('mouseup');
                    }
                }
            });

            // Modal open par re-init (existing)
            $(document).on('shown.bs.modal', '.modal', function() {
                $(this).find('select.select2').each(function() {
                    initSelect($(this));
                });
            });

            // ✅ Offcanvas open par bhi re-init
            $(document).on('shown.bs.offcanvas', '.offcanvas', function() {
                $(this).find('select.select2').each(function() {
                    initSelect($(this));
                });
            });

        })();

        // Offcanvas open helper
        function showOffcanvas(id) {
            bootstrap.Offcanvas.getOrCreateInstance(document.getElementById(id)).show();
        }

        // Offcanvas close helper
        function hideOffcanvas(id) {
            bootstrap.Offcanvas.getOrCreateInstance(document.getElementById(id)).hide();
        }

        function switchOffcanvas(fromId, toId) {
            const fromEl = document.getElementById(fromId);
            fromEl.addEventListener('hidden.bs.offcanvas', function () {
                showOffcanvas(toId);
            }, { once: true });
            hideOffcanvas(fromId);
        }

        function reportExport(url, method, dateFields, searchText, extra) {
            const fieldKey = $('#searchField').val();
            const params = {
                export: 1,
                searchField: fieldKey,
                'search[value]': searchText || ''
            };
        
            const val = $('#searchValue').val();
            if ((dateFields || []).includes(fieldKey)) {
                if (val && val.includes(' - ')) {
                    const parts = val.split(' - ');
                    params.dateFrom = parts[0];
                    params.dateTo   = parts[1];
                }
            } else {
                params.searchValue = val || '';
            }
        
            Object.assign(params, extra || {});
        
            if (window.toastr) toastr.info('Preparing your Excel file. The download will start shortly...');
        
            if ((method || 'GET').toUpperCase() === 'POST') {
                const $f = $('<form>', { method: 'POST', action: url }).css('display', 'none');
                $f.append($('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }));
                $.each(params, function (k, v) {
                    if (v !== undefined && v !== null) {
                        $f.append($('<input>', { type: 'hidden', name: k, value: v }));
                    }
                });
                $('body').append($f);
                $f[0].submit();
                setTimeout(function () { $f.remove(); }, 2000);
            } else {
                window.location.href = url + (url.indexOf('?') > -1 ? '&' : '?') + $.param(params);
            }
        }

        function updateClock() {
            const now = new Date();

            // ---------- TIME ----------
            let hours = now.getHours();
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12;
            hours = hours.toString().padStart(2, '0');

            // ---------- DATE (MM-DD-YYYY) ----------
            const month = (now.getMonth() + 1).toString().padStart(2, '0'); // months are 0-based
            const day = now.getDate().toString().padStart(2, '0');
            const year = now.getFullYear();

            const dateString = `${day}-${month}-${year}`; // 12-11-2025

            // ---------- UPDATE DOM ----------
            const dateLabel = document.getElementById('headerDateSpan');
            const timeLabel = document.getElementById('headerTimeSpan');

            // Remove existing text nodes (but keep icons)
            dateLabel.childNodes.forEach(node => {
                if (node.nodeType === Node.TEXT_NODE) node.remove();
            });
            timeLabel.childNodes.forEach(node => {
                if (node.nodeType === Node.TEXT_NODE) node.remove();
            });

            // Append fresh text
            dateLabel.append(` ${dateString}`);
            timeLabel.append(` ${hours}:${minutes} ${ampm}`);
        }

        // Update every 10 seconds
        setInterval(updateClock, 10000);
        updateClock();

        function formatOptionPayment(option) {
            if (!option.id) return option.text;

            const $el = $(option.element);
            const leftText  = $el.attr('data-left')  || option.text;
            const rightText = $el.attr('data-right') || '';

            return $(
                `<div style="display:flex; justify-content:space-between; gap:8px;">
                    <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:70%;">${leftText}</span>
                    <small style="margin-left:auto; white-space:nowrap;">${rightText}</small>
                </div>
            `
            );
        }

        function formatSelectionPayment(option) {
            if (!option.id) return option.text;
            const $el = $(option.element);
            return $el.attr('data-left') || option.text;
        }

    </script>

    {{-- finally insert child-page scripts pushed with @push('scripts') --}}
    @stack('scripts')

</body>

</html>