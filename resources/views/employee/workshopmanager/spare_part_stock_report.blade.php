@extends('employee.layouts.app')
@section('title', 'Spare Part Stock Report')

@section('content')
<style>
    .item-img-preview {
        width: 110px; height: 110px; object-fit: cover;
        border: 1px solid #dee2e6; border-radius: 8px; padding: 2px; background: #fff;
    }
    .item-thumb {
        width: 40px; height: 40px; object-fit: cover;
        border-radius: 6px; border: 1px solid #dee2e6; cursor: pointer;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Spare Part Stock Report</div>
                </div>
            </div>
            <div class="mb-3" style="max-width:220px;">
                <select id="categoryFilter" class="form-select">
                    <option value="">All (Part + Accessories)</option>
                    <option value="Part">Part</option>
                    <option value="Accessories">Accessories</option>
                </select>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dynamicReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Type</th>
                                <th class="no-sort">Image</th>
                                <th>Item Name</th>
                                <th>Item Code</th>
                                <th>HSN</th>
                                <th>Unit</th>
                                <th>Part Type</th>
                                <th>Brand Name</th>
                                <th>Variant</th>
                                <th>Total Stock</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ================= VARIANT MODAL (NEW) ================= --}}
<div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-0">Item Variants</h5>
                    <small class="text-muted" id="variantModalItem"></small>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:60px;">Sr No.</th>
                                <th>Model</th>
                                <th>Variant Name</th>
                            </tr>
                        </thead>
                        <tbody id="variantModalBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#dynamicReportTable')) {
        $('#dynamicReportTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#dynamicReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.workshopmanager.spare-part-stock-report.data') }}",
            type: "GET",
            data: function (d) { d.category = $('#categoryFilter').val(); }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "itemCategory", render: d => d === 'Accessories'
                ? '<span class="badge bg-info">Accessories</span>'
                : '<span class="badge bg-secondary">Part</span>' },
            {
                data: 'itemImage',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data) {
                    return data
                        ? `<a href="${data}" target="_blank"><img src="${data}" class="item-thumb" alt="img"></a>`
                        : '<span class="text-muted">—</span>';
                }
            },
            { data: "itemName" },
            { data: "codeNo" },
            { data: "HSNCode" },
            { data: "unit" },
            { data: "partTypeName" },
            { data: "brandName" },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: (data, type, row) => {
                    return `
                        <a href="javascript:void(0)" class="p-2 me-2 btn-view-variants"
                           data-id="${row.encryptedId}" title="View Variants">
                            <i data-feather="eye"></i>
                        </a>
                    `;
                }
            },
            { data: "totalStock" },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (data, type, row) => {
                    const url = "{{ url('employee/workshop-manager/spare-part-stock-report-details') }}/" + row.encryptedId;
                    return `
                        <a href="${url}" class="p-2 me-2" title="View Item Ledger">
                            <i data-feather="eye"></i>
                        </a>
                    `;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#categoryFilter').on('change', function () { table.ajax.reload(); });

    // ---------- NEW: eye icon click -> variants modal ----------
    $(document).on('click', '.btn-view-variants', function () {
        const id = $(this).data('id');
        const $body = $('#variantModalBody');
 
        $('#variantModalItem').text('');
        $body.html('<tr><td colspan="3" class="text-center py-3">Loading...</td></tr>');
        $('#variantModal').modal('show');
 
        $.ajax({
            url: "{{ url('employee/sworkshop-manager/spare-part-stock-report/variants') }}/" + id,
            type: 'GET',
            success: function (res) {
                $('#variantModalItem').text(res.itemName + (res.codeNo ? ' (' + res.codeNo + ')' : ''));
 
                if (!res.data || res.data.length === 0) {
                    $body.html('<tr><td colspan="3" class="text-center text-muted py-3">No variant found</td></tr>');
                    return;
                }
 
                let html = '';
                res.data.forEach(function (v, i) {
                    html += `<tr>
                        <td>${i + 1}</td>
                        <td>${$('<div>').text(v.modelName ?? '-').html()}</td>
                        <td>${$('<div>').text(v.variantName ?? '-').html()}</td>
                    </tr>`;
                });
                $body.html(html);
            },
            error: function () {
                $body.html('<tr><td colspan="3" class="text-center text-danger py-3">Something went wrong</td></tr>');
            }
        });
    });

</script>
@endpush
