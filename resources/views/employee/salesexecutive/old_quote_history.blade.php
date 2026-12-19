@extends('employee.layouts.app')
@section('title', 'Old Quote History')

@php
    $lastModel = null;
    $lastVariantByModel = [];
@endphp

@section('content')
<style>
    .highlight-change {
        background-color: #d1e7dd !important;
        font-weight: 600;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Old Quote History</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.salesexecutive.old-quote.index') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Lead Date</th>
                                <th>Quotation No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Ex-showroom Price</th>
                                <th>Insurance</th>
                                <th>RTO & Registration Charge</th>
                                <th>Ex-Warranty (3 + 2)</th>
                                <th>Hypothecation Charge</th>
                                <th>HSRP Charge</th>
                                <th>Total Amount</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leadhistory as $index => $h)
                                @php
                                    // MODEL CHANGE (compare with last seen model)
                                    $modelChanged = $lastModel !== null && $lastModel != $h->modelName;

                                    // VARIANT CHANGE (compare within same model only)
                                    $variantChanged = false;

                                    if (isset($lastVariantByModel[$h->modelName])) {
                                        $variantChanged = $lastVariantByModel[$h->modelName] != $h->variantName;
                                    }

                                    // अगर model change हुआ तो variant highlight नहीं होगा
                                    if ($modelChanged) {
                                        $variantChanged = false;
                                    }

                                    // UPDATE TRACKING
                                    $lastModel = $h->modelName;
                                    $lastVariantByModel[$h->modelName] = $h->variantName;
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $h->quotationData)->format('d-m-Y') }}</td>
                                    <td>{{ $h->quotationNo }}</td>
                                    <td class="{{ $modelChanged ? 'highlight-change' : '' }}">{{ $h->modelName }}</td>
                                    <td class="{{ $variantChanged ? 'highlight-change' : '' }}">{{ $h->variantName }}</td>
                                    <td>{{ $h->colourName }}</td>

                                    <td>{{ $h->exShowroomPrice }} ({{ $h->exShowroomPriceTax }}%)</td>
                                    <td>{{ $h->insurance }}</td>
                                    <td>{{ $h->RTORegistrationCharge }} ({{ $h->RTORegistrationChargeTax }}%)</td>

                                    <td>{{ $h->exWarranty3_2 }} ({{ $h->exWarranty3_2Tax }}%)</td>
                                    <td>{{ $h->hypothecationCharge }}</td>

                                    <td>{{ $h->hsrpCharge }}</td>

                                    <td>{{ $h->totalAmount }}</td>

                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            <a class="btn btn-sm border me-2 fs-14" a target="_blank"
                                            href="{{ route('employee.download.quotation', [$h->encId, $h->type]) }}">
                                                <i class="ti ti-arrow-down"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">No quote history found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- /Product List -->
    </div>
</div>
@endsection