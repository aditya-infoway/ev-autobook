@extends('branch.layouts.app')
@section('title', 'Service')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Service Master</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="serviceTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Modal</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-service">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Services</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addServiceForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row pb-3">
                        <div class="form-group col-md-6">
                            <label for="serviceCategory" class="form-label fw-semibold">Select Model</label>
                            <select class="form-select select2" name="modelsId" id="modelsId">
                            </select>
                            <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                    <div class="card-body p-0 purchase-entry">

                        <div class="table-responsive custom-table-container" style="height: 400px;">
                            <table class="table table-bordered align-middle mb-0 custom-table">
                                <thead class="custom-thead">
                                    <!-- Row 1: Labels -->
                                    <tr>
                                        <th>Service No</th>
                                        <th>Distance</th>
                                        <th>Time Period</th>
                                        <th>Service Type</th>
                                    </tr>
                                </thead>

                                <tbody id="modalServiceList">
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#serviceTable')) {
        $('#serviceTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#serviceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch.service.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'modelName', name: 'modelName' },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_modelsId;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 view-service-btn" href="#" data-id="${row.modelsId}">
                        <i data-feather="eye" class="feather-eye"></i>
                      </a>
                    </div>`;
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

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

    // fetch modal list once and populate selects
    let MODELS_OPTIONS = []; // array of {id, modelName}
    function loadCategories() {
        return $.getJSON("{{ route('branch.model.list') }}")
            .done(function(list){
                MODELS_OPTIONS = list || [];
                const addSel = $('#modelsId');
                addSel.empty().append('<option value="">Select Model </option>');
                MODELS_OPTIONS.forEach(function(m){
                    const opt = `<option value="${m.id}">${m.modelName}</option>`;
                    addSel.append(opt);
                });
            }).fail(function(){
                toastr.error('Failed to load model');
            });
    }

    // call once on page load
    loadCategories();

    // render helper (accepts array of service objects)
    function renderModalListForModelRows(rows) {
        const tbody = $('#modalServiceList');
        tbody.empty();
        if (!rows || rows.length === 0) {
            tbody.append(`<tr class="text-center"><td colspan="5">No services for this model yet.</td></tr>`);
            return;
        }
        rows.forEach(function(s){
            tbody.append(createModalRow(s));
        });
    }

     // ============ view button - load existing data ============
    $('#serviceTable').on('click', '.view-service-btn', function (e) {
        e.preventDefault();
        const modelsId = $(this).data('id');

        $('#modelsId').val(modelsId).trigger('change');
        $('#add-service').modal('show');
    });

    // when model changes, request server for services of that model
    $('#modelsId').on('change', function(){
        const modelId = $(this).val();
        $('#add-modelsId-error').addClass('d-none').text('');

        if (!modelId) {
            // empty selection -> clear list
            renderModalListForModelRows([]);
            return;
        }

        // call server route that returns { data: [...] }
        $.getJSON("{{ route('branch.service.byModel', ['modelId' => 'MODEL_PLACEHOLDER']) }}".replace('MODEL_PLACEHOLDER', modelId))
            .done(function(res){
                // res.data is array
                renderModalListForModelRows(res.data || []);
            })
            .fail(function(){
                toastr.error('Failed to load services for selected model');
                renderModalListForModelRows([]);
            });
    });

    function createModalRow(s) {
        const enc = s.encId || '';

        return $(`
            <tr data-id="${enc}">
                <td class="text-center service-no">${s.serviceNo}</td>
                <td class="text-center service-distance">${s.distance}</td>
                <td class="text-center service-time">${s.timePeriod}</td>
                <td class="text-center service-type">${s.serviceType}</td>
            </tr>
        `);
    }


});
</script>
@endpush