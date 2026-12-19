@extends('layouts.app')

@section('title','BTL Register Details')

@section('content')
<style>
    /* ── Shimmer ── */
    @keyframes shimmer {
        0%   { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* ── Photo Grid ── */
    .event-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 10px;
    }
    .event-photo-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 1/1;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,.10);
        animation: photoPopIn .3s ease both;
        background: #e9ecef;
    }
    @keyframes photoPopIn {
        from { opacity: 0; transform: scale(.85); }
        to   { opacity: 1; transform: scale(1); }
    }
    .event-photo-item img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
        transition: transform .3s ease;
    }
    .event-photo-item:hover img { transform: scale(1.07); }
    .event-photo-item .photo-overlay {
        position: absolute; inset: 0;
        background: rgba(6,63,106,.45);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity .2s;
    }
    .event-photo-item:hover .photo-overlay { opacity: 1; }
    .event-photo-item .photo-overlay i { color: #fff; font-size: 1.5rem; }
    .event-photo-item .photo-index-badge {
        position: absolute; top: 6px; right: 6px;
        background: rgba(0,0,0,.55); color: #fff;
        font-size: .65rem; border-radius: 20px;
        padding: 2px 7px; font-weight: 600;
    }

    /* ── Lightbox ── */
    .photo-lightbox {
        position: fixed; inset: 0; z-index: 9999;
        display: flex; align-items: center; justify-content: center;
    }
    .photo-lightbox.d-none { display: none !important; }
    .lightbox-backdrop {
        position: absolute; inset: 0;
        background: rgba(0,0,0,.88);
        backdrop-filter: blur(6px);
    }
    .lightbox-content {
        position: relative; z-index: 1;
        display: flex; align-items: center; gap: 12px;
        max-width: 90vw; max-height: 90vh;
        animation: lightboxIn .2s ease;
    }
    @keyframes lightboxIn {
        from { opacity: 0; transform: scale(.94); }
        to   { opacity: 1; transform: scale(1); }
    }
    .lightbox-img-wrap {
        position: relative;
        display: flex; flex-direction: column; align-items: center;
    }
    .lightbox-img {
        max-width: 80vw; max-height: 82vh;
        border-radius: 12px;
        box-shadow: 0 8px 40px rgba(0,0,0,.5);
        object-fit: contain;
        display: block;
    }
    .lightbox-caption {
        color: #ccc; font-size: .8rem; margin-top: 8px; text-align: center;
    }
    .lightbox-close {
        position: fixed; top: 18px; right: 22px;
        background: rgba(255,255,255,.15); border: none; color: #fff;
        width: 38px; height: 38px; border-radius: 50%;
        font-size: 1.1rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background .2s;
        z-index: 2;
    }
    .lightbox-close:hover { background: #E20A17; }
    .lightbox-nav {
        background: rgba(255,255,255,.15); border: none; color: #fff;
        width: 44px; height: 44px; border-radius: 50%;
        font-size: 1.1rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background .2s, transform .15s;
        flex-shrink: 0;
    }
    .lightbox-nav:hover { background: #E20A17; transform: scale(1.1); }
    .lightbox-counter {
        position: fixed; bottom: 18px; left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,.55); color: #fff;
        padding: 4px 16px; border-radius: 20px;
        font-size: .8rem; font-weight: 600;
    }
    /* ── Video Grid ── */
    .event-video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    .event-video-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #000;
        box-shadow: 0 2px 12px rgba(0,0,0,.15);
        animation: photoPopIn .3s ease both;
    }
    .event-video-item video {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        display: block;
        border-radius: 12px;
    }
    .event-video-caption {
        text-align: center;
        font-size: .75rem;
        color: #666;
        padding: 6px 0 2px;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">BTL Register Details</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="#" class="btn btn-primary px-4"><i class="ti ti-download"></i> PPT Donload</a>
            </div>
            <div class="page-btn">
                <a href="{{ route('event-register') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="row">
            <!-- Profit -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $totalLead }}</h4>
                                <p>Total Lead</p>
                            </div>
                            <span class="revenue-icon bg-cyan-transparent text-cyan">
                                <i class="ti ti-users fs-16"></i>
                            </span>
                        </div>

                    </div>
                </div>
            </div>
            <!-- /Profit -->
            <!-- Invoice -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $totalBookedLead }}</h4>
                                <p>Booking</p>
                            </div> 
                            <span class="revenue-icon bg-teal-transparent text-teal">
                                <i class="ti ti-file-check fs-16"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Invoice --> <!-- Expenses -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $totalTestDrive }}</h4>
                                <p>Test Drive</p>
                            </div> 
                            <span class="revenue-icon bg-orange-transparent text-orange">
                                <i class="ti ti-steering-wheel fs-16"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Expenses --> <!-- Returns -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $totalSalesLead }}</h4>
                                <p>Sales</p>
                            </div> 
                            <span class="revenue-icon bg-indigo-transparent text-indigo">
                                <i class="ti ti-car fs-16"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Returns -->
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table text-center table-bordered">
                    <thead class="thead-light table-bordered">
                        <tr style="border: 1px solid #d8dfee;">
                            <th rowspan="2">Event Name</th>
                            <th rowspan="2">Event Date</th>
                            <th colspan="2">Enquiry</th>
                            <th colspan="2">Test Drive</th>
                            <th colspan="2">Booking</th>
                            <th colspan="2">Sales</th>
                        </tr>
                        <tr style="border: 1px solid #d8dfee;">
                            <th>Target</th>
                            <th>Achievement</th>
                            <th>Target</th>
                            <th>Achievement</th>
                            <th>Target</th>
                            <th>Achievement</th>
                            <th>Target</th>
                            <th>Achievement</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $event->eventName }}</td>
                            <td>{{ $event->eventStartDate }}</td>
                            <td>{{ $event->enquiry }}</td>
                            <td>{{ $totalLead }}</td>
                            <td>{{ $event->testDrive }}</td>
                            <td>{{ $totalTestDrive }}</td>
                            <td>{{ $event->booking }}</td>
                            <td>{{ $totalBookedLead }}</td>
                            <td>{{ $event->sales }}</td>
                            <td>{{ $totalSalesLead }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-5">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Lead No</th>
                                <th>Customer Name</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Created By</th>
                                <!-- <th>Status</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="page-title">
            <div class="section-title mb-2">Event Expanse History</div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="expanseTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Expanse Date</th>
                                <th>Expanse Name</th>
                                <th>Expanse Amount</th>
                                <th>Status</th>
                                <th>Expanse Bill</th>
                                <th>Narration</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="page-title">
            <div class="section-title mb-2">Event Photos</div>
        </div>

        <div class="card">
            <div class="card-body">

                {{-- Empty state --}}
                <div id="photosEmptyWrap" class="d-none text-center py-5">
                    <i class="fa-solid fa-image fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No photos uploaded for this event yet.</p>
                </div>

                {{-- Photo grid --}}
                <div class="event-photo-grid" id="eventPhotoGrid"></div>

            </div>
        </div>

        {{-- Lightbox Overlay --}}
        <div id="photoLightbox" class="photo-lightbox d-none">
            <div class="lightbox-backdrop" id="lightboxBackdrop"></div>
            <div class="lightbox-content">
                <button class="lightbox-close" id="lightboxClose"><i class="fa-solid fa-xmark"></i></button>
                <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="lightbox-img-wrap">
                    <img src="" alt="" id="lightboxImg" class="lightbox-img">
                    <div class="lightbox-caption" id="lightboxCaption"></div>
                </div>
                <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fa-solid fa-chevron-right"></i></button>
                <div class="lightbox-counter" id="lightboxCounter"></div>
            </div>
        </div>

        <div class="page-title">
            <div class="section-title mb-2">Event Videos</div>
        </div>

        <div class="card">
            <div class="card-body">

                {{-- Empty state --}}
                <div id="videoEmptyWrap" class="d-none text-center py-5">
                    <i class="fa-solid fa-video-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No videos uploaded for this event yet.</p>
                </div>

                {{-- Video grid --}}
                <div class="event-video-grid" id="eventVideoGrid"></div>

            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const eventId = '{{ $eventId }}';

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('event-lead.data') }}",
            data: function (d) {
                d.eventId = eventId;
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'leadNo', defaultContent: '-' },
            { data: 'customerName', defaultContent: '-', render: $.fn.dataTable.render.text() },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'createdByName', name: 'createdByName' },
            // { data: 'leadStatus', render: function (status) {
            //     const colors = {
            //         Hot: 'bg-danger', Warm: 'bg-warning', Cold: 'bg-info',
            //         Booked: 'bg-primary', Delivered: 'bg-success', Sales: 'bg-success',
            //         Lost: 'bg-dark'
            //     };
            //     return `<span class="badge ${colors[status] || 'bg-secondary'}">${status}</span>`;
            // }},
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

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#expanseTable')) {
        $('#expanseTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const expansetable = $('#expanseTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('event-expanse.data') }}",
            data: function (d) {
                d.eventId = eventId;
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'expanseDate', name: 'expanseDate' },
            { data: 'expanseName', name: 'expanseName' },
            { data: 'expanseAmount', name: 'expanseAmount' },
            { data: 'status', name: 'status' },
            { 
                data: 'expanseBill', 
                name: 'expanseBill',
                render: function(data, type, row) {
                    if (!data) return '<span class="badge bg-secondary">No Bill</span>';
                    
                    const url = '/' + data; // e.g. /uploads/event_expanse/filename.jpg
                    const ext = data.split('.').pop().toLowerCase();
                    
                    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                        return `<a href="${url}" target="_blank" title="View Bill">
                                    <img src="${url}" alt="Bill" style="width:45px;height:45px;object-fit:cover;border-radius:6px;border:1px solid #ddd;cursor:pointer;">
                                </a>`;
                    } else if (ext === 'pdf') {
                        return `<a href="${url}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-file-pdf"></i> View PDF
                                </a>`;
                    } else {
                        return `<a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-file"></i> View File
                                </a>`;
                    }
                }
            },
            { data: 'narration', name: 'narration' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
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

    // ════════════════════════════════
    // EVENT PHOTOS GALLERY
    // ════════════════════════════════
    (function () {
        let allPhotos = []; // { url, caption }
        let currentIdx = 0;

        // ── Fetch photos ──────────────────────────────
        function loadEventPhotos() {
            $.ajax({
                url: "{{ route('event.photos.data') }}",
                method: 'GET',
                data: { eventId: eventId },
                success: function (res) {
                    $('#photosLoadingWrap').hide();

                    if (!res.photos || res.photos.length === 0) {
                        $('#photosEmptyWrap').removeClass('d-none');
                        return;
                    }

                    allPhotos = res.photos; // [{url, caption}]
                    renderPhotoGrid();
                },
                error: function () {
                    $('#photosLoadingWrap').hide();
                    $('#photosEmptyWrap').removeClass('d-none');
                }
            });
        }

        // ── Render grid ───────────────────────────────
        function renderPhotoGrid() {
            const grid = document.getElementById('eventPhotoGrid');
            grid.innerHTML = '';

            allPhotos.forEach(function (photo, idx) {
                const item = document.createElement('div');
                item.className = 'event-photo-item';
                item.style.animationDelay = (idx * 0.04) + 's';
                item.innerHTML =
                    `<img src="${photo.url}" alt="Event Photo" loading="lazy">
                    <div class="photo-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                    <span class="photo-index-badge">${idx + 1}</span>`;

                item.addEventListener('click', function () {
                    openLightbox(idx);
                });

                grid.appendChild(item);
            });
        }

        // ── Lightbox ──────────────────────────────────
        function openLightbox(idx) {
            currentIdx = idx;
            const lb = document.getElementById('photoLightbox');
            lb.classList.remove('d-none');
            updateLightboxImage();
            document.addEventListener('keydown', onKeydown);
        }

        function closeLightbox() {
            document.getElementById('photoLightbox').classList.add('d-none');
            document.removeEventListener('keydown', onKeydown);
        }

        function updateLightboxImage() {
            const photo = allPhotos[currentIdx];
            const img   = document.getElementById('lightboxImg');
            
            // Fade swap
            img.style.opacity = '0';
            setTimeout(function () {
                img.src = photo.url;
                img.onload = function () { img.style.opacity = '1'; };
                img.style.transition = 'opacity .2s';
            }, 100);

            document.getElementById('lightboxCaption').textContent = photo.caption || '';
            document.getElementById('lightboxCounter').textContent = (currentIdx + 1) + ' / ' + allPhotos.length;

            // Disable nav at edges
            document.getElementById('lightboxPrev').style.opacity = currentIdx === 0 ? '.3' : '1';
            document.getElementById('lightboxNext').style.opacity = currentIdx === allPhotos.length - 1 ? '.3' : '1';
        }

        function onKeydown(e) {
            if (e.key === 'ArrowRight') goNext();
            else if (e.key === 'ArrowLeft') goPrev();
            else if (e.key === 'Escape') closeLightbox();
        }

        function goNext() {
            if (currentIdx < allPhotos.length - 1) { currentIdx++; updateLightboxImage(); }
        }
        function goPrev() {
            if (currentIdx > 0) { currentIdx--; updateLightboxImage(); }
        }

        // ── Bind events ───────────────────────────────
        document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
        document.getElementById('lightboxBackdrop').addEventListener('click', closeLightbox);
        document.getElementById('lightboxNext').addEventListener('click', goNext);
        document.getElementById('lightboxPrev').addEventListener('click', goPrev);

        // ── Init ──────────────────────────────────────
        loadEventPhotos();

    })();

    // ════════════════════════════════ 
    // EVENT VIDEOS (Multiple)
    // ════════════════════════════════
    (function () {
        function loadEventVideos() {
            $.ajax({
                url: "{{ route('event.video.data') }}",
                method: 'GET',
                data: { eventId: eventId },
                success: function (res) {
                    if (!res.videos || res.videos.length === 0) {
                        $('#videoEmptyWrap').removeClass('d-none');
                        return;
                    }

                    renderVideoGrid(res.videos);
                },
                error: function () {
                    $('#videoEmptyWrap').removeClass('d-none');
                }
            });
        }

        function renderVideoGrid(videos) {
            const grid = document.getElementById('eventVideoGrid');
            grid.innerHTML = '';

            videos.forEach(function (video, idx) {
                const item = document.createElement('div');
                item.className = 'event-video-item';
                item.style.animationDelay = (idx * 0.06) + 's';
                item.innerHTML =
                    `<video controls preload="metadata"
                            style="width:100%;max-height:200px;border-radius:12px;">
                        <source src="${video.url}">
                        Your browser does not support the video tag.
                    </video>
                    <div class="event-video-caption">Video ${idx + 1}</div>`;

                grid.appendChild(item);
            });
        }

        loadEventVideos();
    })();

</script>
@endpush