@extends('layouts.app')
@section('title', 'Festival Master')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Festival / Holiday</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <select id="yearFilter" class="form-select">
                        <option value="">All Years</option>
                        @for ($y = now()->year + 1; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" @selected($y === now()->year)>{{ $y }}</option>
                        @endfor
                    </select>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" id="addFestivalBtn"><i class="ti ti-circle-plus me-1"></i>Add Festival</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="festivalTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Days</th>
                                <th>Paid / Unpaid</th>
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

{{-- Add aur Edit dono ke liye ek hi modal --}}
<div class="modal fade" id="festivalModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4 id="festivalModalTitle">Add Festival</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="festivalForm" autocomplete="off">
                @csrf
                <input type="hidden" id="encrypted_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Festival / Holiday Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="name" id="name" maxlength="150" placeholder="e.g. Diwali">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Holiday Type<span class="text-danger ms-1">*</span></label>
                        <select class="form-select select 2" name="holiday_type" id="holiday_type">
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Date<span class="text-danger ms-1">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date" name="from_date" id="from_date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">To Date<span class="text-danger ms-1">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date" name="to_date" id="to_date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Day Type</label>
                            <select class="form-select select 2" name="day_type" id="day_type">
                                <option value="full">Full Day</option>
                                <option value="half">Half Day</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Paid / Unpaid<span class="text-danger ms-1">*</span></label>
                            <select class="form-select select 2" name="is_paid" id="is_paid">
                                <option value="1">Paid</option>
                                <option value="0">Unpaid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description / Reason</label>
                        <textarea class="form-control" name="description" id="description" rows="2" maxlength="500"></textarea>
                    </div>

                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="status" class="check" checked>
                            <label for="status" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="festivalSubmit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const text = $.fn.dataTable.render.text(); // HTML injection se bachav
    const badge = (good) => d => `<span class="badge ${d === good ? 'bg-success' : 'bg-danger'}">${d}</span>`;

    if ($.fn.DataTable.isDataTable('#festivalTable')) {
        $('#festivalTable').DataTable().destroy();
    }

    const table = $('#festivalTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('festival.data') }}",
            data: d => { d.year = $('#yearFilter').val(); }
        },
        columns: [
            { data: null, orderable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'encrypted_id', orderable: false, className: 'text-center action-table-data',
              render: enc => `
                <div class="edit-delete-action">
                    <a class="me-2 p-2 edit-btn" href="#" data-id="${enc}"><i data-feather="edit"></i></a>
                    <a class="p-2 delete-btn" href="#" data-id="${enc}"><i data-feather="trash-2"></i></a>
                </div>` },
            { data: 'name', render: text },
            { data: 'holiday_type', render: text },
            { data: 'from_date' },
            { data: 'to_date' },
            { data: 'days', orderable: false },
            { data: 'paid', className: 'text-center', render: badge('Paid') },
            { data: 'status', className: 'text-center', render: badge('Active') },
        ],
        order: [[4, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));
    $('#yearFilter').on('change', () => table.ajax.reload());

    const $form = $('#festivalForm');

    const validator = $form.validate({
        rules: {
            name: { required: true, minlength: 2 },
            from_date: { required: true },
            to_date: { required: true },
        },
        messages: {
            name: { required: "Please enter name", minlength: "At least 2 characters" },
            from_date: { required: "Please select From Date" },
            to_date: { required: "Please select To Date" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'div',
        errorPlacement: (error, element) => {
            const group = element.closest('.input-group');
            error.addClass('invalid-feedback').insertAfter(group.length ? group : element); // is-invalid class mat hatana
        },
        highlight: el => $(el).addClass('is-invalid').removeClass('is-valid'),
        unhighlight: el => $(el).removeClass('is-invalid').addClass('is-valid'),
        submitHandler: function () {
            const enc = $('#encrypted_id').val();
            const data = $form.serializeArray();
            data.forEach(field => {
                if (field.name === 'from_date' || field.name === 'to_date') field.value = toYmd(field.value);
            });
            data.push({ name: 'status', value: $('#status').is(':checked') ? 1 : 0 });

            $('.server-error').remove();
            $('#festivalSubmit').prop('disabled', true);

            $.ajax({
                url: enc ? "{{ url('festival/update') }}/" + enc : "{{ route('festival.store') }}",
                method: 'POST',
                data: $.param(data),
                success: res => {
                    $('#festivalModal').modal('hide');
                    table.ajax.reload(null, false);
                    toastr.success(res.success);
                },
                error: xhr => {
                    const errors = xhr.responseJSON && xhr.responseJSON.errors;
                    if (xhr.status !== 422 || !errors) {
                        toastr.error('Something went wrong!');
                        return;
                    }
                    Object.keys(errors).forEach(key => {
                        const el = $form.find(`[name="${key}"]`).addClass('is-invalid');
                        $('<div class="invalid-feedback d-block server-error"></div>')
                            .text(errors[key][0])
                            .insertAfter(el.closest('.input-group').length ? el.closest('.input-group') : el);
                    });
                },
                complete: () => $('#festivalSubmit').prop('disabled', false)
            });
        }
    });

    function resetForm() {
        $form[0].reset();
        validator.resetForm();
        $form.find('.invalid-feedback').remove();
        $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $('.server-error').remove();
        $('#encrypted_id').val('');
        toggleHalfDay();
    }

    // half day sirf tab jab From aur To same ho
    function toggleHalfDay() {
        const from = $('#from_date').val(), to = $('#to_date').val();
        const multi = from && to && from !== to;
        $('#day_type option[value="half"]').prop('disabled', multi);
        if (multi) $('#day_type').val('full');
    }

    // scheme wala picker 'dp.change' event bhi bhejta hai, isliye dono sunte hain
    $('#from_date, #to_date').on('change dp.change', function () {
        const from = $('#from_date').val(), to = $('#to_date').val();

        if (from && (!to || toYmd(to) < toYmd(from))) $('#to_date').val(from);
        toggleHalfDay();

        if ($(this).hasClass('is-invalid')) validator.element(this);
    });

    // DD-MM-YYYY -> YYYY-MM-DD
    function toYmd(value) {
        const p = String(value || '').split(/[-\/]/);
        return p.length === 3 && p[2].length === 4 ? `${p[2]}-${p[1]}-${p[0]}` : value;
    }

    // YYYY-MM-DD -> DD-MM-YYYY
    function toDmy(value) {
        const p = String(value || '').substring(0, 10).split('-');
        return p.length === 3 ? `${p[2]}-${p[1]}-${p[0]}` : '';
    }

    $('#addFestivalBtn').on('click', function (e) {
        e.preventDefault();
        resetForm();
        $('#festivalModalTitle').text('Add Festival');
        $('#festivalModal').modal('show');
    });

    $('#festivalTable').on('click', '.edit-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');

        $.get("{{ url('festival/edit') }}/" + enc)
            .done(res => {
                resetForm();
                const d = res.data;
                $('#encrypted_id').val(res.id);
                ['name', 'holiday_type', 'day_type', 'description']
                    .forEach(f => $('#' + f).val(d[f]));
                $('#is_paid').val(d.is_paid ? '1' : '0');
                $('#status').prop('checked', Number(d.status) === 1);
                $('#from_date').val(toDmy(d.from_date));
                $('#to_date').val(toDmy(d.to_date));
                toggleHalfDay();
                $('#festivalModalTitle').text('Edit Festival');
                $('#festivalModal').modal('show');
            })
            .fail(() => toastr.error('Unable to fetch data'));
    });

    $('#festivalTable').on('click', '.delete-btn', function (e) {
        e.preventDefault();
        const url = "{{ url('festival/delete') }}/" + $(this).data('id');

        Swal.fire({
            text: "Are you sure you want to delete this festival?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            confirmButtonText: "Yes",
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-secondary' }
        }).then(result => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: url,
                type: 'DELETE',
                success: res => {
                    table.ajax.reload(null, false);
                    toastr.success(res.success);
                },
                error: xhr => toastr.error(xhr.responseJSON?.error || 'Something went wrong!')
            });
        });
    });

});
</script>
@endpush