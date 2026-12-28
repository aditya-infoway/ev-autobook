@extends('layouts.app')
@section('title', 'View Job Card')

@section('content')
<style>
    .jc-label { font-size: 13px; font-weight: 600; color: #003399; text-transform: uppercase;
                border-bottom: 2px solid #e8f0fe; padding-bottom: 4px; margin-bottom: 14px; }
    .jc-data { border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 10px; height: 100%; }
    .jc-data small { display: block; color: #64748b; font-size: 11px; }
    .jc-data b { font-size: 13.5px; word-break: break-word; }
    .jc-thumb { width: 110px; text-align: center; font-size: 11px; color: #64748b; }
    .jc-thumb img { width: 110px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="section-title mb-0">
                Job Card - {{ $jobcard->jobCardNo }}
                @if($record->status)
                    <span class="badge {{ $record->status === 'Closed' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $record->status }}</span>
                @endif
            </div>
            <div class="d-flex gap-2">
                @if($canEdit)
                    <a href="{{ route('job-card.edit', $encryptedId) }}" class="btn btn-primary"><i class="ti ti-edit me-1"></i>Edit</a>
                @endif
                <a href="{{ route('job-card.pdf', $encryptedId) }}" target="_blank" class="btn btn-outline-primary"><i class="ti ti-printer me-1"></i>Print</a>
                <a href="{{ route('job-card') }}" class="btn btn-secondary"><i class="ti ti-arrow-left me-1"></i>Back</a>
            </div>
        </div>

        @php
            $sections = [
                'Job Card' => [
                    'Job Card No' => $jobcard->jobCardNo,
                    'Date'        => $jobcard->jobCardDate,
                    'Time'        => $jobcard->jobCardTime,
                    'Party Name'  => $jobcard->accountName,
                    'Mobile No'   => $jobcard->mobileNo,
                    'City'        => $jobcard->cityName,
                    'DMS No'      => $record->dmsNo,
                    'DMS Date'    => $dmsDate,
                ],
                'Vehicle' => [
                    'Model'           => $jobcard->modelName,
                    'Variant'         => $jobcard->variantName,
                    'Colour'          => $jobcard->colourName,
                    'Registration No' => $jobcard->registrationNo,
                    'KM Reading'      => $jobcard->kms,
                    'Chassis No'      => $jobcard->chassisNo,
                    'Battery No'      => $jobcard->batteryNo,
                    'Motor No'        => $jobcard->motorNo,
                    'Charger No'      => $jobcard->chargerNo,
                ],
                'Gate Pass'     => $gatePass['info'] ?? [],
                'Checklist'     => $gatePass['checklist'] ?? [],
                'Customer Data' => $customerDetails,
            ];
        @endphp

        @foreach($sections as $title => $items)
            @if($items)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="jc-label">{{ $title }}</div>
                        <div class="row g-2">
                            @foreach($items as $label => $value)
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="jc-data">
                                        <small>{{ $label }}</small>
                                        <b>{{ $value === null || $value === '' ? '—' : $value }}</b>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        <div class="card mb-3">
            <div class="card-body">
                <div class="jc-label">Service Details</div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light">
                            <tr><th>#</th><th>Customer Voice</th><th>Complaint</th><th>Solution</th></tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $service->customerVoice }}</td>
                                    <td>{{ $service->complaintName }}</td>
                                    <td>{{ $service->solutionName }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No service</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @php
            // check point images, sirf is job card ki voices ki
            $checkImages = [];
            foreach (collect($voiceRows)->unique('customervoiceId') as $row) {
                foreach ($gatePass['checkpoints'][$row['customervoiceId']] ?? [] as $point) {
                    foreach ($point['images'] as $n => $url) {
                        $checkImages[] = ['label' => $row['voiceText'] . ' - ' . $point['type'] . ' ' . ($n + 1), 'url' => $url];
                    }
                }
            }

            $imageSections = [
                'DMS Proof'          => $record->dmsProof ? [['label' => 'DMS Proof', 'url' => asset($record->dmsProof)]] : [],
                'Gate Pass Images'   => $gatePass['images'] ?? [],
                'Check Point Images' => $checkImages,
            ];
        @endphp

        @foreach($imageSections as $title => $images)
            @if($images)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="jc-label">{{ $title }}</div>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($images as $image)
                                <a class="jc-thumb" href="{{ $image['url'] }}" target="_blank">
                                    @if(str_ends_with(strtolower($image['url']), '.pdf'))
                                        <i class="ti ti-file-type-pdf d-block fs-1"></i>
                                    @else
                                        <img src="{{ $image['url'] }}" alt="{{ $image['label'] }}">
                                    @endif
                                    <div>{{ $image['label'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection