@extends('employee.layouts.app')
@section('title', 'Spare Part Purchese Items')

@section('content')
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Spare Part Purchese Items</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.workshopmanager.purchase-spare-part-register') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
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
                            <th>Serial No</th>
                            <th>Part Type</th>
                            <th>Brand</th>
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
                                <td>{{ $item['serialNo'] }}</td>
                                <td>{{ $item['partTypeName'] }}</td>
                                <td>{{ $item['brandName'] }}</td>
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
                    <input type="hidden" name="sparepartpurchasedetailsId" id="sparepartpurchasedetailsId">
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
            const sparepartpurchasedetailsId = $(this).data('id');

            $('#sparepartpurchasedetailsId').val(sparepartpurchasedetailsId);
            clearItemFields();
            $('#itemCode').val('');
        });

        // ======================= ITEM CODE CHECK AJAX ============================
        $('#itemCode').on('change', function () {
            let itemCode = $(this).val().trim();
            let id = $('#sparepartpurchasedetailsId').val();

            if (itemCode.length === 0) {
                clearItemFields();
                return;
            }

            $.ajax({
                url: `/employee/workshop-manager/spare-part-item/check-code/${id}/${itemCode}`,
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
                const sparepartpurchasedetailsId = $('#sparepartpurchasedetailsId').val();
                if (!sparepartpurchasedetailsId) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/employee/workshop-manager/spare-part-purchase-item/update/${sparepartpurchasedetailsId}`,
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

    }); // end ready
</script>
@endpush