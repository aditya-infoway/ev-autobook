@extends('employee.layouts.app')
@section('title', 'Stock Approval Details')

@section('content')
<style>
    .detail-card { background:#fff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.07); margin-bottom:24px; overflow:hidden; }
    .detail-card-header { background:linear-gradient(135deg,#003399 0%,#0244c7 100%); color:#fff; padding:14px 20px; font-weight:600; font-size:15px; display:flex; align-items:center; gap:8px; }
    .info-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); }
    .info-item { padding:14px 20px; border-bottom:1px solid #f0f0f0; border-right:1px solid #f0f0f0; }
    .info-label { font-size:11px; text-transform:uppercase; letter-spacing:.5px; color:#888; font-weight:600; margin-bottom:4px; }
    .info-value { font-size:14px; font-weight:600; color:#222; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="page-header mb-3">
            <div class="page-title">
                <div class="section-title mb-0">Stock Approval Details</div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.salesmanager.vehicle-stock-approval') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        {{-- Transfer Information --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="ti ti-transfer"></i>
                Transfer Information &nbsp;
                <span class="badge bg-light text-dark ms-2">{{ $transfer->stockTransferCode }}</span>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Transfer Code</div>
                    <div class="info-value">{{ $transfer->stockTransferCode }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Transfer Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($transfer->date)->format('d-m-Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Entry Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($transfer->entryDate)->format('d-m-Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Branch Name</div>
                    <div class="info-value">{{ $transfer->branchName ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Branch Code</div>
                    <div class="info-value">{{ $transfer->branchCode ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Owner Name</div>
                    <div class="info-value">{{ $transfer->accountName ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Mobile No</div>
                    <div class="info-value">{{ $transfer->mobileNo ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $transfer->address1 ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Total Vehicles</div>
                    <div class="info-value text-primary">{{ $items->count() }}</div>
                </div>
            </div>
        </div>

        {{-- Stock Verification --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="ti ti-checklist"></i>
                {{ $isApproved ? 'Approved Vehicles' : 'Stock Verification' }}
                <span class="badge bg-light text-dark ms-2" id="verifyCounter">
                    @if($isApproved)
                        {{ $items->count() }} Approved
                    @else
                        {{ $items->where('superAdminVerify', 1)->count() }} / {{ $items->count() }} Verified
                    @endif
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Item Name</th>
                            <th>Model</th>
                            <th>Variant</th>
                            <th>Colour</th>
                            <th>Chassis No</th>
                            <th>Battery No</th>
                            <th>Motor No</th>
                            <th class="text-end">Dealer Price</th>
                            <th class="text-center">Status</th>
                            @if($isApproved)
                                <th>Verify By</th>
                                <th>Verify Type</th>
                                <th>Verify Date & Time</th>
                            @else
                                <th class="text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->itemName ?? '-' }}</td>
                            <td>{{ $row->modelName ?? '-' }}</td>
                            <td>{{ $row->variantName ?? '-' }}</td>
                            <td>{{ $row->colourName ?? '-' }}</td>
                            <td>{{ $row->chassisNo ?? '-' }}</td>
                            <td>{{ $row->batteryNo ?? '-' }}</td>
                            <td>{{ $row->motorNo ?? '-' }}</td>
                            <td class="text-end">{{ number_format((float)($row->dealerPrice ?? 0), 2) }}</td>
                             <td class="text-center status-cell">
                                @if($row->superAdminVerify == 1)
                                    <span class="badge bg-success">Verified</span>
                                @elseif($row->superAdminVerify == 2)
                                    <span class="badge bg-danger" title="{{ $row->rejectReason }}">Rejected</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            @if($isApproved)
                                <td>{{ $row->verifyByName ?? '-' }}</td>
                                <td>{{ $row->stockApprovalType ?? '-' }}</td>
                                <td>{{ $row->verifyTime ?? '-' }}</td>
                            @else
                                <td class="text-center verify-cell">
                                    @if($row->superAdminVerify == 1)
                                        <button type="button" class="btn btn-sm border" disabled>
                                            <i class="fa-regular fa-circle-check text-success"></i>
                                        </button>
                                    @elseif($row->superAdminVerify == 2)
                                        <button type="button" class="btn btn-sm border" disabled>
                                            <i class="fa-regular fa-circle-xmark text-danger"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success superVerifyBtn"
                                                data-url="{{ route('employee.salesmanager.vehicle-stock-transfer.verify-item', Crypt::encryptString((string)$row->id)) }}"
                                                title="Verify Stock">
                                            <i class="fa-regular fa-circle-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger superRejectBtn"
                                                data-url="{{ route('employee.salesmanager.vehicle-stock-approval.reject-item', Crypt::encryptString((string)$row->id)) }}"
                                                title="Reject Stock">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                        </button>
                                    @endif
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="11" class="text-center text-muted">No items found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const totalItems = {{ $items->count() }};

    function refreshCounter() {
        const verified = $('.status-cell .badge.bg-success').length;
        const rejected = $('.status-cell .badge.bg-danger').length;
        $('#verifyCounter').text(verified + ' / ' + totalItems + ' Verified' + (rejected ? ' | ' + rejected + ' Rejected' : ''));
        return verified + rejected;
    }

    $(document).on('click', '.superVerifyBtn', function () {
        const $btn = $(this);

        Swal.fire({
            title: 'Verify Vehicle?',
            text: 'Once verified, this vehicle will be visible in the branch panel.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Verify',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#003399',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (!result.isConfirmed) return;

            $btn.prop('disabled', true);

            $.ajax({
                url: $btn.data('url'),
                type: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (res) {
                    toastr.success(res.message || 'Vehicle verified successfully.');

                    const $row = $btn.closest('tr');
                    $row.find('.status-cell').html('<span class="badge bg-success">Verified</span>');
                    $row.find('.verify-cell').html(
                        '<button type="button" class="btn btn-sm border" disabled>' +
                        '<i class="fa-regular fa-circle-check text-success"></i></button>'
                    );

                    // saare verify ho gaye to list par wapas bhejo (pending list se ye transfer hat chuka hoga)
                    if (refreshCounter() === totalItems) {
                        setTimeout(() => { window.location.href = "{{ route('employee.salesmanager.vehicle-stock-approval') }}"; }, 800);
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false);
                    toastr.error(xhr.responseJSON?.message || 'Failed to verify the vehicle.');
                }
            });
        });
    });

    $(document).on('click', '.superRejectBtn', function () {
        const $btn = $(this);

        Swal.fire({
            title: 'Reject Vehicle?',
            text: 'This vehicle will go back to main stock. Please enter the reason.',
            icon: 'warning',
            input: 'textarea',
            inputPlaceholder: 'Enter reject reason...',
            inputAttributes: { maxlength: 500 },
            showCancelButton: true,
            confirmButtonText: 'Yes, Reject',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            inputValidator: (value) => {
                if (!value || !value.trim()) return 'Reject reason is required';
            }
        }).then((result) => {
            if (!result.isConfirmed) return;

            const reason = result.value.trim();
            $btn.closest('td').find('button').prop('disabled', true);

            $.ajax({
                url: $btn.data('url'),
                type: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content'), reason: reason },
                success: function (res) {
                    toastr.success(res.message || 'Vehicle rejected successfully.');

                    const $row = $btn.closest('tr');
                    $row.find('.status-cell').html('<span class="badge bg-danger"></span>');
                    $row.find('.status-cell .badge').text('Rejected').attr('title', reason);
                    $row.find('.verify-cell').html(
                        '<button type="button" class="btn btn-sm border" disabled>' +
                        '<i class="fa-regular fa-circle-xmark text-danger"></i></button>'
                    );

                    if (refreshCounter() === totalItems) {
                        setTimeout(() => { window.location.href = "{{ route('employee.salesmanager.vehicle-stock-approval') }}"; }, 800);
                    }
                },
                error: function (xhr) {
                    $btn.closest('td').find('button').prop('disabled', false);
                    const msg = xhr.responseJSON?.message
                        || (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors)[0][0] : null)
                        || 'Failed to reject the vehicle.';
                    toastr.error(msg);
                }
            });
        });
    });
});
</script>
@endpush