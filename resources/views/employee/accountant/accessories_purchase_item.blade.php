@extends('employee.layouts.app')
@section('title', 'Accessories Purchese Items')

@section('content')
<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Accessories Purchese Items</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Transport"><i
                    class="ti ti-circle-plus me-1"></i>Add Transport Detail</a>
                <a href="{{ route('employee.accountant.purchase-accessories-register') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>
        <!-- Top Form Fields -->

        <!-- Items Table -->
        <div class="card-body p-0 purchase-entry">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 custom-table">
                    <thead class="custom-thead">
                        <!-- Row 1: Labels -->
                        <tr>
                            <th>Item</th>
                            <th>Item Code</th>
                            <th>HSN Code</th>
                            <th>Unit</th>
                            <th>Group</th>
                            <th>Quantity</th>
                            <th>Purchase Price</th>
                            <th>GST %</th>
                            <th>Net Amount</th>
                            <th>Status</th>
                            <th class="text-center">Inward</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($details as $item)
                            <tr>
                                <td>{{ $item['itemName'] }}</td>
                                <td>{{ $item['codeNo'] }}</td>
                                <td>{{ $item['HSNCode'] }}</td>
                                <td>{{ $item['unit'] }}</td>
                                <td>{{ $item['listofGroup'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['purchesePrice'] }}</td>
                                <td>{{ $item['gstPercent'] }}</td>
                                <td>{{ $item['netAmount'] }}</td>
                                <td>
                                    @if($item['inWardStatus'] == 0)
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-success">Complete</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($item['inWardStatus'] == 0)
                                        <!-- DOWNLOAD BUTTON -->
                                        <button class="btn btn-sm border purchasedetails-btn me-2 fs-14"
                                                data-id="{{ $item['id'] }}"
                                                aria-label="Download"
                                                data-bs-toggle="modal"
                                                data-bs-target="#purchaseDetailsModal">
                                            <i class="ti ti-arrow-down"></i>
                                        </button>
                                    @else
                                        
                                    @endif
                                </td>

                            </tr>
                         @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <div class="modal fade" id="add-Transport">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Transport Details</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addTransportDetailsForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="accessoriesipurchaseId" id="accessoriesipurchaseId" value="{{ $purchase->id ?? '' }}">
                    <div class="modal-body">
                        <div class="row g-3">


                            <div class="col-md-4">
                                <label class="form-label">Transport Name</label>
                                <input type="text" class="form-control" name="transportName" id="transportName" placeholder="Enter Transport Name" value="{{ $purchase->transportName ?? '' }}">
                                <div id="edit-transportName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Mobile No</label>
                                <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Enter Mobile No" value="{{ $purchase->mobileNo ?? '' }}">
                                <div id="edit-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Vehical No</label>
                                <input type="text" class="form-control" name="vehicalNo" id="vehicalNo" placeholder="Enter Vehical No" value="{{ $purchase->vehicalNo ?? '' }}">
                                <div id="edit-vehicalNo-error" class="invalid-feedback d-none"></div>
                            </div>

                        </div>


                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="addTransportDetailsSubmit" class="btn btn-primary">Save Transport Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseDetailsModal" tabindex="-1" aria-labelledby="purchaseDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="purchaseDetailsModalLabel">Purchese Items Details</h5>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addPurchaseDetailsForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="accessoriesipurchasedetailsId" id="accessoriesipurchasedetailsId">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="mu-no" class="form-label">Item Code</label>
                                <input type="text" class="form-control" name="itemCode" id="itemCode" placeholder="Enter Item Code">
                                <div id="add-itemCode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="engine-no" class="form-label">Item Name</label>
                                <input type="text" class="form-control" name="itemName" id="itemName"
                                    placeholder="Item Name" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="key-no" class="form-label">HSN Code</label>
                                <input type="text" class="form-control" name="HSNCode" id="HSNCode" placeholder="HSN Code" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="battery-make" class="form-label">Unit</label>
                                <input type="text" class="form-control" name="unit" id="unit"
                                    placeholder="Unit" readonly>
                            </div>
                        </div>
                         <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label for="battery-make" class="form-label">P. Price</label>
                                <input type="text" class="form-control" name="purchesePrice" id="purchesePrice"
                                    placeholder="Purchese Price" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="battery-make" class="form-label">Quantity</label>
                                <input type="text" class="form-control" name="quantity" id="quantity"
                                    placeholder="Purchese Price" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="battery-make" class="form-label">Tax</label>
                                <input type="text" class="form-control" name="taxSlab" id="taxSlab"
                                    placeholder="Tax" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="battery-make" class="form-label">Net Amount</label>
                                <input type="text" class="form-control" name="netAmount" id="netAmount"
                                    placeholder="Net Amount" readonly>
                            </div>
                         </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="submit" class="btn btn-danger" id="editPurchaseDetailsSubmit">
                            <i class="ti ti-upload me-1"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')

<script>
    $(function() {
        // CSRF
        $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

        $(document).on('click', '.purchasedetails-btn', function () {
            const accessoriesipurchasedetailsId = $(this).data('id');

            $('#accessoriesipurchasedetailsId').val(accessoriesipurchasedetailsId);
            clearItemFields();
            $('#itemCode').val('');
        });

        // ======================= ITEM CODE CHECK AJAX ============================
        $('#itemCode').on('change', function () {
            let itemCode = $(this).val().trim();
            let id = $('#accessoriesipurchasedetailsId').val();

            if (itemCode.length === 0) {
                clearItemFields();
                return;
            }

            $.ajax({
                url: `/employee/accountant/accessories-item/check-code/${id}/${itemCode}`,
                type: "GET",
                success: function (res) {
                    if (res.status === true) {

                        // auto fill data
                        $('#itemName').val(res.data.itemName);
                        $('#HSNCode').val(res.data.HSNCode);
                        $('#unit').val(res.data.unit);
                        $('#purchesePrice').val(res.data.purchesePrice);
                        $('#quantity').val(res.data.quantity);
                        $('#taxSlab').val(res.data.taxSlab);
                        $('#netAmount').val(res.data.netAmount);

                        $('#itemCode').removeClass('is-invalid').addClass('is-valid');
                        $('#add-itemCode-error').addClass('d-none').text("");
                    }
                    else {
                        clearItemFields();

                        $('#itemCode').removeClass('is-valid').addClass('is-invalid');
                        $('#add-itemCode-error')
                            .removeClass('d-none')
                            .text('Invalid Item Code. Please check again.');
                    }
                },
                error: function () {
                    clearItemFields();
                    $('#itemCode').removeClass('is-valid').addClass('is-invalid');
                    $('#add-itemCode-error')
                        .removeClass('d-none')
                        .text('Error checking item code.');
                }
            });
        });

        // Clear all item fields
        function clearItemFields() {
            $('#itemName, #HSNCode, #unit, #purchesePrice, #quantity, #taxSlab, #netAmount')
                .val('');
        }

        // ========== Edit finance Validation & AJAX ==========
        $('#addPurchaseDetailsForm').validate({
            rules: {
                itemCode: { required: true },
            },
            messages: {
                itemCode: { required: "Please enter item code" },
            
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                    else error.insertAfter(element);
                }
            },
            highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
            unhighlight: function(el){
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                // ensure id present
                const accessoriesipurchasedetailsId = $('#accessoriesipurchasedetailsId').val();
                if (!accessoriesipurchasedetailsId) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/employee/accountant/accessories-purchase-item/update/${accessoriesipurchasedetailsId}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function(){ $('#editPurchaseDetailsSubmit').prop('disabled', true); },
                    success: function(res){
                        $('#purchaseDetailsModal').modal('hide');
                        $('#addPurchaseDetailsForm')[0].reset();
                        $('#addPurchaseDetailsForm').validate().resetForm();
                        $('#addPurchaseDetailsForm .is-valid, #addPurchaseDetailsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                        else { window.toastr?.success('Purchase Details updated') || alert('Purchase Details updated'); }

                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    },
                    error: function (xhr) {
                        // --------------------------------------------------------------
                        // 1. Reset any previous custom error containers
                        // --------------------------------------------------------------
                        $('#addPurchaseDetailsForm')
                            .find('.invalid-feedback')
                            .addClass('d-none')
                            .text('');

                        // --------------------------------------------------------------
                        // 2. Laravel Validation Errors (422)
                        // --------------------------------------------------------------
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;

                            Object.keys(errs).forEach(function (fieldName) {
                                const message = errs[fieldName][0];               // first error message
                                const $input  = $(`[name="${fieldName}"]`);       // the <input>/<select>

                                if ($input.length) {
                                    // ---- mark input as invalid ----
                                    $input.removeClass('is-valid').addClass('is-invalid');

                                    // ---- try to put message in the custom <div id="add-{id}-error"> ----
                                    const inputId = $input.attr('id') || fieldName;
                                    const $target = $(`#add-${inputId}-error`);

                                    if ($target.length) {
                                        $target
                                            .removeClass('d-none')
                                            .text(message);
                                    } else {
                                        // ---- fallback: insert a small red span right after the input ----
                                        const $fallback = $(`<span class="invalid-feedback d-block">${message}</span>`);
                                        $input.after($fallback);
                                    }
                                }
                            });

                            // Optional: scroll to first error
                            const $firstError = $('#addPurchaseDetailsForm .is-invalid').first();
                            if ($firstError.length) {
                                $('html, body').animate({
                                    scrollTop: $firstError.offset().top - 150
                                }, 300);
                            }
                        }
                        // --------------------------------------------------------------
                        // 3. Any other error (500, 404, etc.)
                        // --------------------------------------------------------------
                        else {
                            const msg = xhr.responseJSON?.message
                                || xhr.responseText
                                || 'Something went wrong. Please try again.';

                            window.toastr?.error(msg) || alert(msg);
                        }

                        // --------------------------------------------------------------
                        // 4. Re-enable submit button
                        // --------------------------------------------------------------
                        $('#editPurchaseDetailsSubmit').prop('disabled', false);
                    },
                    complete: function(){ $('#editPurchaseDetailsSubmit').prop('disabled', false); }
                });

            } // submitHandler
        }); // edit finance end

        // Add finance validation
        $('#addTransportDetailsForm').validate({
            rules: {
                transportName: {
                    required: true,
                },
                vehicalNo: {
                    required: true,
                },
                mobileNo: {
                    required: true,
                    number: true,
                    minlength: 10, 
                    maxlength: 10 
                },
            },
            messages: {
                transportName: {
                    required: "Please enter Transport Name",
                },
                vehicalNo: {
                    required: "Please enter Vehical No",
                },
                mobileNo: {
                    required: "Please enter Mobile No",
                    number: "Please enter only number",
                    minlength: "Mobile number must be 10 digits",
                    maxlength: "Mobile number must be 10 digits"
                },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#edit-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#edit-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('employee.accountant.accessories-purchase.transport.update') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addTransportDetailsSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-Transport').modal('hide');
                        $('#addTransportDetailsForm .is-valid, #addTransportDetailsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Transport Details added') || alert('Transport Details added');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error adding Transport Details') || alert('Error adding Transport Details');
                        }
                    },
                    complete: function() {
                        $('#addTransportDetailsSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add scheme end

    }); // end ready
</script>
@endpush