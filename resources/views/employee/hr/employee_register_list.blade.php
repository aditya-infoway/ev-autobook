@extends('employee.layouts.app')
@section('title', 'Employee Register')

@section('content')
    <style>
        /* ===== Card Grid (demo horizontal structure, AutoBook theme) ===== */
        .reg-card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        @media (max-width: 991.98px) {
            .reg-card-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .reg-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }

        .reg-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: row;
            min-height: 150px;
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .reg-card:hover {
            border-color: #d0d7de;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
        }

        .reg-card-media {
            width: 110px;
            flex: 0 0 110px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .reg-card-media img {
            width: 100%;
            height: 100%;
            /* object-fit: cover; */
            object-fit: contain;
        }

        .reg-card-media .avatar-initials {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #fee2e2;
            color: #c8102e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
        }

        .reg-card-body {
            flex: 1 1 auto;
            min-width: 0;
            padding: 10px 10px 8px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .reg-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 6px;
        }

        .reg-card-cat {
            font-size: 12px;
            font-weight: 600;
            color: #c8102e;
            text-transform: uppercase;
            letter-spacing: .3px;
            line-height: 1.2;
        }

        .reg-card-actions {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        .reg-card-actions a,
        .reg-card-actions button {
            width: 24px;
            height: 24px;
            padding: 0;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            background: #fff;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 1;
        }

        .reg-card-actions a:hover,
        .reg-card-actions button:hover {
            color: #c8102e;
            border-color: #f3b6be;
            background: #fff5f6;
        }

        .reg-card-title {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin: 2px 0 4px;
            line-height: 1.25;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .reg-card-meta {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .reg-card-meta li {
            font-size: 14px;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 5px;
            line-height: 1.3;
            min-width: 0;
        }

        .reg-card-meta li i {
            font-size: 11px;
            flex-shrink: 0;
            color: #9ca3af;
        }

        .reg-card-meta li span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .reg-card-footer {
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px dashed #eef0f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        .reg-card-footer .date {
            font-size: 15px;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .reg-card-footer .badge {
            font-size: 14px;
            padding: 3px 7px;
            border-radius: 20px;
            font-weight: 600;
        }

        .reg-view-toggle.active {
            background: rgb(226, 10, 23);
            border-color: rgb(226, 10, 23);
            color: #fff;
        }

        #cardGridSection {
            display: none;
        }

        .reg-empty-state {
            text-align: center;
            padding: 50px 15px;
            color: #6c757d;
        }

        .reg-empty-state i {
            font-size: 36px;
            color: #cbd5e1;
            margin-bottom: 8px;
            display: inline-block;
        }

        @media (max-width: 767.98px) {
            .reg-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .reg-card {
                min-height: 115px;
                border-radius: 8px;
            }

            .reg-card-media {
                width: 52px;
                flex: 0 0 52px;
            }

            .reg-card-media .avatar-initials {
                width: 30px;
                height: 30px;
                font-size: 11px;
            }

            .reg-card-body {
                padding: 6px 6px 5px 7px;
            }

            .reg-card-top {
                gap: 3px;
            }

            .reg-card-cat {
                font-size: 9px;
                letter-spacing: 0;
            }

            .reg-card-actions {
                gap: 2px;
            }

            .reg-card-actions a,
            .reg-card-actions button {
                width: 19px;
                height: 19px;
                font-size: 10px;
                border-radius: 4px;
            }

            .reg-card-title {
                font-size: 12px;
                margin: 2px 0 3px;
            }

            .reg-card-meta {
                gap: 1px;
            }

            .reg-card-meta li {
                font-size: 10px;
                gap: 3px;
            }

            .reg-card-meta li i {
                font-size: 9px;
            }

            .reg-card-footer {
                margin-top: 4px;
                padding-top: 4px;
                gap: 3px;
            }

            .reg-card-footer .date {
                font-size: 9.5px;
                gap: 2px;
            }

            .reg-card-footer .badge {
                font-size: 9px;
                padding: 2px 5px;
            }
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-2">Employee Register</div>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li><a data-bs-toggle="tooltip" title="Card / List View" id="btnToggleView" class="reg-view-toggle"><i
                                class="ti ti-layout-grid" id="viewToggleIcon"></i></a></li>
                    <li><a data-bs-toggle="tooltip" title="Filter" id="btnToggleFilter"><i class="ti ti-filter"
                                id="filterIcon"></i></a></li>
                    <li><a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a></li>
                    <li><a data-bs-toggle="tooltip" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a></li>
                </ul>
                <div class="page-btn">
                    <a href="{{ route('employee.hr.register.index') }}" class="btn btn-primary">
                        <i class="ti ti-circle-plus me-1"></i>New Employee
                    </a>
                </div>
            </div>

            {{-- Filter --}}
            <div class="row mb-3 d-none" id="filterSection">
                <div class="col-md-12">
                    <div class="border rounded p-3 bg-light">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Search Name</label>
                                <input type="text" class="form-control" id="filterName"
                                    placeholder="Enter employee name...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Employee Type</label>
                                <select class="form-select select2" id="filterType">
                                    <option value="">All Types</option>
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Intern">Intern</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Employee Status</label>
                                <select class="form-select select2" id="filterStatus">
                                    <option value="">All Statuses</option>
                                    <option value="Active">Active</option>
                                    <option value="On Notice">On Notice</option>
                                    <option value="Suspended">Suspended</option>
                                    <option value="Resigned">Resigned</option>
                                    <option value="Terminated">Terminated</option>
                                    <option value="Retired">Retired</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- List View (existing table) --}}
            <div class="card" id="listViewSection">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table datatable table-bordered" id="registerTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th class="no-sort text-center">Action</th>
                                    <th>Employee ID</th>
                                    <th>Employee Name</th>
                                    <th>Mobile No</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Employee Type</th>
                                    <th>Joining Date</th>
                                    <th>Status</th>
                                    <th class="no-sort">Documents</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Card Grid View --}}
            <div id="cardGridSection">
                <div class="reg-card-grid" id="registerCardGrid"></div>
                <div class="reg-empty-state d-none" id="cardEmptyState">
                    <i class="ti ti-users-off"></i>
                    <div>No employee registers found.</div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3" id="cardPaginationBar">
                    <div class="text-muted small" id="cardInfoText"></div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="cardPrevBtn"><i
                                class="ti ti-chevron-left"></i></button>
                        <span class="small fw-semibold" id="cardPageText">1</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="cardNextBtn"><i
                                class="ti ti-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div class="modal fade" id="viewRegisterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold"><i class="ti ti-id-badge me-2"></i>Employee Details</h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size:1.3rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body" id="viewRegisterBody">
                    <div class="text-center text-muted py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const ASSET_BASE = "{{ asset('') }}";

            // ===== Filter select2 =====
            $('#filterType, #filterStatus').select2({
                width: '100%',
                minimumResultsForSearch: Infinity
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ===== DataTable init (same as before) =====
            if ($.fn.DataTable.isDataTable('#registerTable')) {
                $('#registerTable').DataTable().destroy();
            }

            const table = $('#registerTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('employee.hr.register.data') }}",
                    data: function(d) {
                        d.search = $('#filterName').val() || '';
                        d.employeeType = $('#filterType').val() || '';
                        d.employeeStatus = $('#filterStatus').val() || '';
                        // Keep card pagination in sync with table length
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center action-table-data',
                        render: (data, type, row) => `
                            <div class="edit-delete-action">
                                <a class="me-2 p-2 edit-register-btn" href="#" data-id="${row.id}">
                                    <i data-feather="edit"></i>
                                </a>
                            </div>`
                    },
                    {
                        data: 'displayId',
                        name: 'displayId'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'department',
                        name: 'department'
                    },
                    {
                        data: 'designation',
                        name: 'designation'
                    },
                    {
                        data: 'employeeType',
                        name: 'employeeType'
                    },
                    {
                        data: 'joiningDate',
                        name: 'joiningDate'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: d => {
                            let cls = 'bg-warning';
                            if (['Active', 'Joined'].includes(d)) cls = 'bg-success';
                            if (['Resigned', 'On Notice', 'Suspended'].includes(d)) cls =
                                'bg-secondary';
                            if (['Terminated', 'Retired'].includes(d)) cls = 'bg-danger';
                            return `<span class="badge ${cls}">${d || '-'}</span>`;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: (d, t, row) =>
                            `<button type="button" class="btn btn-sm border btn-view-register" data-id="${row.id}"><i class="ti ti-eye"></i></button>`
                    },
                ],
                order: [
                    [0, 'desc']
                ],
                pageLength: 15,
                lengthMenu: [15, 30, 50, 70, 100],
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"></div>',
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    lengthMenu: "Row Per Page _MENU_",
                    paginate: {
                        next: '<i class="ti ti-chevron-right"></i>',
                        previous: '<i class="ti ti-chevron-left"></i>'
                    }
                },
                drawCallback: function() {
                    if (typeof feather !== 'undefined') feather.replace();
                    if (cardState.active) renderCardsFromTable();
                }
            });

            // ===== Filters & Toolbar =====
            $('#btnToggleFilter').on('click', function(e) {
                e.preventDefault();
                $('#filterSection').toggleClass('d-none');
                $('#filterIcon').toggleClass('text-danger');
            });

            let typingTimer;
            $('#filterName').on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => table.ajax.reload(), 500);
            });

            $('#filterType, #filterStatus').on('change', function() {
                table.ajax.reload();
            });

            $('#refreshBtn').on('click', function() {
                table.ajax.reload(null, false);
                if (cardState.active) loadCards(true);
            });

            // ===== Card / List toggle =====
            const cardState = {
                active: false,
                page: 1,
                length: 15,
                total: 0,
                filtered: 0,
                rows: []
            };

            function setViewMode(isCard) {
                cardState.active = isCard;
                if (isCard) {
                    $('#listViewSection').hide();
                    $('#cardGridSection').show();
                    $('#viewToggleIcon').removeClass('ti-layout-grid').addClass('ti-list');
                    $('#btnToggleView').addClass('active');
                    cardState.page = 1;
                    loadCards();
                } else {
                    $('#cardGridSection').hide();
                    $('#listViewSection').show();
                    $('#viewToggleIcon').removeClass('ti-list').addClass('ti-layout-grid');
                    $('#btnToggleView').removeClass('active');
                }
            }

            $('#btnToggleView').on('click', function(e) {
                e.preventDefault();
                setViewMode(!cardState.active);
            });

            // ===== Card data loader (uses same DataTables endpoint) =====
            function loadCards(resetPage = false) {
                if (resetPage) cardState.page = 1;
                const start = (cardState.page - 1) * cardState.length;

                $.ajax({
                    url: "{{ route('employee.hr.register.data') }}",
                    type: 'GET',
                    data: {
                        draw: 1,
                        start: start,
                        length: cardState.length,
                        'search[value]': $('#filterName').val() || '',
                        employeeType: $('#filterType').val() || '',
                        employeeStatus: $('#filterStatus').val() || ''
                    },
                    beforeSend: function() {
                        $('#registerCardGrid').html(
                            '<div class="col-12 text-center py-5" style="grid-column:1/-1;"><div class="spinner-border text-primary" role="status"></div></div>'
                        );
                        $('#cardEmptyState').addClass('d-none');
                    },
                    success: function(res) {
                        cardState.rows = res.data || [];
                        cardState.total = res.recordsTotal || 0;
                        cardState.filtered = res.recordsFiltered || 0;
                        renderCards(cardState.rows);
                    },
                    error: function() {
                        $('#registerCardGrid').html(
                            '<div class="text-center text-danger py-5" style="grid-column:1/-1;">Failed to load data.</div>'
                        );
                    }
                });
            }

            // Keep card pagination synced if user uses table controls
            function renderCardsFromTable() {
                if (!cardState.active) return;
                const info = table.page.info();
                cardState.page = info.page + 1;
                cardState.length = info.length;
                cardState.total = info.recordsTotal;
                cardState.filtered = info.recordsDisplay;
                // Pull currently rendered rows from the server response cached by DataTables
                const json = table.ajax.json();
                if (json && json.data) {
                    cardState.rows = json.data;
                    renderCards(cardState.rows);
                }
            }

            function statusBadgeClass(status) {
                if (['Active', 'Joined'].includes(status)) return 'bg-success';
                if (['Resigned', 'On Notice', 'Suspended'].includes(status)) return 'bg-secondary';
                if (['Terminated', 'Retired'].includes(status)) return 'bg-danger';
                return 'bg-warning';
            }

            function getInitials(name) {
                if (!name) return '?';
                const parts = name.trim().split(/\s+/);
                if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
                return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
            }

            function renderCards(rows) {
                const grid = $('#registerCardGrid');
                grid.empty();

                if (!rows || !rows.length) {
                    $('#cardEmptyState').removeClass('d-none');
                    $('#cardPaginationBar').addClass('d-none');
                    return;
                }

                $('#cardEmptyState').addClass('d-none');
                $('#cardPaginationBar').removeClass('d-none');

                rows.forEach(function(row) {
                    const name = row.name || '-';
                    const photoPath = row.employeePhoto ? (ASSET_BASE + String(row.employeePhoto).replace(
                        /^\/+/, '')) : null;
                    const mediaHtml = photoPath ?
                        `<img src="${photoPath}" alt="${name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                           <div class="avatar-initials" style="display:none;">${getInitials(name)}</div>` :
                        `<div class="avatar-initials">${getInitials(name)}</div>`;

                    const badgeCls = statusBadgeClass(row.status);

                    const cardHtml = `
                        <div class="reg-card">
                            <div class="reg-card-media">${mediaHtml}</div>
                            <div class="reg-card-body">
                                <div>
                                    <div class="reg-card-top">
                                        <div class="reg-card-cat"><i class="ti ti-briefcase me-1"></i>${row.employeeType || 'Employee'}</div>
                                        <div class="reg-card-actions">
                                            <button type="button" class="btn-view-register" data-id="${row.id}" title="View Documents"><i class="ti ti-eye"></i></button>
                                            <a href="#" class="edit-register-btn" data-id="${row.id}" title="Edit"><i class="ti ti-edit"></i></a>
                                        </div>
                                    </div>
                                    <div class="reg-card-title" title="${name}">${name}</div>
                                    <ul class="reg-card-meta">
                                        <li title="${row.mobile || ''}"><i class="ti ti-phone"></i><span>${row.mobile || '-'}</span></li>
                                        <li title="${row.email || ''}"><i class="ti ti-mail"></i><span>${row.email || '-'}</span></li>
                                        <li title="${row.department || ''}"><i class="ti ti-building"></i><span>${row.department || '-'}</span></li>
                                        <li title="${row.designation || ''}"><i class="ti ti-user-check"></i><span>${row.designation || '-'}</span></li>
                                    </ul>
                                </div>
                                <div class="reg-card-footer">
                                    <span class="date"><i class="ti ti-calendar"></i>${row.joiningDate || '-'}</span>
                                    <span class="badge ${badgeCls}">${row.status || '-'}</span>
                                </div>
                            </div>
                        </div>`;
                    grid.append(cardHtml);
                });

                if (typeof feather !== 'undefined') feather.replace();

                // Pagination info
                const startNum = (cardState.page - 1) * cardState.length + 1;
                const endNum = Math.min(cardState.page * cardState.length, cardState.filtered);
                $('#cardInfoText').text(`Showing ${startNum} to ${endNum} of ${cardState.filtered} entries`);
                const totalPages = Math.max(1, Math.ceil(cardState.filtered / cardState.length));
                $('#cardPageText').text(`${cardState.page} / ${totalPages}`);
                $('#cardPrevBtn').prop('disabled', cardState.page <= 1);
                $('#cardNextBtn').prop('disabled', cardState.page >= totalPages);
            }

            $('#cardPrevBtn').on('click', function() {
                if (cardState.page > 1) {
                    cardState.page--;
                    loadCards();
                }
            });
            $('#cardNextBtn').on('click', function() {
                const totalPages = Math.max(1, Math.ceil(cardState.filtered / cardState.length));
                if (cardState.page < totalPages) {
                    cardState.page++;
                    loadCards();
                }
            });

            // ===== View Modal (works from both table & cards) =====
            $(document).on('click', '.btn-view-register', function() {
                const id = $(this).data('id');
                $('#viewRegisterBody').html(
                    '<div class="text-center text-muted py-5"><div class="spinner-border text-primary" role="status"></div></div>'
                );
                $('#viewRegisterModal').modal('show');

                $.get("{{ url('employee/hr/employee-register/view') }}/" + id, function(res) {
                    const d = res.data || {};
                    const fileUrl = (p) => p ? ASSET_BASE + String(p).replace(/^\/+/, '') : null;

                    const docRow = (label, path) => {
                        const url = fileUrl(path);
                        return url ?
                            `<tr><td class="fw-bold">${label}</td><td><a href="${url}" target="_blank" class="btn btn-sm border"><i class="ti ti-eye"></i> View</a></td></tr>` :
                            `<tr><td class="fw-bold">${label}</td><td class="text-muted">Not uploaded</td></tr>`;
                    };

                    const html = `
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th style="width:220px;">Document</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                ${docRow('Employee Photo', d.employeePhoto)}
                                ${docRow('Aadhar Card', d.aadharCardFile)}
                                ${docRow('Driving Licence', d.drivingLicenceFile)}
                                ${docRow('PAN Card', d.panCardFile)}
                                ${docRow('Voter ID', d.voterIdFile)}
                            </tbody>
                        </table>`;
                    $('#viewRegisterBody').html(html);
                }).fail(function() {
                    $('#viewRegisterBody').html(
                        '<div class="text-center text-danger py-5">Failed to load.</div>');
                });
            });

            // ===== Edit redirect (works from both table & cards) =====
            $(document).on('click', '.edit-register-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                window.location.href = "{{ url('employee/hr/employee-register/edit') }}/" + id;
            });
        });
    </script>
@endpush
