@extends('employee.layouts.app')
@section('title', isset($attendance) ? 'Edit Attendance' : 'Add Attendance')

@section('content')
    @php $past = isset($attendance) && $attendance->date !== today()->toDateString(); @endphp
    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <style>
                @media (max-width: 767px) {
                    .page-header {
                        flex-direction: column;
                        gap: 10px;
                        align-items: flex-start !important;
                    }

                    .page-header .page-btn {
                        width: 100%;
                    }

                    .page-header .page-btn a {
                        width: 100%;
                        justify-content: center;
                    }

                    .border.rounded.p-4 {
                        padding: 1rem !important;
                    }

                    .d-flex.justify-content-end.gap-2 {
                        flex-direction: column-reverse;
                    }

                    .d-flex.justify-content-end.gap-2>* {
                        width: 100%;
                    }

                    .flatpickr-calendar {
                        width: 100% !important;
                        max-width: 320px;
                    }
                }
            </style>
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-2">{{ isset($attendance) ? 'Edit Attendance' : 'Add Attendance' }}</div>
                    </div>
                </div>
                <div class="page-btn">
                    <a href="{{ route('employee.hr.attendance.day.index') }}" class="btn btn-primary"><i
                            class="ti ti-arrow-left me-1"></i>Back</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="attendanceForm" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input type="hidden" id="encId"
                            value="{{ isset($attendance) ? request()->route('encId') : '' }}">

                        <div class="border rounded p-4 mb-4">
                            <h5 class="text-primary border-bottom pb-2 mb-4">Attendance Details</h5>
                            <div class="row">

                                <!-- Select Employee -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Select Employee <span class="text-danger">*</span></label>
                                    <select class="form-select select2" id="selectEmployee" name="employeeKey"
                                        {{ isset($attendance) ? 'disabled' : '' }}>
                                        <option value="">Select an employee...</option>
                                        <optgroup label="Employees">
                                            @foreach ($employees as $emp)
                                                <option value="emp_{{ $emp->id }}" data-name="{{ $emp->name }}"
                                                    data-mobile="{{ $emp->mobileNo }}"
                                                    {{ isset($attendance) && $attendance->employeeSource == 'employee' && $attendance->employeeId == $emp->id ? 'selected' : '' }}>
                                                    {{ $emp->name }} - {{ $emp->mobileNo }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Selected Candidates">
                                            @foreach ($interviewees as $cand)
                                                <option value="int_{{ $cand->id }}" data-name="{{ $cand->name }}"
                                                    data-mobile="{{ $cand->mobileNo }}"
                                                    {{ isset($attendance) && $attendance->employeeSource == 'interview' && $attendance->employeeId == $cand->id ? 'selected' : '' }}>
                                                    {{ $cand->name }} - {{ $cand->mobileNo }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                    <input type="hidden" name="employeeId" id="employeeId"
                                        value="{{ $attendance->employeeId ?? '' }}">
                                    <input type="hidden" name="employeeSource" id="employeeSource"
                                        value="{{ $attendance->employeeSource ?? '' }}">
                                    <div id="employeeId-error" class="invalid-feedback d-none"></div>
                                </div>

                                <!-- Date (read-only today) -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ isset($attendance) ? \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') : date('d-m-Y') }}"
                                        readonly>
                                </div>

                            </div>
                        </div>

                        <!-- Check In Card -->
                        <div class="border rounded p-4 mb-4">
                            <h5 class="text-primary border-bottom pb-2 mb-4">Check In</h5>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <button type="button" class="btn btn-primary" id="btnCheckIn"
                                        {{ $past || (isset($attendance) && $attendance->checkIn) ? 'disabled' : '' }}>
                                        <i class="ti ti-camera me-1"></i> Check In
                                    </button>
                                    <span id="checkInStatus" class="ms-2 text-muted"></span>
                                </div>

                                <div id="checkInSummary" class="col-md-12"
                                    style="{{ isset($attendance) && $attendance->checkIn ? '' : 'display:none;' }}">
                                    <div class="row border-top pt-3">
                                        <div class="col-md-4">
                                            <p class="mb-1"><strong>Time:</strong> <span
                                                    id="sumCheckInTime">{{ isset($attendance) && $attendance->checkIn ? \Carbon\Carbon::parse($attendance->checkIn)->format('h:i:s A') : '-' }}</span>
                                            </p>
                                            <p class="mb-1"><strong>Address:</strong> <span
                                                    id="sumCheckInAddress">{{ $attendance->checkInLocation ?? '-' }}</span>
                                            </p>
                                            <p class="mb-1"><strong>Lat / Lng:</strong> <span
                                                    id="sumCheckInLatLng">{{ isset($attendance) && $attendance->checkInLat ? $attendance->checkInLat . ', ' . $attendance->checkInLng : '-' }}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <div id="sumCheckInPhotoWrap"
                                                style="{{ isset($attendance) && $attendance->checkInPhoto ? '' : 'display:none;' }}">
                                                <img id="sumCheckInPhoto"
                                                    src="{{ isset($attendance) && $attendance->checkInPhoto ? asset($attendance->checkInPhoto) : '' }}"
                                                    class="border rounded" style="max-height:120px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Check Out Card -->
                        <div class="border rounded p-4 mb-4">
                            <h5 class="text-primary border-bottom pb-2 mb-4">Check Out</h5>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <button type="button" class="btn btn-primary" id="btnCheckOut"
                                        {{ $past || !isset($attendance) || !$attendance->checkIn || $attendance->checkOut ? 'disabled' : '' }}>
                                        <i class="ti ti-camera me-1"></i> Check Out
                                    </button>
                                    <span id="checkOutStatus" class="ms-2 text-muted"></span>
                                </div>

                                <div id="checkOutSummary" class="col-md-12"
                                    style="{{ isset($attendance) && $attendance->checkOut ? '' : 'display:none;' }}">
                                    <div class="row border-top pt-3">
                                        <div class="col-md-4">
                                            <p class="mb-1"><strong>Time:</strong> <span
                                                    id="sumCheckOutTime">{{ isset($attendance) && $attendance->checkOut ? \Carbon\Carbon::parse($attendance->checkOut)->format('h:i:s A') : '-' }}</span>
                                            </p>
                                            <p class="mb-1"><strong>Address:</strong> <span
                                                    id="sumCheckOutAddress">{{ $attendance->checkOutLocation ?? '-' }}</span>
                                            </p>
                                            <p class="mb-1"><strong>Lat / Lng:</strong> <span
                                                    id="sumCheckOutLatLng">{{ isset($attendance) && $attendance->checkOutLat ? $attendance->checkOutLat . ', ' . $attendance->checkOutLng : '-' }}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <div id="sumCheckOutPhotoWrap"
                                                style="{{ isset($attendance) && $attendance->checkOutPhoto ? '' : 'display:none;' }}">
                                                <img id="sumCheckOutPhoto"
                                                    src="{{ isset($attendance) && $attendance->checkOutPhoto ? asset($attendance->checkOutPhoto) : '' }}"
                                                    class="border rounded" style="max-height:120px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('employee.hr.attendance.day.index') }}"
                                class="btn btn-secondary">Cancel</a>
                            {{-- <button type="submit" class="btn btn-primary"
                                id="btnSave">{{ isset($attendance) ? 'Update Attendance' : 'Save Attendance' }}</button> --}}
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <input type="file" id="phoneCamera" accept="image/*" capture="user" class="d-none">
    <!-- Camera Capture Modal -->
    <div class="modal fade" id="cameraModal" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4 id="cameraTitle">Capture Photo</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        id="cameraClose"><span>&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <div id="cameraError" class="text-danger fs-14 mb-2" style="display:none;"></div>
                    <video id="cameraVideo" autoplay playsinline
                        style="width:100%; max-height:400px; border-radius:8px; background:#000;"></video>
                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                    <img id="cameraPreview" style="display:none; width:100%; max-height:400px; border-radius:8px;">
                    <div id="locationInfo" class="mt-3 text-start" style="display:none;">
                        <p class="mb-1"><strong>Address:</strong> <span id="capturedAddress">-</span></p>
                        <p class="mb-1"><strong>Lat:</strong> <span id="capturedLat">-</span> | <strong>Lng:</strong>
                            <span id="capturedLng">-</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="btnCapture"
                        style="display:none;">Capture</button>
                    <button type="button" class="btn btn-success" id="btnRetake" style="display:none;">Retake</button>
                    <button type="button" class="btn btn-primary" id="btnConfirmCapture" style="display:none;">Confirm
                        & Save</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const editUrls = @json($editUrls ?? []);

            $('#selectEmployee').on('change', function() {
                const key = $(this).val() || '';
                if (editUrls[key]) return window.location.href = editUrls[key];
                const [prefix, id] = key.split('_');
                $('#employeeId').val(id || '');
                $('#employeeSource').val(id ? (prefix === 'emp' ? 'employee' : 'interview') : '');
            });

            $('#attendanceForm').on('submit', e => e.preventDefault());
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ==========================================
            // CAMERA + GEOLOCATION + REVERSE GEOCODE
            // ==========================================
            let currentCaptureType = null; // 'checkIn' or 'checkOut'
            let stream = null;
            let capturedBlob = null;
            let capturedLat = null;
            let capturedLng = null;
            let capturedAddress = null;

            function openCamera(type) {
                if (!$('#employeeId').val()) return alert('Select an employee first');

                currentCaptureType = type;
                capturedBlob = capturedLat = capturedLng = capturedAddress = null;
                $('#cameraTitle').text(type === 'checkIn' ? 'Check In Photo' : 'Check Out Photo');
                $('#cameraVideo, #btnCapture, #cameraPreview, #btnConfirmCapture, #locationInfo, #cameraError')
                    .hide();
                $('#btnConfirmCapture').prop('disabled', false).text('Confirm & Save');
                $('#btnRetake').show();
                $('#cameraModal').modal('show');
                $('#phoneCamera').val('')[0].click();
            }

            $('#phoneCamera').on('change', async function() {
                if (!this.files[0]) return;
                const img = await createImageBitmap(this.files[0]);
                const scale = Math.min(1, 1280 / Math.max(img.width, img.height));
                const canvas = document.getElementById('cameraCanvas');
                canvas.width = img.width * scale;
                canvas.height = img.height * scale;
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(blob => {
                    capturedBlob = blob;
                    $('#cameraPreview').attr('src', URL.createObjectURL(blob)).show();
                    $('#btnConfirmCapture').show();
                    fetchLocation();
                }, 'image/jpeg', 0.8);
            });

            function closeCamera() {
                if (stream) {
                    stream.getTracks().forEach(t => t.stop());
                    stream = null;
                }
                $('#cameraModal').modal('hide');
            }

            // Capture button
            $('#btnCapture').on('click', function() {
                const video = document.getElementById('cameraVideo');
                const canvas = document.getElementById('cameraCanvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);

                // Convert canvas to blob
                canvas.toBlob(function(blob) {
                    capturedBlob = blob;
                    $('#cameraPreview').attr('src', URL.createObjectURL(blob)).show();
                    $('#cameraVideo').hide();
                    $('#btnCapture').hide();
                    $('#btnRetake').show();
                    $('#btnConfirmCapture').show();

                    // Fetch geolocation after capture
                    fetchLocation();
                }, 'image/jpeg', 0.9);
            });

            // Retake button
            $('#btnRetake').on('click', () => openCamera(currentCaptureType));

            // Fetch location
            function fetchLocation() {
                $('#locationInfo').show();
                $('#capturedAddress').text('Getting accurate location...');
                $('#btnConfirmCapture').prop('disabled', true);
                const useNative = navigator.userAgent.includes('EVAutoBookAndroid/1.1') && window.Capacitor?.nativePromise;
                if (!useNative && !navigator.geolocation) return $('#capturedAddress').text('Geolocation not supported');

                const photo = capturedBlob;
                let best = null,
                    done = false,
                    timer, watch;

                const finish = (error) => {
                    if (done) return;
                    done = true;
                    clearTimeout(timer);
                    if (watch != null) navigator.geolocation.clearWatch(watch);
                    if (photo !== capturedBlob) return; // retaken or closed
                    if (!best) return $('#cameraError').show().text(
                        error || 'Location not found. Turn on GPS and Retake.');

                    const lat = best.latitude.toFixed(6),
                        lng = best.longitude.toFixed(6);
                    const note = ` (accuracy ±${Math.round(best.accuracy)} m)`;
                    const show = address => {
                        if (photo !== capturedBlob) return;
                        capturedLat = lat;
                        capturedLng = lng;
                        capturedAddress = address;
                        $('#capturedAddress').text(address + note);
                        $('#capturedLat').text(lat);
                        $('#capturedLng').text(lng);
                        $('#btnConfirmCapture').prop('disabled', false);
                    };

                    fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&zoom=18&lat=${lat}&lon=${lng}`)
                        .then(r => r.json())
                        .then(d => show(d.display_name || '-'))
                        .catch(() => show('Address lookup failed'));
                };

                if (useNative) {
                    window.Capacitor.nativePromise('AttendanceLocation', 'locate', {}).then(coords => {
                        best = coords;
                        finish();
                    }, err => finish(err.message || 'Location unavailable. Please retry.'));
                    return;
                }
                watch = navigator.geolocation.watchPosition(pos => {
                    if (!best || pos.coords.accuracy < best.accuracy) best = pos.coords;
                    if (best.accuracy <= 30) finish();
                }, () => {}, {
                    enableHighAccuracy: true,
                    maximumAge: 0
                });
                timer = setTimeout(finish, 12000);
            }
            // Confirm & save
            $('#btnConfirmCapture').on('click', function() {
                if (!capturedBlob || !capturedLat) {
                    window.toastr?.error('Please capture photo and allow location') || alert(
                        'Please capture photo and allow location');
                    return;
                }

                // Build form data to send to server
                const fd = new FormData();
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                fd.append('employeeId', $('#employeeId').val());
                fd.append('employeeSource', $('#employeeSource').val());
                fd.append(currentCaptureType + 'Photo', capturedBlob, currentCaptureType + '.jpg');
                fd.append(currentCaptureType + 'Lat', capturedLat);
                fd.append(currentCaptureType + 'Lng', capturedLng);
                fd.append(currentCaptureType + 'Location', capturedAddress || '');
                fd.append('_type', currentCaptureType);

                // If editing, use update route; otherwise store
                const encId = $('#encId').val();
                const url = encId ? `/employee/hr/attendance-update/${encId}` :
                    "{{ route('employee.hr.attendance.store') }}";

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btnConfirmCapture').prop('disabled', true).text('Saving...');
                    },
                    success: function(res) {
                        window.toastr?.success(res.success) || alert(res.success);
                        closeCamera();
                        setTimeout(() => window.location.href =
                            "{{ route('employee.hr.attendance.day.index') }}", 1200);
                    },
                    error: function(xhr) {
                        $('#btnConfirmCapture').prop('disabled', false).text('Confirm & Save');
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            $('#cameraError').show().text(Object.values(errs)[0][0]);
                        } else {
                            window.toastr?.error('Error saving') || alert('Error saving');
                        }
                    }
                });
            });

            // Button click handlers
            $('#btnCheckIn').on('click', function() {
                openCamera('checkIn');
            });
            $('#btnCheckOut').on('click', function() {
                openCamera('checkOut');
            });

            // Close modal → cleanup camera stream
            $('#cameraModal').on('hidden.bs.modal', function() {
                if (stream) {
                    stream.getTracks().forEach(t => t.stop());
                    stream = null;
                }
            });
        });
    </script>
@endpush
