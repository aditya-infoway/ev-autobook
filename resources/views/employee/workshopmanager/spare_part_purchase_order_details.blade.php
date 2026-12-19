@extends('employee.layouts.app')
@section('title', 'Spare Part Purchase Order Details')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">

        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">
                    Purchase Order Details
                    <span class="badge {{ $orderStatus === 'Verified' ? 'bg-success' : 'bg-warning' }} ms-2">{{ $orderStatus }}</span>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.workshopmanager.spare-part-purchase-order') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        {{-- Order info --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3"><div class="text-muted small">Order No</div><div class="fw-bold">{{ $order->orderNo }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Order Date</div><div class="fw-bold">{{ $order->orderDate }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Supplier</div><div class="fw-bold">{{ $order->accountName }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Location</div><div class="fw-bold">{{ $order->branchName }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Total Ordered Qty</div><div class="fw-bold">{{ $totals['ordered'] + 0 }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Verified Qty</div><div class="fw-bold text-success">{{ $totals['verified'] + 0 }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Pending Qty</div><div class="fw-bold text-danger">{{ $totals['pending'] + 0 }}</div></div>
                    <div class="col-md-3"><div class="text-muted small">Grand Total</div><div class="fw-bold">₹ {{ number_format($order->groundTotal, 2) }}</div></div>
                    @if($order->narration)
                    <div class="col-12"><div class="text-muted small">Narration</div><div>{{ $order->narration }}</div></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Item wise status --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Item Wise Status</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Item Code</th>
                                <th>HSN Code</th>
                                <th>Unit</th>
                                <th class="text-center">Ordered</th>
                                <th class="text-center">Purchased</th>
                                <th class="text-center">Verified</th>
                                <th class="text-center">Pending</th>
                                <th class="text-end">Rate</th>
                                <th class="text-center">GST %</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($items as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $item->itemName }}</td>
                                <td>{{ $item->codeNo }}</td>
                                <td>{{ $item->HSNCode }}</td>
                                <td>{{ $item->unit }}</td>
                                <td class="text-center">{{ $item->quantity + 0 }}</td>
                                <td class="text-center">{{ $item->purchasedQty + 0 }}</td>
                                <td class="text-center text-success fw-bold">{{ $item->verifiedQty + 0 }}</td>
                                <td class="text-center text-danger fw-bold">{{ $item->pendingQty + 0 }}</td>
                                <td class="text-end">{{ number_format($item->purchasePrice, 2) }}</td>
                                <td class="text-center">{{ $item->gstPercent + 0 }}%</td>
                                <td class="text-center">
                                    @if($item->status === 'Verified')
                                        <span class="badge bg-success">Verified</span>
                                    @elseif($item->status === 'Partial')
                                        <span class="badge bg-info">Partial</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="12" class="text-center text-muted">No items found</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Purchase / inward history --}}
        <div class="card">
            <div class="card-header fw-bold">Purchase &amp; Inward History</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Item Code</th>
                                <th>Bill No</th>
                                <th>Purchase Bill No</th>
                                <th>Purchase Date</th>
                                <th>Serial No</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Status</th>
                                <th>Inward Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($history as $i => $h)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $h->itemName }}</td>
                                <td>{{ $h->codeNo }}</td>
                                <td>{{ $h->billNo }}</td>
                                <td>{{ $h->purchaseBillNo }}</td>
                                <td>{{ $h->purchaseDate }}</td>
                                <td>{{ $h->serialNo }}</td>
                                <td class="text-center">{{ $h->quantity + 0 }}</td>
                                <td class="text-center">
                                    @if($h->inWardStatus == 1)
                                        <span class="badge bg-success">Verified</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $h->inWardDate }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted">No purchase made against this order yet</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection