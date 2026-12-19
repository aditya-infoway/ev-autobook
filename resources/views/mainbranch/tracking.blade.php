@extends('mainbranch.layouts.app')
@section('title', 'Tracking')

@section('content')
<style>
    :root{--g:#16a34a;--o:#f59e0b;--r:#dc2626;--gr:#94a3b8;--bd:#e2e8f0}

    /* ---------- Search ---------- */
    .search-result{cursor:pointer}
    .search-result:hover{background:#f8fafc}

    /* ---------- Summary ---------- */
    .trk-summary h5{font-weight:700}
    .trk-chip{display:inline-flex;align-items:center;gap:6px;background:#f1f5f9;border-radius:20px;padding:4px 12px;font-size:12.5px;margin:3px 6px 3px 0}
    .trk-chip b{color:#0f172a}
    .trk-progress{height:12px;border-radius:10px;background:#e2e8f0;overflow:hidden}
    .trk-progress-bar{height:100%;background:linear-gradient(90deg,#22c55e,#16a34a);transition:width .6s}
    .trk-count{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px}
    .trk-count div{flex:1;min-width:110px;border-radius:10px;padding:8px 12px;text-align:center}
    .trk-count .c-done{background:#f0fdf4;color:#15803d}
    .trk-count .c-pend{background:#fffbeb;color:#b45309}
    .trk-count .c-ref{background:#fef2f2;color:#b91c1c}
    .trk-count strong{display:block;font-size:20px;line-height:1.2}
    .trk-count span{font-size:12px}
    .trk-next{background:#fffbeb;border:1px dashed var(--o);border-radius:10px;padding:10px 14px;margin-top:12px;font-size:14px}
    .trk-lostbar{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:10px;padding:10px 14px;margin-top:12px;font-weight:600}

    /* ---------- Horizontal stepper ---------- */
    .trk-stepper{display:flex;overflow-x:auto;padding:10px 4px 6px}
    .trk-step{flex:1 0 105px;text-align:center;position:relative;padding:0 4px}
    .trk-step::before{content:'';position:absolute;top:21px;left:-50%;width:100%;height:4px;background:var(--bd);z-index:0}
    .trk-step:first-child::before{display:none}
    .trk-step.s-done::before{background:var(--g)}
    .trk-step.is-current::before{background:linear-gradient(90deg,var(--g),var(--o))}
    .trk-circle{width:44px;height:44px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;position:relative;z-index:1;border:3px solid var(--bd);background:#fff;color:var(--gr);font-size:16px}
    .s-done .trk-circle{background:var(--g);border-color:var(--g);color:#fff}
    .s-rejected .trk-circle{background:var(--r);border-color:var(--r);color:#fff}
    .s-na .trk-circle{border-style:dashed}
    .is-current .trk-circle{border-color:var(--o);color:var(--o);animation:trkPulse 1.6s infinite}
    .is-current.s-rejected .trk-circle{color:#fff;animation:none}
    @keyframes trkPulse{0%{box-shadow:0 0 0 0 rgba(245,158,11,.5)}70%{box-shadow:0 0 0 10px rgba(245,158,11,0)}100%{box-shadow:0 0 0 0 rgba(245,158,11,0)}}
    .trk-slabel{font-size:12.5px;font-weight:600;margin-top:8px;line-height:1.2}
    .trk-sstate{font-size:11px;margin-top:2px;font-weight:600}
    .s-done .trk-sstate{color:var(--g)}
    .s-pending .trk-sstate{color:var(--gr)}
    .is-current .trk-sstate{color:var(--o)}
    .s-rejected .trk-sstate{color:var(--r)}
    .s-na .trk-sstate{color:var(--gr)}
    .is-lost .s-pending,.is-lost .s-na{opacity:.55}
    .is-lost .is-current .trk-circle{animation:none;border-color:var(--bd)}

    /* ---------- Detail cards ---------- */
    .trk-filter .btn{border-radius:20px;font-size:13px}
    .trk-card{border:1px solid var(--bd);border-left:5px solid var(--gr);border-radius:10px;padding:12px 16px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:12px}
    .trk-card.s-done{border-left-color:var(--g);background:#f8fffb}
    .trk-card.s-pending{border-left-color:var(--o)}
    .trk-card.s-rejected{border-left-color:var(--r);background:#fff8f8}
    .trk-card.s-na{border-left-color:var(--bd);background:#f8fafc;opacity:.8}
    .trk-card.is-current{box-shadow:0 0 0 2px rgba(245,158,11,.35)}
    .trk-card .t{font-weight:600}
    .trk-card .d{font-size:13px;color:#64748b;margin-top:2px}
    .trk-no{width:26px;height:26px;border-radius:50%;background:#f1f5f9;color:#475569;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;margin-right:8px}

    /* ---------- Cancel flow ---------- */
    .cf-item{display:flex;gap:12px;position:relative;padding-bottom:14px}
    .cf-item:not(:last-child)::before{content:'';position:absolute;left:15px;top:34px;bottom:0;width:2px;background:var(--bd)}
    .cf-dot{width:32px;height:32px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;background:#fff;border:2px solid var(--bd);color:var(--gr)}
    .cf-item.done .cf-dot{background:var(--g);border-color:var(--g);color:#fff}
    .cf-item.todo .cf-dot{border-color:var(--r);color:var(--r);background:#fef2f2}
    .cf-body{flex:1}
    .cf-title{font-weight:600}
    .cf-desc{font-size:12.5px;color:#64748b}
    .cf-item.waiting{opacity:.6}
    .cf-badge{font-size:11px;font-weight:700;border-radius:20px;padding:2px 10px}
    .cf-item.done .cf-badge{background:#dcfce7;color:#15803d}
    .cf-item.todo .cf-badge{background:#fee2e2;color:#b91c1c}
    .cf-item.waiting .cf-badge{background:#f1f5f9;color:#64748b}
    .cf-flowline{font-size:12.5px;background:#f8fafc;border-radius:8px;padding:8px 12px;margin-bottom:14px;color:#475569}
</style>

<div class="page-wrapper bg-light-blue">
  <div class="content">
    <div class="page-header">
        <div class="section-title mb-0">Order Tracking</div>
    </div>

    {{-- ============ SEARCH ============ --}}
    <div class="card modern-card mb-3">
        <div class="card-body">
            <input type="text" id="trkSearch" class="form-control"
                   placeholder="Search by Quotation No / Customer / Mobile / Booking No / Invoice No / Chassis No">
            <div id="trkResults" class="list-group mt-2"></div>
        </div>
    </div>

    <div id="trkPanel" style="display:none">

        {{-- ============ SUMMARY + PROGRESS ============ --}}
        <div class="card modern-card mb-3">
            <div class="card-body trk-summary" id="trkSummary"></div>
        </div>

        {{-- ============ HORIZONTAL TRACKER ============ --}}
        <div class="card modern-card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Order Journey</h6>
                <div class="trk-stepper" id="trkStepper"></div>
            </div>
        </div>

        <div class="row">
            {{-- ============ STEP DETAILS ============ --}}
            <div class="col-lg-7">
                <div class="card modern-card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                            <h6 class="fw-bold mb-0">Step-wise Details</h6>
                            <div class="trk-filter btn-group" role="group">
                                <button class="btn btn-sm btn-primary" data-f="all">All</button>
                                <button class="btn btn-sm btn-outline-warning" data-f="pending">Pending</button>
                                <button class="btn btn-sm btn-outline-success" data-f="done">Complete</button>
                            </div>
                        </div>
                        <div id="trkCards"></div>
                    </div>
                </div>
            </div>

            {{-- ============ CANCEL FLOW ============ --}}
            <div class="col-lg-5">
                <div class="card modern-card mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="fa-solid fa-ban text-danger me-1"></i> Cancel Flow</h6>
                        <div class="cf-flowline">
                            Cancellation always follows the reverse order:<br>
                            <b>Delete Delivery → Cancel Booking / Lead → Refund</b>
                        </div>
                        <div id="trkWarnings"></div>
                        <div id="trkCancel"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

// ⚠️ Set your actual route paths here
const ACTION_URL = {
    delivery: id  => `/main-branch/vehicle-delivery/delete/${id}`,   // BookingController@vehicleDeliveryDelete (bookingId)
    booking:  id  => `/main-branch/booking/cancel/${id}`,            // BookingController@bookingCancel (bookingId)
    lead:     enc => `/main-branch/lead/cancel/${enc}`,              // LeadController@cancelLead (encrypted lead id)
    refund:   ()  => `/main-branch/booking-refund`,                  // Refund page
};

const STEP_ICON = {
    lead: 'fa-user-plus', quotation: 'fa-file-invoice', booking: 'fa-calendar-check',
    payment: 'fa-indian-rupee-sign', chassis: 'fa-barcode', approval: 'fa-clipboard-check',
    delivery: 'fa-truck', finance: 'fa-building-columns', invoice: 'fa-receipt'
};

let currentEnc = null, timer = null;

function esc(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}
const money = n => '₹' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

/* ---------------- Search ---------------- */
$('#trkSearch').on('input', function () {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { $('#trkResults').empty(); return; }

    timer = setTimeout(() => {
        $.get("{{ route('main-branch.tracking.search') }}", { q }, res => {
            const html = res.data.map(r => `
                <a class="list-group-item search-result" data-enc="${esc(r.encrypted_id)}">
                    <b>${esc(r.quotationNo ?? r.leadNo)}</b> - ${esc(r.customerName)} (${esc(r.mobileNo)})
                    <span class="badge bg-secondary ms-2">${esc(r.leadStatus)}</span>
                    ${r.bookingNo ? `<small class="text-muted ms-2">Booking: ${esc(r.bookingNo)}</small>` : ''}
                    ${r.chassisNo ? `<small class="text-muted ms-2">Chassis: ${esc(r.chassisNo)}</small>` : ''}
                </a>`).join('');
            $('#trkResults').html(html || '<div class="text-muted p-2">No results found</div>');
        });
    }, 300);
});

$(document).on('click', '.search-result', function () {
    currentEnc = $(this).data('enc');
    $('#trkResults').empty();
    loadTracking();
});

/* ---------------- Filter ---------------- */
let activeFilter = 'all';
$(document).on('click', '.trk-filter .btn', function () {
    activeFilter = $(this).data('f');
    $('.trk-filter .btn').removeClass('btn-primary btn-warning btn-success')
        .addClass('btn-outline-secondary');
    $(this).removeClass('btn-outline-secondary')
        .addClass(activeFilter === 'pending' ? 'btn-warning' : activeFilter === 'done' ? 'btn-success' : 'btn-primary');
    applyFilter();
});
function applyFilter() {
    $('#trkCards .trk-card').each(function () {
        const st = $(this).data('status');
        const show = activeFilter === 'all'
            || (activeFilter === 'pending' && (st === 'pending' || st === 'rejected'))
            || (activeFilter === 'done' && st === 'done');
        $(this).toggle(show);
    });
}

/* ---------------- Load tracking ---------------- */
function stateLabel(s, isCurrent) {
    if (s.status === 'done') return 'Complete';
    if (s.status === 'rejected') return 'Rejected';
    if (s.status === 'na') return 'N/A';
    return isCurrent ? 'Pending now' : 'Pending';
}

function loadTracking() {
    $.get(`/main-branch/tracking/${currentEnc}`, d => {
        $('#trkPanel').show().toggleClass('is-lost', d.isLost);

        /* ---- Summary ---- */
        const p = d.progress;
        const statusBadge = d.isLost
            ? '<span class="badge bg-danger ms-2">Cancelled (Lost)</span>'
            : '<span class="badge bg-primary ms-2">Active</span>';

        $('#trkSummary').html(`
            <div class="d-flex justify-content-between flex-wrap">
                <div>
                    <h5 class="mb-1">${esc(d.lead.customerName || '-')} ${statusBadge}</h5>
                    <div class="text-muted mb-2">${esc(d.lead.mobileNo)} | ${esc(d.lead.model)}</div>
                    <span class="trk-chip">Q.No: <b>${esc(d.lead.quotationNo || '-')}</b></span>
                    <span class="trk-chip">Booking: <b>${esc(d.booking?.bookingNo || '-')}</b></span>
                    <span class="trk-chip">Chassis: <b>${esc(d.booking?.chassisNo || '-')}</b></span>
                    <span class="trk-chip">Invoice: <b>${esc(d.booking?.invoiceNo || '-')}</b></span>
                </div>
                <div class="text-end">
                    <div class="fw-bold" style="font-size:28px;line-height:1">${p.percent}%</div>
                    <small class="text-muted">Order Complete</small>
                </div>
            </div>
            <div class="trk-progress mt-3"><div class="trk-progress-bar" style="width:${p.percent}%"></div></div>
            <div class="trk-count">
                <div class="c-done"><strong>${p.done}</strong><span>Complete Steps</span></div>
                <div class="c-pend"><strong>${p.pending}</strong><span>Pending Steps</span></div>
                <div class="c-ref"><strong>${money(d.received)}</strong><span>Received</span></div>
                ${d.refundPending != 0 ? `<div class="c-ref"><strong>${money(d.refundPending)}</strong><span>Refund Pending</span></div>` : ''}
            </div>
            ${d.isLost
                ? '<div class="trk-lostbar"><i class="fa-solid fa-ban me-1"></i> This order has been cancelled.</div>'
                : (d.nextAction ? `<div class="trk-next"><i class="fa-solid fa-arrow-right me-1 text-warning"></i> <b>Next action:</b> ${esc(d.nextAction)}</div>`
                                : '<div class="trk-next" style="border-color:#16a34a;background:#f0fdf4"><i class="fa-solid fa-circle-check text-success me-1"></i> All steps are complete.</div>')}
        `);

        /* ---- Horizontal stepper ---- */
        $('#trkStepper').html(d.stages.map(s => {
            const cur = s.key === d.current;
            const ic = s.status === 'done' ? 'fa-check'
                     : s.status === 'rejected' ? 'fa-xmark'
                     : s.status === 'na' ? 'fa-minus'
                     : STEP_ICON[s.key];
            return `
            <div class="trk-step s-${s.status} ${cur ? 'is-current' : ''}" title="${esc(s.detail)}">
                <div class="trk-circle"><i class="fa-solid ${ic}"></i></div>
                <div class="trk-slabel">${esc(s.title)}</div>
                <div class="trk-sstate">${stateLabel(s, cur)}</div>
            </div>`;
        }).join(''));

        /* ---- Detail cards ---- */
        $('#trkCards').html(d.stages.map((s, i) => {
            const cur = s.key === d.current;
            const badge = {
                done: '<span class="badge bg-success">Complete</span>',
                pending: cur ? '<span class="badge bg-warning text-dark">Current step</span>' : '<span class="badge bg-secondary">Pending</span>',
                rejected: '<span class="badge bg-danger">Rejected</span>',
                na: '<span class="badge bg-light text-muted border">N/A</span>'
            }[s.status];
            return `
            <div class="trk-card s-${s.status} ${cur ? 'is-current' : ''}" data-status="${s.status}">
                <div>
                    <div class="t"><span class="trk-no">${i + 1}</span>${esc(s.title)}</div>
                    <div class="d">${esc(s.detail)}</div>
                </div>
                <div>${badge}</div>
            </div>`;
        }).join(''));
        applyFilter();

        /* ---- Cancel flow ---- */
        $('#trkWarnings').html(d.warnings.map(w => `<div class="alert alert-warning py-2">${esc(w)}</div>`).join(''));

        if (d.cancelBlocked) {
            $('#trkCancel').html(`
                <div class="alert alert-danger mb-0">
                    <i class="fa-solid fa-lock me-1"></i> Invoice has been created, so the cancel flow is not available.
                </div>`);
            return;
        }

        const lbl = { done: 'Complete', todo: 'Do now', waiting: 'Waiting' };
        const html = d.cancelSteps.map(c => `
            <div class="cf-item ${c.status}">
                <div class="cf-dot">${c.status === 'done' ? '<i class="fa-solid fa-check"></i>' : c.no}</div>
                <div class="cf-body">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="cf-title">${esc(c.status === 'done' ? c.doneText : c.title)}</div>
                        <span class="cf-badge">${lbl[c.status]}</span>
                    </div>
                    ${c.status === 'waiting' ? '<div class="cf-desc"><i class="fa-solid fa-lock me-1"></i> Complete the step above first</div>' : ''}
                </div>
            </div>`).join('');

        $('#trkCancel').html(
            (d.cancelDone ? '<div class="alert alert-success py-2"><i class="fa-solid fa-circle-check me-1"></i> Cancel flow is complete.</div>' : '') + html
        );
    }).fail(xhr => Swal.fire('Error', xhr.responseJSON?.error ?? 'Something went wrong', 'error'));
}

</script>
@endpush