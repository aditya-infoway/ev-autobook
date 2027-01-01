@extends('employee.layouts.app')
@section('title', 'Attendance Day')

@section('content')
    <style>
        .live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 2px 8px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: .5px;
            border-radius: 6px;
            background: #ecfdf5;
            color: #059669;
            font-variant-numeric: tabular-nums;
            border: 0;
        }

        .live::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, .6);
            animation: livePulse 1.4s ease-out infinite;
        }

        @keyframes livePulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, .55);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Photo fullscreen viewer */
        #photoView {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #photoView.open {
            display: flex;
        }

        #photoView img {
            max-width: min(92vw, 560px);
            max-height: 80vh;
            border-radius: 12px;
            cursor: zoom-out;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .5);
        }

        #photoView button {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #000;
            font-size: 24px;
            line-height: 1;
        }

        .view-photo {
            cursor: pointer;
        }

        .att-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 2px solid #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .15);
        }

        .att-avatar-initial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            flex-shrink: 0;
            background: linear-gradient(135deg, #dc3545, #bb2d3b);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
        }

        /* Bulk modal */
        #bulkModal .modal-content {
            border-radius: 12px;
            overflow: hidden;
        }

        #bulkModal .modal-header {
            background: linear-gradient(90deg, #003399, #1d4ed8);
            color: #fff;
            border-bottom: 0;
        }

        #bulkModal .modal-header h4 {
            color: #fff;
        }

        #bulkModal .modal-body {
            padding: 20px;
            min-height: 400px;
        }

        #bulkModal .modal-footer {
            flex-direction: row;
            justify-content: flex-end;
            gap: 10px;
            padding: 12px 14px 16px;
        }

        #bulkModal .select2-results__option[aria-selected]::before {
            content: "☐";
            margin-right: 8px;
        }

        #bulkModal .select2-results__option[aria-selected="true"]::before {
            content: "☑";
        }

        /* Mobile */
        @media (max-width: 767px) {
            .page-header {
                flex-direction: column;
                align-items: stretch !important;
                gap: 10px;
            }

            #dateGroup {
                width: 100% !important;
            }

            #filterDate {
                width: 100% !important;
            }

            .btn-bulk {
                flex: 1;
            }

            .table-responsive {
                padding: 0;
            }

            #bulkModal .modal-dialog {
                margin: 10px;
            }

            #bulkModal .modal-body {
                padding: 14px;
            }

            #bulkModal .modal-footer {
                flex-direction: column-reverse;
                padding: 12px 14px 16px;
            }

            #bulkModal .modal-footer .btn {
                width: 100%;
            }

            #bulkModal .row>[class*="col-"] {
                width: 100%;
            }
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Attendance Day</div>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <div class="input-group" id="dateGroup" style="width:180px;">
                        <input type="text" class="form-control datepicker" id="filterDate" placeholder="Select Date"
                            autocomplete="off" value="{{ today()->format('d-m-Y') }}">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <button type="button" class="btn btn-success btn-bulk" data-type="checkIn">
                        <i class="ti ti-login me-1"></i> Check In
                    </button>
                    <button type="button" class="btn btn-danger btn-bulk" data-type="checkOut">
                        <i class="ti ti-logout me-1"></i> Check Out
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div id="tableError" class="alert alert-danger m-2 d-none">Could not load attendance. Refresh the page.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="attendanceTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employee ID</th>
                                    <th>Employee Name</th>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Duration</th>
                                    <th class="text-center">Check In Photo</th>
                                    <th class="text-center">Check Out Photo</th>
                                    <th class="text-center">Check In Location</th>
                                    <th class="text-center">Check Out Location</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bulk check-in/out modal --}}
    <div class="modal fade" id="bulkModal" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="bulkTitle" class="mb-0"></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="bulkError" class="alert alert-danger py-2 d-none"></div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date</label>
                            <div class="input-group" style="width:180px;">
                                <input type="text" class="form-control datepicker" id="bulkDate"
                                    placeholder="Select Date" autocomplete="off">
                                <span class="input-group-text calendar-icon" id="bulkDateIcon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <label class="form-label fw-bold mt-2">Time</label>
                            <div class="input-group" style="width:180px;">
                                <input type="text" class="form-control" id="bulkTime" placeholder="Choose time..."
                                    autocomplete="off">
                                <span class="input-group-text calendar-icon" id="bulkTimeIcon"><i
                                        class="ti ti-clock"></i></span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold mb-0">Select Employee</label>
                                <label class="form-check-label d-inline-flex align-items-center gap-1 mb-0"
                                    style="font-size:13px;">
                                    <input type="checkbox" id="selectAll" class="form-check-input mt-0"> Select All
                                </label>
                            </div>
                            <select class="form-select" id="bulkEmployee" multiple style="width:100%"></select>
                        </div>
                    </div>

                    {{-- Camera capture commented out (not needed on this page)
                    <div class="bulk-capture-box mt-3" id="bulkCaptureBox">
                        <input type="file" id="bulkCamera" accept="image/*" capture="user" class="d-none">
                        <img id="bulkPreview" style="display:none;">
                        <p id="bulkGeo"></p>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="bulkRetake"
                                style="display:none;">
                            <i class="ti ti-camera me-1"></i> Retake
                        </button>
                    </div>
                    --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary px-4" id="bulkSave">Save</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Location modal --}}
    <div class="modal fade" id="locationModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-flex p-2 bg-primary-transparent">
                            <i class="ti ti-map-pin fs-18 text-primary"></i>
                        </span>
                        <h4 class="mb-0">Location Details</h4>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><strong>Address:</strong><br><span id="locAddress" class="text-muted"></span>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Latitude:</strong><br><span id="locLat" class="text-muted"></span>
                        </div>
                        <div class="col-6"><strong>Longitude:</strong><br><span id="locLng"
                                class="text-muted"></span>
                        </div>
                    </div>
                    <a id="locMap" target="_blank" class="btn btn-primary btn-sm mt-3">
                        <i class="ti ti-map me-1"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Fullscreen photo viewer --}}
    <div id="photoView">
        <button type="button" aria-label="Close">&times;</button>
        <img src="" alt="Photo">
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const bulkUrl = "{{ url('employee/hr/attendance-bulk') }}";
            const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');
            let type = 'checkIn',
                loadedAt = Date.now();

            const clock = s => [s / 3600, (s % 3600) / 60, s % 60]
                .map(n => String(Math.floor(n)).padStart(2, '0')).join(':');

            const photo = url => url ?
                `<img src="${esc(url)}" class="view-photo att-avatar">` :
                '<span class="text-muted">-</span>';

            const location = p => (d, t, r) => (r[p + 'Location'] || r[p + 'Lat']) ?
                `<button type="button" class="btn btn-sm border view-location"
               data-address="${esc(r[p + 'Location'])}" data-lat="${esc(r[p + 'Lat'])}"
               data-lng="${esc(r[p + 'Lng'])}"><i class="ti ti-map-pin"></i></button>` :
                '<span class="text-muted">-</span>';

            $(document).on('click', '.view-location', function() {
                const address = $(this).attr('data-address');
                const lat = $(this).attr('data-lat'),
                    lng = $(this).attr('data-lng');
                $('#locAddress').text(address || '-');
                $('#locLat').text(lat || '-');
                $('#locLng').text(lng || '-');
                $('#locMap').attr('href',
                        `https://www.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}`)
                    .toggle(!!(lat && lng));
                $('#locationModal').modal('show');
            });

            if ($.fn.DataTable.isDataTable('#attendanceTable')) $('#attendanceTable').DataTable().destroy();

            $.fn.dataTable.ext.errMode = 'none';
            $('#attendanceTable').on('error.dt', () => $('#tableError').removeClass('d-none'))
                .on('xhr.dt', (e, s, json) => {
                    if (json) $('#tableError').addClass('d-none');
                });

            const table = $('#attendanceTable').DataTable({
                serverSide: true,
                processing: true,
                ordering: false,
                pageLength: 15,
                lengthMenu: [15, 30, 50, 100],
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"></div>',
                    paginate: {
                        previous: '&lt;',
                        next: '&gt;'
                    }
                },
                ajax: {
                    url: "{{ route('employee.hr.attendance.day.data') }}",
                    data: d => {
                        // d.date = $('#filterDate').val();
                        d.date = ($('#filterDate').val() || '').split('-').reverse().join('-');
                    },
                    dataSrc: json => {
                        loadedAt = Date.now();
                        return json.data;
                    }
                },
                columns: [{
                        data: null,
                        render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                    },
                    {
                        data: 'employeeId'
                    },
                    {
                        data: 'employeeName',
                        render: (d, t, r) => {
                            const avatar = r.employeePhoto ?
                                `<img src="${esc(r.employeePhoto)}" class="view-photo att-avatar">` :
                                `<span class="att-avatar-initial">${esc((d || '?').charAt(0).toUpperCase())}</span>`;
                            return `<div class="d-flex align-items-center gap-2">${avatar}<span class="fw-medium">${esc(d)}</span></div>`;
                        }
                    },
                    {
                        data: 'date'
                    },
                    {
                        data: 'checkIn'
                    },
                    {
                        data: 'checkOut'
                    },
                    {
                        data: 'duration',
                        render: (d, t, r) => r.runningSeconds === null ? d :
                            `<span class="live" data-start="${r.runningSeconds}">${clock(r.runningSeconds)}</span>`
                    },
                    {
                        data: 'checkInPhoto',
                        render: photo,
                        className: 'text-center'
                    },
                    {
                        data: 'checkOutPhoto',
                        render: photo,
                        className: 'text-center'
                    },
                    {
                        data: 'checkInLocation',
                        render: location('checkIn'),
                        className: 'text-center'
                    },
                    {
                        data: 'checkOutLocation',
                        render: location('checkOut'),
                        className: 'text-center'
                    },
                    {
                        data: 'status',
                        render: d =>
                            `<span class="badge ${d === 'Checked Out' ? 'bg-danger' : 'bg-success'}">${esc(d)}</span>`
                    }
                ]
            });

            // Photo fullscreen
            $(document).on('click', '.view-photo', function() {
                $('#photoView img').attr('src', this.src);
                $('#photoView').addClass('open');
            });
            $('#photoView').on('click', function(e) {
                if (!$(e.target).is('img')) $(this).removeClass('open');
            });

            // Live duration counter
            setInterval(() => {
                const passed = Math.floor((Date.now() - loadedAt) / 1000);
                $('.live').each(function() {
                    $(this).text(clock(Number($(this).data('start')) + passed));
                });
            }, 1000);

            // Date picker
            const picker = flatpickr('#filterDate', {
                dateFormat: 'd-m-Y',
                maxDate: 'today',
                disableMobile: true,
                onChange: () => table.ajax.reload()
            });
            $('#dateGroup .calendar-icon').on('click', e => {
                e.stopPropagation();
                picker.open();
            });
            $('#bulkDateIcon').on('click', e => {
                e.stopPropagation();
                bulkPicker.open();
            });

            // ================= BULK MODAL =================
            const $emp = $('#bulkEmployee');
            $emp.select2({
                dropdownParent: $('#bulkModal'),
                closeOnSelect: false,
                placeholder: 'Select employees...',
                width: '100%'
            });

            const sync = () => {
                const total = $emp.find('option').length,
                    picked = ($emp.val() || []).length;
                $('#selectAll').prop('checked', total > 0 && picked === total);
                $('#bulkSave').prop('disabled', !picked);
            };
            $emp.on('change', sync);

            $('#selectAll').on('change', function() {
                $emp.find('option').prop('selected', this.checked);
                $emp.trigger('change');
            });

            const bulkPicker = flatpickr('#bulkDate', {
                dateFormat: 'd-m-Y',
                maxDate: 'today',
                disableMobile: true,
                static: true,
                onChange: () => loadEmployees()
            });
            const timePicker = flatpickr('#bulkTime', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                altInput: true,
                altFormat: 'h:i K',
                disableMobile: true
            });
            $('#bulkTimeIcon').on('click', e => {
                e.stopPropagation();
                timePicker.open();
            });
            const bulkDate = () => $('#bulkDate').val().split('-').reverse().join('-');
            let request = 0;

            const showError = msg => $('#bulkError').text(msg || '').toggleClass('d-none', !msg);
            const errorText = xhr => [401, 419].includes(xhr.status) ?
                'Session expired. Refresh and log in again.' :
                (xhr.status === 422 && xhr.responseJSON?.message) || 'Something went wrong. Try again.';

            function loadEmployees() {
                const current = ++request;
                showError('');
                $emp.empty().trigger('change');
                $.get(bulkUrl, {
                    type: type,
                    date: bulkDate()
                }).done(list => {
                    if (current !== request) return;
                    list.forEach(p => $emp.append(new Option(p.name, p.key)));
                    $emp.trigger('change');
                    if (!list.length) showError('No employees pending for this date.');
                }).fail(xhr => {
                    if (current === request) showError(errorText(xhr));
                });
            }

            $('.btn-bulk').on('click', function() {
                type = $(this).data('type');
                $('#bulkTitle').text(type === 'checkIn' ? 'Bulk Check In' : 'Bulk Check Out');
                bulkPicker.setDate($('#filterDate').val(), false);
                timePicker.setDate(new Date(), false);
                $('#bulkSave').text('Save');
                $('#bulkModal').modal('show');
                loadEmployees();
            });

            $('#bulkSave').on('click', function() {
                const data = {
                    _token: "{{ csrf_token() }}",
                    type: type,
                    employees: $emp.val(),
                    date: bulkDate(),
                    time: $('#bulkTime').val()
                };
                showError('');
                if (!data.employees || !data.employees.length) return showError(
                    'Select at least one employee.');
                if (!data.date) return showError('Select date.');
                if (!data.time) return showError('Select time.');
                if (new Date(`${data.date}T${data.time}`) > new Date()) return showError(
                    'Time cannot be in the future.');

                const $btn = $(this).prop('disabled', true).text('Saving...');
                const reset = () => {
                    $btn.text('Save');
                    sync();
                };
                const send = () => $.post(bulkUrl, data)
                    .done(() => {
                        $('#bulkModal').modal('hide');
                        picker.setDate($('#bulkDate').val(), false);
                        table.ajax.reload();
                        reset();
                    })
                    .fail(xhr => {
                        reset();
                        showError(errorText(xhr));
                    });

                // Location only for today's entries
                if (data.date !== new Date().toLocaleDateString('en-CA')) return send();
                const denied = (message) => {
                    reset();
                    showError(typeof message === 'string' ? message : 'Location unavailable. Allow location and try again.');
                };
                const useNative = navigator.userAgent.includes('EVAutoBookAndroid/1.1') && window.Capacitor?.nativePromise;
                if (!useNative && !navigator.geolocation) return denied();

                const located = async pos => {
                    data.lat = pos.coords.latitude.toFixed(6);
                    data.lng = pos.coords.longitude.toFixed(6);
                    try {
                        const res = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&zoom=18&lat=${data.lat}&lon=${data.lng}`
                            );
                        data.location = ((await res.json()).display_name || '').slice(0, 500);
                    } catch (e) {}
                    send();
                };
                if (useNative) {
                    window.Capacitor.nativePromise('AttendanceLocation', 'locate', {}).then(coords => located({coords}), err => denied(err.message));
                    return;
                }
                navigator.geolocation.getCurrentPosition(located, denied, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                });
            });

            // ---- Camera capture commented out (not needed on this page) ----
            /*
            let shot = null, geo = null;

            function resetShot() {
                shot = geo = null;
                $('#bulkPreview').hide().attr('src', '');
                $('#bulkRetake').hide();
                $('#bulkGeo').text('');
                $('#bulkSave').text('Save').prop('disabled', false);
            }
            $('#bulkModal').on('show.bs.modal hidden.bs.modal', resetShot);
            $('#bulkRetake').on('click', () => $('#bulkCamera').val('')[0].click());

            $('#bulkCamera').on('change', async function () {
                if (!this.files[0]) return;
                const img = await createImageBitmap(this.files[0]);
                const scale = Math.min(1, 1280 / Math.max(img.width, img.height));
                const canvas = document.createElement('canvas');
                canvas.width = img.width * scale;
                canvas.height = img.height * scale;
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(blob => {
                    shot = blob; geo = null;
                    $('#bulkPreview').attr('src', URL.createObjectURL(blob)).show();
                    $('#bulkRetake').show();
                    $('#bulkSave').text('Confirm & Save');
                    locate(blob);
                }, 'image/jpeg', 0.8);
            });
            */

            function locate(current) {
                $('#bulkGeo').text('Getting location...');
                if (!navigator.geolocation) return $('#bulkGeo').text('Geolocation not supported');
                let best = null,
                    done = false,
                    watch, timer;
                const finish = () => {
                    if (done) return;
                    done = true;
                    clearTimeout(timer);
                    navigator.geolocation.clearWatch(watch);
                    if (current !== shot) return;
                    if (!best) return $('#bulkGeo').text('Location not found. Allow location and Retake.');
                    const lat = best.latitude.toFixed(6),
                        lng = best.longitude.toFixed(6);
                    const show = address => {
                        if (current !== shot) return;
                        geo = {
                            lat,
                            lng,
                            address: address.slice(0, 500)
                        };
                        $('#bulkGeo').text(`${address} (±${Math.round(best.accuracy)} m)`);
                    };
                    fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&zoom=18&lat=${lat}&lon=${lng}`
                        )
                        .then(r => r.json())
                        .then(d => show(d.display_name || '-'))
                        .catch(() => show('Address lookup failed'));
                };
                watch = navigator.geolocation.watchPosition(pos => {
                    if (!best || pos.coords.accuracy < best.accuracy) best = pos.coords;
                    if (best.accuracy <= 30) finish();
                }, () => {}, {
                    enableHighAccuracy: true,
                    maximumAge: 0
                });
                timer = setTimeout(finish, 12000);
            }
        });
    </script>
@endpush
