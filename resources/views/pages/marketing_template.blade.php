@extends('layouts.app')
@section('title', 'Marketing Center')

@section('content')

{{-- Font Awesome 6 CDN --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =========================================
   AUTOBOOK MARKETING PAGE CSS
========================================= */

.autobook-marketing-page {
    padding: 24px;
    background: #f4f7fb;
}

/* Header */
.autobook-marketing-page .abm-top-header {
    background: #003399;
    border-radius: 24px;
    padding: 45px;
    margin-bottom: 30px;
    overflow: hidden;
    position: relative;
}

.autobook-marketing-page .abm-top-header::before {
    content: '';
    position: absolute;
    width: 350px;
    height: 350px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
    top: -120px;
    right: -120px;
}

.autobook-marketing-page .abm-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    padding: 10px 16px;
    border-radius: 50px;
    color: #fff;
    font-size: 14px;
    margin-bottom: 20px;
}

.autobook-marketing-page .abm-header-content h2 {
    color: #fff;
    font-size: 42px;
    font-weight: 800;
    line-height: 1.3;
    margin-bottom: 18px;
}

.autobook-marketing-page .abm-header-content p {
    color: rgba(255,255,255,0.75);
    font-size: 16px;
    max-width: 650px;
    margin-bottom: 30px;
}

.autobook-marketing-page .abm-header-btns {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.autobook-marketing-page .abm-btn-primary {
    background: #fff;
    color: #111;
    border-radius: 14px;
    padding: 14px 24px;
    font-weight: 600;
    transition: 0.4s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.autobook-marketing-page .abm-btn-primary:hover {
    transform: translateY(-4px);
    color: #111;
}

.autobook-marketing-page .abm-btn-outline {
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
    border-radius: 14px;
    padding: 14px 24px;
    transition: 0.4s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.autobook-marketing-page .abm-btn-outline:hover {
    background: #fff;
    color: #111;
}

/* Stats */
.autobook-marketing-page .abm-stats-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 25px;
}

.autobook-marketing-page .abm-stat-box {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 20px;
}

.autobook-marketing-page .abm-stat-box:last-child {
    margin-bottom: 0;
}

.autobook-marketing-page .abm-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: linear-gradient(135deg,#003399,#60a5fa);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    flex-shrink: 0;
}

.autobook-marketing-page .abm-icon.purple {
    background: linear-gradient(135deg,#7c3aed,#a855f7);
}

.autobook-marketing-page .abm-icon.orange {
    background: linear-gradient(135deg,#ea580c,#fb923c);
}

.autobook-marketing-page .abm-stat-box h4 {
    color: #fff;
    margin-bottom: 3px;
    font-size: 20px;
    font-weight: 700;
}

.autobook-marketing-page .abm-stat-box p {
    color: rgba(255,255,255,0.7);
    margin: 0;
    font-size: 13px;
}

/* Feature Card */
.autobook-marketing-page .abm-feature-card {
    background: #fff;
    border-radius: 22px;
    padding: 30px;
    margin-bottom: 24px;
    transition: 0.4s;
    position: relative;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    cursor: pointer;
}

.autobook-marketing-page .abm-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.10);
}

.autobook-marketing-page .abm-card-icon {
    width: 72px;
    height: 72px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 28px;
    margin-bottom: 24px;
}

.autobook-marketing-page .gradient-1 { background: linear-gradient(135deg,#ec4899,#f97316); }
.autobook-marketing-page .gradient-2 { background: linear-gradient(135deg,#7c3aed,#3b82f6); }
.autobook-marketing-page .gradient-3 { background: linear-gradient(135deg,#14b8a6,#06b6d4); }
.autobook-marketing-page .gradient-4 { background: linear-gradient(135deg,#f59e0b,#ef4444); }

.autobook-marketing-page .abm-feature-card h4 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 14px;
}

.autobook-marketing-page .abm-feature-card p {
    color: #64748b;
    margin-bottom: 22px;
}

.autobook-marketing-page .abm-card-btn {
    color: #003399;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.autobook-marketing-page .abm-card-btn:hover {
    letter-spacing: 0.5px;
}

/* Quick Section */
.autobook-marketing-page .abm-quick-section {
    background: #fff;
    border-radius: 24px;
    padding: 40px;
    margin-top: 15px;
    margin-bottom: 30px;
}

.autobook-marketing-page .abm-small-title {
    color: #003399;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 1px;
}

.autobook-marketing-page .abm-quick-content h3 {
    font-size: 34px;
    font-weight: 800;
    margin: 16px 0 30px;
}

.autobook-marketing-page .abm-step-card {
    background: #f8fafc;
    border-radius: 18px;
    padding: 24px;
    text-align: center;
    transition: 0.4s;
    margin-bottom: 20px;
    cursor: pointer;
}

.autobook-marketing-page .abm-step-card:hover {
    transform: translateY(-6px);
    background: #eff6ff;
}

.autobook-marketing-page .abm-step-card span {
    width: 50px;
    height: 50px;
    background: #003399;
    color: #fff;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
    font-weight: 700;
}

.autobook-marketing-page .abm-preview-card {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
}

.autobook-marketing-page .abm-preview-card img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    transition: 0.5s;
}

.autobook-marketing-page .abm-preview-card:hover img {
    transform: scale(1.08);
}

.autobook-marketing-page .abm-preview-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    display: flex;
    flex-direction: column;
    justify-content: end;
    padding: 30px;
    color: #fff;
}

/* Templates Section */
.autobook-marketing-page .abm-template-section {
    margin-top: 10px;
}

.autobook-marketing-page .abm-section-title {
    font-size: 30px;
    font-weight: 800;
}

.autobook-marketing-page .abm-section-subtitle {
    color: #64748b;
}

/* ---- SAVED TEMPLATES GRID ---- */
.autobook-marketing-page .abm-templates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 16px;
}

.autobook-marketing-page .abm-tpl-card {
    background: #fff;
    border-radius: 22px;
    overflow: hidden;
    transition: 0.4s;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
}

.autobook-marketing-page .abm-tpl-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,51,153,0.10);
    border-color: #60a5fa;
}

.autobook-marketing-page .abm-tpl-preview {
    height: 180px;
    background: linear-gradient(135deg, #e8f0ff 0%, #dbeafe 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.autobook-marketing-page .abm-tpl-preview-inner {
    width: 82%;
    background: #fff;
    border-radius: 8px;
    padding: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    font-size: 9px;
    color: #333;
    overflow: hidden;
    max-height: 150px;
    line-height: 1.4;
}

.autobook-marketing-page .abm-tpl-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #003399;
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
}

.autobook-marketing-page .abm-tpl-info {
    padding: 18px;
}

.autobook-marketing-page .abm-tpl-info h5 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
    color: #1e293b;
}

.autobook-marketing-page .abm-tpl-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.autobook-marketing-page .abm-tpl-meta span {
    color: #94a3b8;
    font-size: 12px;
}

.autobook-marketing-page .abm-tpl-actions {
    display: flex;
    gap: 8px;
}

.autobook-marketing-page .abm-tpl-actions .btn {
    flex: 1;
    justify-content: center;
    font-size: 13px;
    padding: 8px 10px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.autobook-marketing-page .abm-tpl-actions .btn-edit {
    background: #003399;
    color: #fff;
}

.autobook-marketing-page .abm-tpl-actions .btn-edit:hover {
    background: #1d4ed8;
}

.autobook-marketing-page .abm-tpl-actions .btn-dl {
    background: #10b981;
    color: #fff;
}

.autobook-marketing-page .abm-tpl-actions .btn-dl:hover {
    background: #059669;
}

.autobook-marketing-page .abm-tpl-actions .btn-del {
    background: #fef2f2;
    color: #ef4444;
    border: 1px solid #fecaca !important;
}

.autobook-marketing-page .abm-tpl-actions .btn-del:hover {
    background: #ef4444;
    color: #fff;
}

/* New Template Card */
.autobook-marketing-page .abm-new-tpl-card {
    background: linear-gradient(135deg, #f0f7ff, #e8f0ff);
    border: 2px dashed #93c5fd;
    border-radius: 22px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 280px;
    cursor: pointer;
    transition: all 0.3s;
    text-align: center;
    padding: 30px;
}

.autobook-marketing-page .abm-new-tpl-card:hover {
    border-color: #003399;
    background: linear-gradient(135deg, #dbeafe, #eff6ff);
    transform: translateY(-4px);
}

.autobook-marketing-page .abm-new-tpl-card .plus-icon {
    width: 60px;
    height: 60px;
    background: #003399;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #fff;
    margin-bottom: 16px;
    transition: all 0.3s;
}

.autobook-marketing-page .abm-new-tpl-card:hover .plus-icon {
    transform: scale(1.1) rotate(90deg);
}

.autobook-marketing-page .abm-new-tpl-card h4 {
    font-size: 17px;
    font-weight: 700;
    color: #003399;
    margin-bottom: 6px;
}

.autobook-marketing-page .abm-new-tpl-card p {
    color: #64748b;
    font-size: 13px;
}

/* Search Box */
.autobook-marketing-page .abm-search-box {
    position: relative;
    max-width: 340px;
}

.autobook-marketing-page .abm-search-box input {
    width: 100%;
    padding: 10px 14px 10px 38px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    background: #fff;
    outline: none;
    transition: border-color 0.2s;
}

.autobook-marketing-page .abm-search-box input:focus {
    border-color: #60a5fa;
}

.autobook-marketing-page .abm-search-box .search-ic {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
}

/* Empty State */
.autobook-marketing-page .abm-empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
}

.autobook-marketing-page .abm-empty-state .empty-ico {
    font-size: 56px;
    margin-bottom: 16px;
    opacity: 0.4;
    color: #003399;
}

.autobook-marketing-page .abm-empty-state h3 {
    font-size: 20px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 8px;
}

.autobook-marketing-page .abm-empty-state p {
    color: #94a3b8;
    font-size: 14px;
}

/* Loading Spinner */
.autobook-marketing-page .abm-loading {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
    font-size: 14px;
}

/* ---- EDITOR FULLSCREEN OVERLAY ---- */
#abm-editor-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    flex-direction: column;
    background: #f0f4ff;
}

#abm-editor-overlay.active {
    display: flex;
}

.abm-editor-header {
    background: #1a1a2e;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
    gap: 12px;
}

.abm-editor-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.abm-editor-title-input {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 8px;
    padding: 8px 14px;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    width: 260px;
    outline: none;
    transition: all 0.2s;
}

.abm-editor-title-input:focus {
    border-color: #4f8ef7;
    background: rgba(255,255,255,0.15);
}

.abm-editor-title-input::placeholder {
    color: rgba(255,255,255,0.4);
}

.abm-editor-header-right {
    display: flex;
    gap: 10px;
    align-items: center;
}

.abm-editor-btn {
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-decoration: none;
}

.abm-editor-btn.ghost {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
}

.abm-editor-btn.ghost:hover {
    background: rgba(255,255,255,0.22);
}

.abm-editor-btn.success {
    background: #10b981;
    color: #fff;
}

.abm-editor-btn.success:hover {
    background: #059669;
    transform: translateY(-2px);
}

.abm-editor-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

#abm-unlayer-editor {
    flex: 1;
    width: 100%;
    min-height: 0;
}

/* ---- TOAST ---- */
#abm-toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.abm-toast {
    background: #1e293b;
    color: #fff;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    animation: abmToastIn 0.3s ease;
    min-width: 250px;
}

.abm-toast.success { border-left: 4px solid #10b981; }
.abm-toast.error   { border-left: 4px solid #ef4444; }
.abm-toast.info    { border-left: 4px solid #4f8ef7; }

@keyframes abmToastIn {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
}

/* ---- DELETE MODAL ---- */
#abm-delete-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 99998;
    display: none;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

#abm-delete-modal.active {
    display: flex;
}

.abm-modal-box {
    background: #fff;
    border-radius: 20px;
    padding: 32px;
    width: 420px;
    max-width: 90vw;
    box-shadow: 0 30px 80px rgba(0,0,0,0.2);
    animation: abmModalIn 0.3s ease;
}

@keyframes abmModalIn {
    from { opacity: 0; transform: scale(0.9) translateY(-20px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}

.abm-modal-box h3 {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 8px;
}

.abm-modal-box p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 24px;
}

.abm-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.abm-modal-btn {
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid #e2e8f0;
    transition: all 0.25s;
}

.abm-modal-btn.cancel {
    background: #fff;
    color: #333;
}

.abm-modal-btn.cancel:hover {
    background: #f8fafc;
}

.abm-modal-btn.del {
    background: #ef4444;
    color: #fff;
    border-color: #ef4444;
}

.abm-modal-btn.del:hover {
    background: #dc2626;
}

/* Responsive */
@media(max-width:991px){
    .autobook-marketing-page .abm-top-header { padding: 30px; }
    .autobook-marketing-page .abm-header-content h2 { font-size: 30px; }
    .autobook-marketing-page .abm-quick-content h3 { font-size: 28px; }
    .autobook-marketing-page .abm-preview-card { margin-top: 25px; }
}

@media(max-width:767px){
    .autobook-marketing-page { padding: 15px; }
    .autobook-marketing-page .abm-top-header,
    .autobook-marketing-page .abm-quick-section { padding: 22px; }
    .autobook-marketing-page .abm-header-content h2 { font-size: 24px; }
    .autobook-marketing-page .abm-section-title { font-size: 24px; }
    .autobook-marketing-page .abm-templates-grid { grid-template-columns: 1fr; }
    .abm-editor-title-input { width: 160px; }
}

</style>

<!-- TOAST CONTAINER -->
<div id="abm-toast-container"></div>

<!-- DELETE MODAL -->
<div id="abm-delete-modal">
    <div class="abm-modal-box">
        <h3><i class="fa-solid fa-trash-can text-danger me-2"></i> Delete Template?</h3>
        <p>This template will be permanently deleted. Are you sure you want to continue?</p>
        <div class="abm-modal-actions">
            <button class="abm-modal-btn cancel" onclick="abmCloseDeleteModal()">Cancel</button>
            <button class="abm-modal-btn del" id="abmConfirmDeleteBtn">Delete</button>
        </div>
    </div>
</div>

<!-- EDITOR FULLSCREEN OVERLAY -->
<div id="abm-editor-overlay">
    <div class="abm-editor-header">
        <div class="abm-editor-header-left">
            <button class="abm-editor-btn ghost" onclick="abmBackToList()">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            <input type="text" class="abm-editor-title-input" id="abmTemplateTitleInput" placeholder="Enter template name...">
        </div>
        <div class="abm-editor-header-right">
            <button class="abm-editor-btn ghost" onclick="abmDownloadTemplate()" id="abmDownloadBtn">
                <i class="fa-solid fa-download"></i> Download HTML
            </button>
            <button class="abm-editor-btn success" onclick="abmSaveTemplate()" id="abmSaveBtn">
                <i class="fa-solid fa-floppy-disk"></i> Save Template
            </button>
        </div>
    </div>
    <div id="abm-unlayer-editor"></div>
</div>

<!-- MAIN PAGE -->
<div class="page-wrapper bg-light-blue autobook-marketing-page mt-5 pt-5" id="abm-main-page">
    <div class="content">

        <!-- Top Header -->
        <div class="abm-top-header">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="abm-header-content">
                        <span class="abm-badge">
                            <i class="fa-solid fa-bullhorn"></i>
                            Marketing Center
                        </span>
                        <h2>Create Stunning Marketing Posts &amp; Videos</h2>
                        <p>
                            Festival wishes, birthday cards, service reminders,
                            WhatsApp creatives and promotional videos for your
                            automobile business.
                        </p>
                        <div class="abm-header-btns">
                            <label for="hc-file" class="btn abm-btn-primary hc-open"><i class="ti ti-camera"></i> Upload Family Photo</label>
                            <a href="#abm-my-templates" class="btn abm-btn-primary" onclick="abmOpenNewEditor()">
                                <i class="fa-solid fa-plus"></i>
                                Create New Post
                            </a>
                            <a href="#" class="btn abm-btn-outline">
                                <i class="fa-solid fa-video"></i>
                                Create Video
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="abm-stats-card">
                        <div class="abm-stat-box">
                            <div class="abm-icon">
                                <i class="fa-solid fa-image"></i>
                            </div>
                            <div>
                                <h4 id="abmStatTotal">—</h4>
                                <p>My Templates</p>
                            </div>
                        </div>
                        <div class="abm-stat-box">
                            <div class="abm-icon purple">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div>
                                <h4>1 Click</h4>
                                <p>WhatsApp Share</p>
                            </div>
                        </div>
                        <div class="abm-stat-box">
                            <div class="abm-icon orange">
                                <i class="fa-solid fa-download"></i>
                            </div>
                            <div>
                                <h4 id="abmStatDownloads">—</h4>
                                <p>Total Downloads</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.happy_customers')

        <!-- Main Feature Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="abm-feature-card" onclick="abmOpenNewEditor()">
                    <div class="abm-card-icon gradient-1">
                        <i class="fa-solid fa-star-and-crescent"></i>
                    </div>
                    <h4>Festival Templates</h4>
                    <p>Diwali, Holi, Navratri, New Year and all ready-made designs for every occasion.</p>
                    <span class="abm-card-btn">
                        Create Template <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="abm-feature-card" onclick="location.hash='birthday'">
                    <div class="abm-card-icon gradient-2">
                        <i class="fa-solid fa-cake-candles"></i>
                    </div>
                    <h4>Birthday Wishes</h4>
                    <p>Add a photo and a name to create a personalised birthday post.</p>
                    <span class="abm-card-btn">
                        Open Module <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="abm-feature-card" onclick="abmOpenNewEditor()">
                    <div class="abm-card-icon gradient-3">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <h4>Service Reminder</h4>
                    <p>Send service due, insurance renewal and oil change reminders automatically.</p>
                    <span class="abm-card-btn">
                        Manage Reminders <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="abm-feature-card" onclick="abmOpenNewEditor()">
                    <div class="abm-card-icon gradient-4">
                        <i class="fa-solid fa-film"></i>
                    </div>
                    <h4>Video Creator</h4>
                    <p>Create promotional reels and automobile marketing videos with ease.</p>
                    <span class="abm-card-btn">
                        Start Creating <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="abm-quick-section">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="abm-quick-content">
                        <span class="abm-small-title">QUICK MARKETING FLOW</span>
                        <h3>Upload Logo &amp; Generate Ready Post in Seconds</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="abm-step-card" onclick="abmOpenNewEditor()">
                                    <span>01</span>
                                    <h5>Select Template</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="abm-step-card" onclick="abmOpenNewEditor()">
                                    <span>02</span>
                                    <h5>Upload Logo</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="abm-step-card" onclick="abmOpenNewEditor()">
                                    <span>03</span>
                                    <h5>Download &amp; Share</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="abm-preview-card">
                        <img src="{{ asset('assets/img/marketing.webp') }}" alt="Marketing Preview">
                        <div class="abm-preview-overlay">
                            <h5>Ready Marketing Template</h5>
                            <p>Instagram &bull; WhatsApp &bull; Facebook</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Templates Section -->
        <div class="abm-template-section" id="abm-my-templates">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                <div>
                    <h3 class="abm-section-title">My Templates</h3>
                    <p class="abm-section-subtitle">Manage your saved marketing templates</p>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="abm-search-box">
                        <span class="search-ic"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" id="abmSearchInput" placeholder="Search templates..." oninput="abmRenderTemplates()">
                    </div>
                    <button class="btn abm-btn-primary" style="background:#003399;color:#fff;border-radius:14px;padding:10px 20px;font-weight:600;border:none;cursor:pointer;" onclick="abmOpenNewEditor()">
                        <i class="fa-solid fa-plus"></i> New Template
                    </button>
                </div>
            </div>

            <!-- Grid -->
            <div class="abm-templates-grid" id="abmTemplatesGrid">
                <div class="abm-loading">
                    <i class="fa-solid fa-spinner fa-spin fa-2x mb-2"></i><br>
                    Loading templates...
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Unlayer Script -->
<script src="//editor.unlayer.com/embed.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
// ============================================================
// CONFIG — update these URLs if your routes differ
// ============================================================
var ABM_ROUTES = {
    list:    '{{ route("marketing.templates.list") }}',
    store:   '{{ route("marketing.templates.store") }}',
    update:  '{{ url("marketing/templates") }}',    // /{id}  PUT
    destroy: '{{ url("marketing/templates") }}',    // /{id}  DELETE
    download:'{{ url("marketing/templates") }}',    // /{id}/download  POST
};

var ABM_CSRF = '{{ csrf_token() }}';

// ============================================================
// STATE
// ============================================================
var abmTemplates      = [];
var abmTotalDownloads = 0;
var abmCurrentEditId  = null;
var abmUnlayerReady   = false;
var abmDeleteTargetId = null;

// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
    abmLoadTemplates();
});

// ============================================================
// API HELPERS
// ============================================================
function abmApiFetch(url, method, body) {
    var opts = {
        method: method || 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': ABM_CSRF,
            'Accept': 'application/json',
        },
    };
    if (body) opts.body = JSON.stringify(body);
    return fetch(url, opts).then(function (res) {
        return res.json().then(function (data) {
            if (!res.ok) {
                var msg = (data.message) || 'Server error (' + res.status + ')';
                throw new Error(msg);
            }
            return data;
        });
    });
}

// ============================================================
// LOAD TEMPLATES FROM DATABASE
// ============================================================
function abmLoadTemplates() {
    document.getElementById('abmTemplatesGrid').innerHTML =
        '<div class="abm-loading"><i class="fa-solid fa-spinner fa-spin fa-2x mb-2"></i><br>Loading templates...</div>';

    abmApiFetch(ABM_ROUTES.list)
        .then(function (data) {
            abmTemplates      = data.templates || [];
            abmTotalDownloads = data.total_downloads || 0;
            abmUpdateHeaderStats();
            abmRenderTemplates();
        })
        .catch(function (err) {
            abmShowToast('Failed to load templates: ' + err.message, 'error');
            document.getElementById('abmTemplatesGrid').innerHTML =
                '<div class="abm-empty-state">'
                + '<div class="empty-ico"><i class="fa-solid fa-triangle-exclamation"></i></div>'
                + '<h3>Could not load templates</h3>'
                + '<p>' + abmEscapeHtml(err.message) + '</p>'
                + '</div>';
        });
}

// ============================================================
// RENDER TEMPLATES GRID
// ============================================================
function abmRenderTemplates() {
    var grid   = document.getElementById('abmTemplatesGrid');
    var search = document.getElementById('abmSearchInput').value.toLowerCase();

    var filtered = abmTemplates.filter(function (t) {
        return t.name.toLowerCase().includes(search);
    });

    var html = '<div class="abm-new-tpl-card" onclick="abmOpenNewEditor()">'
        + '<div class="plus-icon"><i class="fa-solid fa-plus"></i></div>'
        + '<h4>Create New Template</h4>'
        + '<p>Design with the Unlayer editor</p>'
        + '</div>';

    if (filtered.length === 0) {
        html += '<div class="abm-empty-state">'
            + '<div class="empty-ico"><i class="fa-solid fa-palette"></i></div>'
            + '<h3>No templates found</h3>'
            + '<p>Create your first template and start promoting your brand</p>'
            + '</div>';
    } else {
        filtered.forEach(function (t) {
            var d       = new Date(t.created);
            var months  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            var dateStr = d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();

            var preview = t.html
                ? t.html.substring(0, 300).replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim() + '...'
                : 'Preview available after save';

            html += '<div class="abm-tpl-card">'
                + '<div class="abm-tpl-preview">'
                +   '<div class="abm-tpl-preview-inner">' + abmEscapeHtml(preview) + '</div>'
                + '</div>'
                + '<div class="abm-tpl-info">'
                +   '<div class="abm-tpl-meta">'
                +     '<h5>' + abmEscapeHtml(t.name) + '</h5>'
                +     '<span><i class="fa-regular fa-calendar me-1"></i>' + dateStr + '</span>'
                +   '</div>'
                +   '<div class="abm-tpl-actions">'
                +     '<button class="btn btn-edit" onclick="abmEditTemplate(' + t.id + ')">'
                +       '<i class="fa-solid fa-pen-to-square"></i> Edit'
                +     '</button>'
                +     '<button class="btn btn-dl" onclick="abmDownloadTemplateById(' + t.id + ')">'
                +       '<i class="fa-solid fa-download"></i>'
                +     '</button>'
                +     '<button class="btn btn-del" onclick="abmOpenDeleteModal(' + t.id + ')">'
                +       '<i class="fa-solid fa-trash-can"></i>'
                +     '</button>'
                +   '</div>'
                + '</div>'
                + '</div>';
        });
    }

    grid.innerHTML = html;
}

function abmUpdateHeaderStats() {
    var el = document.getElementById('abmStatTotal');
    if (el) el.textContent = abmTemplates.length;
    var dl = document.getElementById('abmStatDownloads');
    if (dl) dl.textContent = abmTotalDownloads;
}

// ============================================================
// EDITOR
// ============================================================
function abmOpenNewEditor() {
    abmCurrentEditId = null;
    document.getElementById('abmTemplateTitleInput').value = '';
    abmShowEditor();
    setTimeout(abmInitUnlayer, 200);
}

function abmEditTemplate(id) {
    var tpl = abmTemplates.find(function (t) { return t.id == id; });
    if (!tpl) { abmShowToast('Template not found.', 'error'); return; }

    abmCurrentEditId = id;
    document.getElementById('abmTemplateTitleInput').value = tpl.name;
    abmShowEditor();

    setTimeout(function () {
        abmInitUnlayer(function () {
            if (tpl.design_json) {
                try {
                    unlayer.loadDesign(JSON.parse(tpl.design_json));
                } catch (e) {
                    abmShowToast('Could not load design: ' + e.message, 'error');
                }
            }
        });
    }, 200);
}

function abmShowEditor() {
    document.getElementById('abm-editor-overlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function abmBackToList() {
    document.getElementById('abm-editor-overlay').classList.remove('active');
    document.body.style.overflow = '';
    abmUnlayerReady = false;
    document.getElementById('abm-unlayer-editor').innerHTML = '';
    abmLoadTemplates(); // refresh from DB
}

function abmInitUnlayer(callback) {
    document.getElementById('abm-unlayer-editor').innerHTML = '';

    if (typeof unlayer === 'undefined') {
        abmShowToast('Unlayer editor failed to load. Please refresh the page.', 'error');
        return;
    }

    unlayer.init({
        id: 'abm-unlayer-editor',
        projectId: 1234,
        displayMode: 'email',
        tools: { social: { enabled: true } },
        mergeTags: {
            groups: [
                {
                    id: 1,
                    name: 'Customer Info',
                    tags: [
                        { id: 1, name: 'Name',         value: '{name}'         },
                        { id: 2, name: 'Email',        value: '{email}'        },
                        { id: 3, name: 'Mobile',       value: '{mobile}'       },
                        { id: 4, name: 'Vehicle No',   value: '{vehicle_no}'   },
                        { id: 5, name: 'Service Date', value: '{service_date}' },
                    ],
                },
            ],
        },
    });

    abmUnlayerReady = true;
    if (callback) setTimeout(callback, 800);
}

// ============================================================
// SAVE TO DATABASE
// ============================================================
function abmSaveTemplate() {
    if (!abmUnlayerReady) {
        abmShowToast('Editor is not ready yet.', 'error');
        return;
    }

    var name = document.getElementById('abmTemplateTitleInput').value.trim();
    if (!name) {
        document.getElementById('abmTemplateTitleInput').focus();
        abmShowToast('Please enter a template name first!', 'error');
        return;
    }

    var saveBtn = document.getElementById('abmSaveBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

    unlayer.exportHtml(function (data) {
        var payload = {
            name:        name,
            html:        data.html,
            design_json: JSON.stringify(data.design),
        };

        var isUpdate = !!abmCurrentEditId;
        var url      = isUpdate
            ? ABM_ROUTES.update + '/' + abmCurrentEditId
            : ABM_ROUTES.store;
        var method   = isUpdate ? 'PUT' : 'POST';

        abmApiFetch(url, method, payload)
            .then(function (res) {
                var tpl = res.template;

                if (isUpdate) {
                    var idx = abmTemplates.findIndex(function (t) { return t.id == abmCurrentEditId; });
                    if (idx !== -1) abmTemplates[idx] = tpl;
                } else {
                    abmTemplates.unshift(tpl);
                    abmCurrentEditId = tpl.id;
                }

                abmUpdateHeaderStats();
                abmShowToast('<i class="fa-solid fa-circle-check"></i> Template saved successfully!', 'success');
            })
            .catch(function (err) {
                abmShowToast('Save failed: ' + err.message, 'error');
            })
            .finally(function () {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Template';
            });
    });
}

// ============================================================
// DOWNLOAD HTML
// ============================================================
function abmDownloadTemplate() {

    if (!abmUnlayerReady) {
        abmShowToast('Editor is not ready.', 'error');
        return;
    }

    unlayer.exportHtml(function(data) {

        const tempDiv = document.createElement('div');
        tempDiv.style.position = 'absolute';
        tempDiv.style.left = '-99999px';
        tempDiv.style.width = '1080px';
        tempDiv.innerHTML = data.html;

        document.body.appendChild(tempDiv);

        html2canvas(tempDiv, {
            scale: 2,
            useCORS: true
        }).then(function(canvas) {

            const link = document.createElement('a');

            const fileName =
                (document.getElementById('abmTemplateTitleInput').value || 'template')
                .replace(/\s+/g,'_');

            link.download = fileName + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();

            document.body.removeChild(tempDiv);

            if (abmCurrentEditId) {

                abmApiFetch(
                    ABM_ROUTES.download + '/' + abmCurrentEditId + '/download',
                    'POST'
                ).then(function() {

                    abmTotalDownloads++;
                    abmUpdateHeaderStats();

                }).catch(function(){});

            }

            abmShowToast(
                '<i class="fa-solid fa-image"></i> PNG Downloaded',
                'success'
            );

        });

    });

}

function abmDownloadTemplateById(id) {
    var tpl = abmTemplates.find(function (t) { return t.id == id; });
    if (!tpl || !tpl.html) {
        abmShowToast('Please save the template before downloading.', 'error');
        return;
    }

    abmTriggerDownload(tpl.html, tpl.name);

    abmApiFetch(ABM_ROUTES.download + '/' + id + '/download', 'POST')
        .then(function () {
            abmTotalDownloads++;
            abmUpdateHeaderStats();
        })
        .catch(function () {}); // silent
}

function abmTriggerDownload(html, name) {

    const tempDiv = document.createElement('div');

    tempDiv.style.position = 'absolute';
    tempDiv.style.left = '-99999px';
    tempDiv.style.top = '0';
    tempDiv.style.width = '1080px';

    tempDiv.innerHTML = html;

    document.body.appendChild(tempDiv);

    html2canvas(tempDiv, {
        scale: 2,
        useCORS: true,
        allowTaint: true
    }).then(function(canvas) {

        const link = document.createElement('a');

        link.download = name.replace(/\s+/g, '_') + '.png';

        link.href = canvas.toDataURL('image/png');

        link.click();

        document.body.removeChild(tempDiv);

        abmShowToast(
            '<i class="fa-solid fa-image"></i> PNG Downloaded',
            'success'
        );

    }).catch(function(error){

        document.body.removeChild(tempDiv);

        abmShowToast(
            'PNG generation failed',
            'error'
        );

        console.error(error);

    });

}

// ============================================================
// DELETE
// ============================================================
function abmOpenDeleteModal(id) {
    abmDeleteTargetId = id;
    document.getElementById('abm-delete-modal').classList.add('active');
    document.getElementById('abmConfirmDeleteBtn').onclick = abmConfirmDelete;
}

function abmCloseDeleteModal() {
    abmDeleteTargetId = null;
    document.getElementById('abm-delete-modal').classList.remove('active');
}

function abmConfirmDelete() {
    if (!abmDeleteTargetId) return;

    var delBtn = document.getElementById('abmConfirmDeleteBtn');
    delBtn.disabled = true;
    delBtn.textContent = 'Deleting...';

    abmApiFetch(ABM_ROUTES.destroy + '/' + abmDeleteTargetId, 'DELETE')
        .then(function () {
            abmTemplates = abmTemplates.filter(function (t) { return t.id != abmDeleteTargetId; });
            abmCloseDeleteModal();
            abmRenderTemplates();
            abmUpdateHeaderStats();
            abmShowToast('<i class="fa-solid fa-trash-can"></i> Template deleted.', 'info');
        })
        .catch(function (err) {
            abmShowToast('Delete failed: ' + err.message, 'error');
        })
        .finally(function () {
            delBtn.disabled   = false;
            delBtn.textContent = 'Delete';
        });
}

document.getElementById('abm-delete-modal').addEventListener('click', function (e) {
    if (e.target === this) abmCloseDeleteModal();
});

// ============================================================
// UTILS
// ============================================================
function abmEscapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function abmShowToast(msg, type) {
    type = type || 'info';
    var container = document.getElementById('abm-toast-container');
    var toast     = document.createElement('div');
    toast.className   = 'abm-toast ' + type;
    toast.innerHTML   = msg;
    container.appendChild(toast);
    setTimeout(function () {
        toast.style.opacity   = '0';
        toast.style.transform = 'translateX(30px)';
        toast.style.transition = '0.3s';
        setTimeout(function () { toast.remove(); }, 300);
    }, 3500);
}
</script>

@endsection
