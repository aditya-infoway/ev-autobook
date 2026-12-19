@extends('employee.layouts.app')
@section('title', 'Active Event')

@section('content')
<style>
    #add-lead .modal-content {
        max-height: 95vh !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }
    .nav-tabs .nav-link {
        border: 1px solid #E20A17;
        color: #E20A17;
    }
    .nav-tabs .nav-link:hover {
        border: 1px solid #E20A17;
        color: #E20A17;
    }
    .modal-body .nav-tabs .nav-link.active {
        border: none;
        /* border-bottom: 3px solid var(--primary-color); */
        background-color: #E20A17;
        color: white;
        border-radius: 5px;
    }

    /* ── Photo Modal Styles ──────────────────────────── */
    #addPhotoModal .modal-dialog { max-width: 700px; }
    #addPhotoModal .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(6,63,106,.15);
    }
    #addPhotoModal .modal-body  { padding: 1.5rem; background: #fff; }
    #addPhotoModal .modal-footer {
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        padding: .9rem 1.5rem;
    }
 
    /* Drop-zone */
    .photo-dropzone {
        border: 2.5px dashed #ccc;
        border-radius: 12px;
        background: #f8f9fa;
        text-align: center;
        padding: 2rem 1rem;
        cursor: pointer;
        transition: border-color .25s, background .25s, transform .15s;
        user-select: none;
    }
    .photo-dropzone:hover,
    .photo-dropzone.drag-over {
        border-color: #E20A17;
        background: #fff0f0;
        transform: scale(1.01);
    }
    .photo-dropzone .dz-icon {
        font-size: 2.4rem;
        color: #E20A17;
        margin-bottom: .4rem;
        display: block;
        transition: transform .3s;
    }
    .photo-dropzone:hover .dz-icon { transform: translateY(-4px); }
    .photo-dropzone p { margin: 0; color: #6c757d; font-size: .88rem; line-height: 1.5; }
    .photo-dropzone strong { color: #E20A17; }
    #photoFileInput { display: none; }
    #videoFileInput { display: none; }
 
    /* File count badge */
    .file-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #063f6a;
        color: #fff;
        border-radius: 20px;
        padding: 4px 14px;
        font-size: .78rem;
        font-weight: 600;
        margin-top: .6rem;
    }
 
    /* Preview grid */
    .photo-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
        gap: 10px;
        margin-top: 1rem;
    }
    .preview-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #e9ecef;
        aspect-ratio: 1 / 1;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
        animation: popIn .22s ease both;
    }
    @keyframes popIn {
        from { opacity: 0; transform: scale(.8); }
        to   { opacity: 1; transform: scale(1); }
    }
    .preview-card img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
    }
    .preview-card .card-overlay {
        position: absolute; inset: 0;
        background: rgba(0,0,0,.45);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity .2s;
    }
    .preview-card:hover .card-overlay { opacity: 1; }
    .preview-card .btn-remove {
        background: #E20A17; border: none; color: #fff;
        border-radius: 50%; width: 28px; height: 28px;
        font-size: .8rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: transform .2s, background .2s;
    }
    .preview-card .btn-remove:hover { background: #b80812; transform: scale(1.15); }
    .preview-card .card-caption {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,.6));
        color: #fff; font-size: .62rem;
        padding: 4px 5px 3px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
 
    /* Progress */
    .upload-progress-wrap { margin-top: 1rem; display: none; }
    .upload-progress-wrap .progress { height: 8px; border-radius: 4px; }
    .upload-progress-wrap .progress-bar {
        background: linear-gradient(90deg, #E20A17, #b80812);
        transition: width .3s ease;
    }
 
    /* Submit btn */
    #submitPhotosBtn {
        background: linear-gradient(135deg, #E20A17 0%, #b80812 100%);
        border: none; color: #fff;
        padding: 10px 20px; border-radius: 8px;
        font-weight: 600; font-size: .9rem;
        display: inline-flex; align-items: center; gap: 6px;
        transition: opacity .2s, transform .15s;
    }
    #submitPhotosBtn:hover:not(:disabled) { opacity: .87; transform: translateY(-1px); }
    #submitPhotosBtn:disabled { opacity: .5; cursor: not-allowed; }

    #submitVideoBtn {
        background: linear-gradient(135deg, #E20A17 0%, #b80812 100%);
        border: none; color: #fff;
        padding: 10px 20px; border-radius: 8px;
        font-weight: 600; font-size: .9rem;
        display: inline-flex; align-items: center; gap: 6px;
        transition: opacity .2s, transform .15s;
    }
    #submitVideoBtn:hover:not(:disabled) { opacity: .87; transform: translateY(-1px); }
    #submitVideoBtn:disabled { opacity: .5; cursor: not-allowed; }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Active Event</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <input type="text" class="form-control date-range reportdategrange">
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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="eventTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Event Name</th>
                                <th>Event Start Date</th>
                                <th>Event End Date</th>
                                <th>Location</th>
                                <th>Event Day</th>
                                <th>Enquiry</th>
                                <th>Test Drive</th>
                                <th>Booking</th>
                                <th>Sales</th>
                                <th>Action</th>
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

<div class="modal fade" id="add-lead">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Step 1 -->
            <div class="modalStep" id="step1">
                <form id="leadForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Lead Details</h5>
                        <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" class="form-control" name="customerName" id="customerName" placeholder="Customer Name">
                                <input type="hidden" name="eventId" id="eventId">
                                <div id="add-customerName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Mobile No.</label>
                                <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No">
                                <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" id="address" placeholder="Address"></textarea>
                                <div id="add-address-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select City</label>
                                <select class="form-select select2" id="cityId" name="cityId">
                                    <option value="">Select City</option>
                                    @foreach($citys as $city)
                                        <option value="{{ $city->id }}"> {{ $city->cityName }} </option>
                                    @endforeach
                                </select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Model</label>
                                <select class="form-select select2" id="modelsId" name="modelsId">
                                    <option value="">Select Variant</option>
                                    @foreach($modelsList as $models)
                                    <option value="{{ $models->id }}"> {{ $models->modelName }} </option>
                                    @endforeach
                                </select>
                                <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Variant</label>
                                <select class="form-select select2" name="variantId" id="variantId">
                                    <option value="">Select Variant</option>
                                </select>
                                <div id="add-variantId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Colour</label>
                                <select class="form-select select2" name="colourId" id="colourId">
                                    <option value="">Select Colour</option>
                                </select>
                                <div id="add-colourId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Enquiry Source</label>
                                <select class="form-select select2" name="enquirysourceId" id="enquirysourceId">
                                    <option value="">Select Enquiry Source</option>
                                    @foreach($enquirysourceList as $enquirysource)
                                        <option value="{{ $enquirysource->id }}">{{ $enquirysource->source }}</option>
                                    @endforeach
                                </select>
                                <div id="add-enquirysourceId-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-danger" id="leadSaveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
             <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-camera"></i>
                    Upload Event Photos
                </h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
            </div>
 
            <form id="photoUploadForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                {{-- plain event id stored here when button clicked --}}
                <input type="hidden" name="eventId" id="photoEventId">
 
                <div class="modal-body">
 
                    {{-- Drop-zone --}}
                    <div class="photo-dropzone" id="photoDropzone">
                        <i class="fa-solid fa-cloud-arrow-up dz-icon"></i>
                        <p>
                            <strong>Click to browse</strong> or drag &amp; drop images here<br>
                            <small>JPG, PNG, WEBP, GIF &mdash; max 5 MB each &mdash; up to 20 files</small>
                        </p>
                        <input type="file" id="photoFileInput" name="images[]" accept="image/*" multiple>
                    </div>
 
                    {{-- File count badge --}}
                    <div class="text-center">
                        <span class="file-count-badge d-none" id="fileCountBadge">
                            <i class="fa-solid fa-images"></i>
                            <span id="fileCountText">0 photos selected</span>
                        </span>
                    </div>
 
                    {{-- Preview grid --}}
                    <div class="photo-preview-grid" id="photoPreviewGrid"></div>
 
                    {{-- Progress bar --}}
                    <div class="upload-progress-wrap" id="uploadProgressWrap">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted fw-semibold">Uploading…</small>
                            <small id="progressPercent" class="text-muted">0%</small>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" id="uploadProgressBar" role="progressbar" style="width:0%"></div>
                        </div>
                    </div>
 
                </div>
 
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="submitPhotosBtn" disabled>
                        <i class="fa-solid fa-upload"></i> Upload Photos
                    </button>
                </div>
 
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-video"></i>
                    Upload Event Video
                </h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
            </div>

            <form id="videoUploadForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="eventId" id="videoEventId">

                <div class="modal-body">

                    <div class="photo-dropzone" id="videoDropzone">
                        <i class="fa-solid fa-cloud-arrow-up dz-icon"></i>
                        <p>
                            <strong>Click to browse</strong> or drag &amp; drop a video here<br>
                            <small>MP4, MOV, AVI, MKV, WEBM &mdash; max 50 MB &mdash; only 1 file</small>
                        </p>
                        <input type="file" id="videoFileInput" name="video" accept="video/*">
                    </div>

                    <div class="text-center">
                        <span class="file-count-badge d-none" id="videoFileBadge">
                            <i class="fa-solid fa-film"></i>
                            <span id="videoFileText"></span>
                        </span>
                    </div>

                    {{-- Preview --}}
                    <div id="videoPreviewWrap" class="mt-3 d-none">
                        <div class="position-relative d-inline-block">
                            <video id="videoPreviewPlayer" controls style="max-width:100%; max-height:260px; border-radius:10px;"></video>
                            <button type="button" id="removeVideoBtn" class="btn-remove" style="position:absolute; top:8px; right:8px;">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>

                    <div class="upload-progress-wrap" id="videoUploadProgressWrap">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted fw-semibold">Uploading…</small>
                            <small id="videoProgressPercent" class="text-muted">0%</small>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" id="videoUploadProgressBar" role="progressbar" style="width:0%"></div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="submitVideoBtn" disabled>
                        <i class="fa-solid fa-upload"></i> Upload Video
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addExpanseModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Expanse</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addExpanseForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="eventId" id="expanseEventId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Expanse Name</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Expanse Name" name="expanseName" id="expanseName">
                            <div id="add-expanseName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Expanse Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="expanseDate" name="expanseDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-expanseDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Activity Name</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Activity Name" name="eventName" id="eventName" readonly>
                            <div id="add-eventName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Expanse Amount</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Expanse Amount" name="expanseAmount" id="expanseAmount">
                            <div id="add-expanseAmount-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Expanse Bill Upload</label>
                            <input type="file" class="form-control dark-border require-feild"
                                name="expanseBill" id="expanseBill" accept="image/*">
                            <div id="add-expanseBill-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="status" value="Paid" checked>
                                    <label class="form-check-label">Paid</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="status" value="Unpaid">
                                    <label class="form-check-label">Unpaid</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Narration</label>
                            <textarea class="form-control dark-border require-feild"
                                placeholder="Enter Narration" name="narration" id="expanseNarration"></textarea>
                            <div id="add-expanseNarration-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addExpanseSubmitBtn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // --------------------------------------------------
    // DATE RANGE PICKER
    // --------------------------------------------------
    if ($('.reportdategrange').length > 0) {

            const fy = getFinancialYearRange();

            var start = fy.start;
            var end = fy.end;

            // set input field text
            function updateDateDisplay(start, end) {
                $('.reportdategrange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
            }

            $('.reportdategrange').daterangepicker({
                startDate: start,
                endDate: end,
                locale: { format: 'DD-MM-YYYY' },
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1,'days'), moment().subtract(1,'days')],
                    'Last 7 Days': [moment().subtract(6,'days'), moment()],
                    'Last 30 Days': [moment().subtract(29,'days'), moment()],
                    'This Month': [moment().startOf('month'), moment()],
                    'Last Month': [
                        moment().subtract(1,'month').startOf('month'),
                        moment().subtract(1,'month').endOf('month')
                    ],
                    'This Year': [fy.start, fy.end]
                }
            }, updateDateDisplay);

            updateDateDisplay(start, end);
        }

    // --------------------------------------------------
    // ON APPLY DATE RANGE
    // --------------------------------------------------
    $('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {

        table.ajax.reload();
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#eventTable')) {
        $('#eventTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#eventTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesexecutive.active-event.data') }}",
            data: function (d) {
                const drp = $('.reportdategrange').data('daterangepicker');

                d.startDate = drp.startDate.format('YYYY-MM-DD');
                d.endDate   = drp.endDate.format('YYYY-MM-DD');
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'eventName', name: 'eventName' },
            { data: 'eventStartDate', name: 'eventStartDate' },
            { data: 'eventEndDate', name: 'eventEndDate' },
            { data: 'eventLocation', name: 'eventLocation' },
            { data: 'dayOfActivity', name: 'dayOfActivity' },
            { data: 'enquiry', name: 'enquiry' },
            { data: 'testDrive', name: 'testDrive' },
            { data: 'booking', name: 'booking' },
            { data: 'sales', name: 'sales' },
            { data: null, orderable:false, searchable:false, className:'',
              render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    return `
                    <div class="btn-column">
                        <button class="btn btn-outline-theme btn-sm mb-1 payment-btn" type="button"
                            data-bs-toggle="modal"data-bs-target="#add-lead" data-id="${enc}" data-eventid="${row.id}">
                            <i class="fa-solid fa-plus"></i>
                            Add Lead
                        </button>
                        <button class="btn btn-outline-theme btn-sm add-photo-btn" type="button"
                            data-bs-toggle="modal" data-bs-target="#addPhotoModal"
                            data-eventid="${row.id}">
                            <i class="fa-solid fa-camera"></i> Add Photo
                        </button>
                        <button class="btn btn-outline-theme btn-sm add-video-btn" type="button"
                            data-bs-toggle="modal" data-bs-target="#addVideoModal"
                            data-eventid="${row.id}">
                            <i class="fa-solid fa-video"></i> Add Video
                        </button>
                        <button class="btn btn-outline-theme btn-sm add-expanse-btn" type="button"
                            data-bs-toggle="modal" data-bs-target="#addExpanseModal"
                            data-eventid="${row.id}" data-eventname="${row.eventName}">
                            <i class="fa-solid fa-plus"></i> Add Expanse
                        </button>
                    </div>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10,25,50,100],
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

    $(document).on('click', '.payment-btn', function () {

        let eventId = $(this).data('eventid');

        $('#eventId').val(eventId);
    });

    $(document).on('click', '.add-photo-btn', function () {
        $('#photoEventId').val($(this).data('eventid'));
    });

    $(document).on('click', '.add-video-btn', function () {
        $('#videoEventId').val($(this).data('eventid'));
    });

    $(document).on('click', '.add-expanse-btn', function () {
        $('#expanseEventId').val($(this).data('eventid'));
        $('#eventName').val($(this).data('eventname'));
    });

    // variant list get
    $('#modelsId').on('change', function() {

        const modelsId = $(this).val();

        // Reset state and city selectors
        $('#variantId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');


        if (!modelsId) {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('employee.variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {
            let html = '<option value="">Select variant</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}">${v.variantName}</option>`;
            });
            $('#variantId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#variantId').html('<option value="">Select variant</option>').trigger('change.select2');
        });
    });

    // When variant changes -> load colour
    $('#variantId').on('change', function() {
        const variantId = $(this).val();
        $('#colourId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!variantId) {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('employee.colour.list') }}?variantId=" + variantId,
            method: 'GET',
            dataType: 'json'
        }).done(function(cities) {
            let html = '<option value="">Select Colour</option>';
            cities.forEach(function(c) {
                html += `<option value="${c.id}">${c.colourName}</option>`;
            });
            $('#colourId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load cities.");
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
        });
    });

    // Add validation
    $('#leadForm').validate({
        rules: {
            customerName: {
                required: true
            },
            address: {
                required: true
            },
            cityId: {
                required: true
            },
            modelsId: {
                required: true
            },
            variantId: {
                required: true
            },
            colourId: {
                required: true
            },
            enquirysourceId: {
                required: true
            },
            mobileNo: { 
                required: true, 
                number: true, 
                minlength: 10, 
                maxlength: 10  
            },
        },
        messages: {
            customerName: {
                required: "Please enter customer name"
            },
            address: {
                required: "Please enter Address"
            },
            cityId: {
                required: "Please selec City"
            },
            modelsId: {
                required: "Please selec Model"
            },
            variantId: {
                required: "Please selec Variant"
            },
            colourId: {
                required: "Please selec colour"
            },
            enquirysourceId: {
                required: "Please selec enquiry source"
            },
            mobileNo: { 
                required: "Please enter mobile no", 
                number: "Please enter only number", 
                minlength: "Mobile number must be exactly 10 digits", 
                maxlength: "Mobile number must be exactly 10 digits"  
            },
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
                error.insertAfter(element);
            }
        },
        highlight: function(el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('employee.salesexecutive.create-lead.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#leadSaveBtn').prop('disabled', true);
                },
                success: function(res) {
                    $("#add-lead").modal("hide");

                    // Reset all forms
                    form.reset();

                    // Clear validation
                    $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                    if (typeof table !== "undefined") table.ajax.reload(null, false);

                    if (res?.success) {
                        toastr.success(res.success);
                    } else {
                        toastr.success("Data saved successfully.");
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;

                        Object.keys(errs).forEach(function(field) {
                            const el = $(`[name="${field}"]`);
                            if (el.length) {
                                el.addClass("is-invalid");

                                let errBox = $(`#${el.attr("id")}-error`);
                                if (!errBox.length) {
                                    errBox = $(`<span class="text-danger small"></span>`).insertAfter(el);
                                }
                                errBox.text(errs[field][0]).removeClass("d-none");
                            }
                        });
                    } else {
                        toastr.error("Something went wrong.");
                    }
                },

                complete: function() {
                    $("#leadSaveBtn").prop("disabled", false);
                }
            });
        } // submitHandler
    });

    // ════════════════════════════════════════════════════════
    // PHOTO UPLOAD MODAL – pure JS (outside jQuery ready)
    // ════════════════════════════════════════════════════════

    let selectedFiles = []; // { file, objectUrl }
 
    const dropzone    = document.getElementById('photoDropzone');
    const fileInput   = document.getElementById('photoFileInput');
    const previewGrid = document.getElementById('photoPreviewGrid');
    const countBadge  = document.getElementById('fileCountBadge');
    const countText   = document.getElementById('fileCountText');
    const submitBtn   = document.getElementById('submitPhotosBtn');
    const progWrap    = document.getElementById('uploadProgressWrap');
    const progBar     = document.getElementById('uploadProgressBar');
    const progPct     = document.getElementById('progressPercent');
 
    const MAX_FILES  = 20;
    const MAX_MB     = 5;
 
    // ── Open file picker ──────────────────────────────────
    dropzone.addEventListener('click', () => fileInput.click());
 
    // ── Drag & drop ───────────────────────────────────────
    dropzone.addEventListener('dragover',  e => { e.preventDefault(); dropzone.classList.add('drag-over'); });
    dropzone.addEventListener('dragleave', ()  => dropzone.classList.remove('drag-over'));
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
        addFiles(e.dataTransfer.files);
    });
 
    // ── File input change ─────────────────────────────────
    fileInput.addEventListener('change', () => { addFiles(fileInput.files); fileInput.value = ''; });
 
    // ── Validate & add files ──────────────────────────────
    function addFiles(list) {
        let skipped = 0;
        Array.from(list).forEach(function (file) {
            if (selectedFiles.length >= MAX_FILES) { skipped++; return; }
            if (!file.type.startsWith('image/')) { toastr.warning('"' + file.name + '" is not an image.'); return; }
            if (file.size > MAX_MB * 1024 * 1024) { toastr.warning('"' + file.name + '" exceeds ' + MAX_MB + ' MB.'); return; }
            selectedFiles.push({ file: file, objectUrl: URL.createObjectURL(file) });
        });
        if (skipped) toastr.info('Max ' + MAX_FILES + ' files allowed. ' + skipped + ' file(s) skipped.');
        renderPreviews();
    }
 
    // ── Render preview grid ───────────────────────────────
    function renderPreviews() {
        previewGrid.innerHTML = '';
        selectedFiles.forEach(function (item, idx) {
            const card = document.createElement('div');
            card.className = 'preview-card';
            card.innerHTML =
                '<img src="' + item.objectUrl + '" alt="" loading="lazy">' +
                '<div class="card-overlay">' +
                    '<button type="button" class="btn-remove" data-index="' + idx + '" title="Remove">' +
                        '<i class="fa-solid fa-xmark"></i>' +
                    '</button>' +
                '</div>' +
                '<div class="card-caption">' + escHtml(item.file.name) + '</div>';
            previewGrid.appendChild(card);
        });
 
        // Remove button events
        previewGrid.querySelectorAll('.btn-remove').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const idx = parseInt(btn.dataset.index);
                URL.revokeObjectURL(selectedFiles[idx].objectUrl);
                selectedFiles.splice(idx, 1);
                renderPreviews();
            });
        });
 
        // Badge & submit state
        const n = selectedFiles.length;
        if (n > 0) {
            countBadge.classList.remove('d-none');
            countText.textContent = n + ' photo' + (n !== 1 ? 's' : '') + ' selected';
            submitBtn.removeAttribute('disabled');
        } else {
            countBadge.classList.add('d-none');
            submitBtn.setAttribute('disabled', true);
        }
    }
 
    // ── Reset modal on close ──────────────────────────────
    function resetModal() {
        selectedFiles.forEach(f => URL.revokeObjectURL(f.objectUrl));
        selectedFiles = [];
        renderPreviews();
        progWrap.style.display = 'none';
        progBar.style.width = '0%';
        progPct.textContent = '0%';
    }
    document.getElementById('addPhotoModal').addEventListener('hidden.bs.modal', resetModal);
 
    // ── Form submit ───────────────────────────────────────
    document.getElementById('photoUploadForm').addEventListener('submit', function (e) {
        e.preventDefault();
 
        if (selectedFiles.length === 0) {
            toastr.warning('Please select at least one photo.');
            return;
        }
 
        // Build FormData from hidden inputs (_token, eventId) + real files
        const fd = new FormData(this);
        fd.delete('images[]');
        selectedFiles.forEach(function (item) { fd.append('images[]', item.file); });
 
        submitBtn.disabled = true;
        progWrap.style.display = 'block';
 
        const xhr = new XMLHttpRequest();
 
        xhr.upload.addEventListener('progress', function (ev) {
            if (ev.lengthComputable) {
                const pct = Math.round((ev.loaded / ev.total) * 100);
                progBar.style.width = pct + '%';
                progPct.textContent = pct + '%';
            }
        });
 
        xhr.addEventListener('load', function () {
            submitBtn.disabled = false;
            try {
                const res = JSON.parse(xhr.responseText);
                if (xhr.status === 201 || xhr.status === 200) {
                    bootstrap.Modal.getInstance(document.getElementById('addPhotoModal')).hide();
                    toastr.success(res.success || 'Photos uploaded successfully!');
                    // reload DataTable if it exists
                    if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#eventTable')) {
                        $('#eventTable').DataTable().ajax.reload(null, false);
                    }
                } else if (xhr.status === 422 && res.errors) {
                    Object.values(res.errors).flat().forEach(m => toastr.error(m));
                } else {
                    toastr.error(res.message || 'Upload failed. Please try again.');
                }
            } catch (err) {
                toastr.error('Unexpected server response.');
            }
        });
 
        xhr.addEventListener('error', function () {
            submitBtn.disabled = false;
            toastr.error('Network error. Please try again.');
        });
 
        xhr.open('POST', "{{ route('employee.salesexecutive.event.photo.store') }}");
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        xhr.send(fd);
    });

    // ════════════════════════════════════════════════════════
    // VIDEO UPLOAD MODAL – single file only
    // ════════════════════════════════════════════════════════

    let selectedVideo = null; // { file, objectUrl }

    const videoDropzone   = document.getElementById('videoDropzone');
    const videoFileInput  = document.getElementById('videoFileInput');
    const videoFileBadge  = document.getElementById('videoFileBadge');
    const videoFileText   = document.getElementById('videoFileText');
    const videoSubmitBtn  = document.getElementById('submitVideoBtn');
    const videoPreviewWrap   = document.getElementById('videoPreviewWrap');
    const videoPreviewPlayer = document.getElementById('videoPreviewPlayer');
    const removeVideoBtn     = document.getElementById('removeVideoBtn');
    const videoProgWrap   = document.getElementById('videoUploadProgressWrap');
    const videoProgBar    = document.getElementById('videoUploadProgressBar');
    const videoProgPct    = document.getElementById('videoProgressPercent');

    const MAX_VIDEO_MB = 50;

    videoDropzone.addEventListener('click', () => videoFileInput.click());

    videoDropzone.addEventListener('dragover',  e => { e.preventDefault(); videoDropzone.classList.add('drag-over'); });
    videoDropzone.addEventListener('dragleave', ()  => videoDropzone.classList.remove('drag-over'));
    videoDropzone.addEventListener('drop', e => {
        e.preventDefault();
        videoDropzone.classList.remove('drag-over');
        handleVideoFile(e.dataTransfer.files);
    });

    videoFileInput.addEventListener('change', () => { handleVideoFile(videoFileInput.files); videoFileInput.value = ''; });

    function handleVideoFile(fileList) {
        if (!fileList || fileList.length === 0) return;

        // Sirf pehli file lo — single video hi allowed
        const file = fileList[0];

        if (!file.type.startsWith('video/')) {
            toastr.warning('"' + file.name + '" is not a video file.');
            return;
        }
        if (file.size > MAX_VIDEO_MB * 1024 * 1024) {
            toastr.warning('Video exceeds ' + MAX_VIDEO_MB + ' MB limit.');
            return;
        }

        // Purana selection hata kar naya set karo (replace, multiple nahi)
        if (selectedVideo) {
            URL.revokeObjectURL(selectedVideo.objectUrl);
        }
        selectedVideo = { file: file, objectUrl: URL.createObjectURL(file) };

        renderVideoPreview();
    }

    function renderVideoPreview() {
        if (!selectedVideo) {
            videoPreviewWrap.classList.add('d-none');
            videoFileBadge.classList.add('d-none');
            videoSubmitBtn.setAttribute('disabled', true);
            videoPreviewPlayer.removeAttribute('src');
            return;
        }

        videoPreviewPlayer.src = selectedVideo.objectUrl;
        videoPreviewWrap.classList.remove('d-none');

        videoFileBadge.classList.remove('d-none');
        videoFileText.textContent = selectedVideo.file.name;

        videoSubmitBtn.removeAttribute('disabled');
    }

    removeVideoBtn.addEventListener('click', function () {
        if (selectedVideo) URL.revokeObjectURL(selectedVideo.objectUrl);
        selectedVideo = null;
        renderVideoPreview();
    });

    function resetVideoModal() {
        if (selectedVideo) URL.revokeObjectURL(selectedVideo.objectUrl);
        selectedVideo = null;
        renderVideoPreview();
        videoProgWrap.style.display = 'none';
        videoProgBar.style.width = '0%';
        videoProgPct.textContent = '0%';
    }
    document.getElementById('addVideoModal').addEventListener('hidden.bs.modal', resetVideoModal);

    document.getElementById('videoUploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        if (!selectedVideo) {
            toastr.warning('Please select a video.');
            return;
        }

        const fd = new FormData(this);
        fd.delete('video');
        fd.append('video', selectedVideo.file);

        videoSubmitBtn.disabled = true;
        videoProgWrap.style.display = 'block';

        const xhr = new XMLHttpRequest();

        xhr.upload.addEventListener('progress', function (ev) {
            if (ev.lengthComputable) {
                const pct = Math.round((ev.loaded / ev.total) * 100);
                videoProgBar.style.width = pct + '%';
                videoProgPct.textContent = pct + '%';
            }
        });

        xhr.addEventListener('load', function () {
            videoSubmitBtn.disabled = false;
            try {
                const res = JSON.parse(xhr.responseText);
                if (xhr.status === 201 || xhr.status === 200) {
                    bootstrap.Modal.getInstance(document.getElementById('addVideoModal')).hide();
                    toastr.success(res.success || 'Video uploaded successfully!');
                    if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#eventTable')) {
                        $('#eventTable').DataTable().ajax.reload(null, false);
                    }
                } else if (xhr.status === 422 && res.errors) {
                    Object.values(res.errors).flat().forEach(m => toastr.error(m));
                } else {
                    toastr.error(res.message || 'Upload failed. Please try again.');
                }
            } catch (err) {
                toastr.error('Unexpected server response.');
            }
        });

        xhr.addEventListener('error', function () {
            videoSubmitBtn.disabled = false;
            toastr.error('Network error. Please try again.');
        });

        xhr.open('POST', "{{ route('employee.salesexecutive.event.video.store') }}");
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        xhr.send(fd);
    });
 
    // ── HTML escape helper ────────────────────────────────
    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    $('#addExpanseForm').validate({
         rules: {
            expanseName: { required: true, minlength: 2 },
            expanseDate: { required: true },
            expanseAmount: { required: true, number: true },
            expanseBill: { required: true },
        },
        messages: {
            expanseName: { required: "Please enter expanse name", minlength: "At least 2 characters" },
            expanseDate: { required: "Please select expanse date" },
            expanseAmount: { required: "Please enter expanse amount", number: "Please enter only number" },
            expanseBill: { required: "Please select expanse bill" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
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

            // Decide URL: store vs update
            let url = "{{ route('employee.salesexecutive.event.expanse.store') }}";

            $('#addExpanseSubmitBtn').prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res){
                    $('#addExpanseModal').modal('hide');
                    form.reset();
                    $('#addExpanseForm').validate().resetForm();
                    $('#addExpanseForm .is-valid, #addExpanseForm .is-invalid').removeClass('is-valid is-invalid');
                    if (res && res.success) { toastr.success(res.success); }
                    else if (res && res.message) { toastr.success(res.message); }
                    else { toastr.success('Saved successfully'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function(){ $('#addExpanseSubmitBtn').prop('disabled', false); }
            });
        }
    });

}); // end ready
</script>
@endpush
