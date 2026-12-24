@extends('layouts.app')
@section('title', 'Marketing Center')

@section('content')

@php
    $logo = !empty($company->logoImages)
        ? asset('company_logo/' . $company->logoImages)
        : asset('company_logo/default.jpg');
@endphp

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

/* =========================================================
   EXCELLENCE AWARD — PHOTO UPLOAD CARD (congrats-c4)
   Logo moved to left (sits over uploaded photo background)
   Top 60% = uploaded photo area, Bottom 40% = title + tagline
   Footer = identical structure/markup to other congrats cards
========================================================= */
.congrats-c4 {
    width: 100%;
    max-width: 600px;
    aspect-ratio: 4 / 5;
    margin: 20px auto;
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    font-family: 'Poppins', sans-serif;
    background: #0a1628;
    display: flex;
    flex-direction: column;
}

.congrats-c4 * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.congrats-c4 .card-body {
    display: flex;
    flex-direction: column;
    height: 100%;
}

/* ---- 60% PHOTO ZONE ---- */
.congrats-c4 .c4-photo-zone {
    position: relative;
    height: 60%;
    width: 100%;
    flex-shrink: 0;
    overflow: hidden;
    background: linear-gradient(135deg, #040d1f 0%, #0a1e4a 60%, #0a1628 100%);
}

.congrats-c4 .c4-photo-zone .c4-uploaded-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 1;
    display: none;
}

.congrats-c4 .c4-photo-zone.has-photo .c4-uploaded-img {
    display: block;
}

.congrats-c4 .c4-photo-zone.has-photo .c4-photo-placeholder {
    display: none;
}

/* dark gradient so logo + badge stay readable over any photo */
.congrats-c4 .c4-photo-overlay {
    position: absolute;
    inset: 0;
    z-index: 2;
    background: linear-gradient(180deg, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.05) 35%, rgba(0,0,0,0.1) 70%, rgba(0,0,0,0.65) 100%);
    pointer-events: none;
}

.congrats-c4 .c4-photo-placeholder {
    position: absolute;
    inset: 0;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    color: rgba(138,180,248,0.85);
    background:
        radial-gradient(circle at 30% 20%, rgba(138,180,248,0.12) 0%, transparent 60%),
        radial-gradient(circle at 80% 80%, rgba(138,180,248,0.08) 0%, transparent 60%);
}

.congrats-c4 .c4-photo-placeholder .c4-upload-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    border: 2px dashed rgba(138,180,248,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.congrats-c4 .c4-photo-placeholder span {
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* ---- TOP HEADER: logo LEFT, badge removed ---- */
.congrats-c4 .top-header {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 20px 0 0 24px;
    z-index: 5;
}

.congrats-c4 .brand-logo-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
}

.congrats-c4 .brand-logo {
    object-fit: contain;
}

/* Hidden file input + change-photo trigger button */
.congrats-c4 .c4-file-input {
    display: none;
}

.congrats-c4 .c4-change-photo-btn {
    position: absolute;
    top: 20px;
    right: 16px;
    z-index: 6;
    background: rgba(0,0,0,0.55);
    color: #fff;
    border: 1px solid rgba(212,175,55,0.5);
    border-radius: 30px;
    padding: 8px 14px;
    font-size: 0.72rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(4px);
    transition: 0.25s;
}

.congrats-c4 .c4-change-photo-btn:hover {
    background: rgba(212,175,55,0.85);
    color: #0a0a0a;
}

/* ---- BOTTOM 40% — TITLE + TAGLINE ZONE ---- */
.congrats-c4 .c4-text-zone {
    position: relative;
    height: 29%;
    width: 100%;
    flex-shrink: 0;
    background: linear-gradient(135deg, #0a1628 0%, #0d1f4a 45%, #1a2f5e 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    /* padding: 14px 22px 0; */
    text-align: center;
    overflow: hidden;
}

.congrats-c4 .c4-text-zone .c4-orb {
    position: absolute;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(138,180,248,0.20) 0%, transparent 70%);
    top: -90px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
}

.congrats-c4 .c4-content-inner {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.congrats-c4 .c4-title {
    font-family: 'Cinzel', serif;
    font-size: 2.15rem;
    font-weight: 900;
    letter-spacing: 2px;
    line-height: 1.05;
    background: linear-gradient(135deg, #e8f0ff, #8ab4f8, #4d8ef7, #8ab4f8, #e8f0ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 2px 8px rgba(138,180,248,0.5));
    margin-bottom: 8px;
}

/* ---- RIBBON + BOW (sits right under the title, above the divider) ---- */
.congrats-c4 .c4-ribbon-wrap {
    position: relative;
    width: 100%;
    max-width: 100%;   /* 👈 pehle 260px tha, ab full */
    height: 56px;
    margin: 2px 0 4px;
    left: 0;
}

.congrats-c4 .c4-divider {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    max-width: 220px;
    margin: 4px 0 10px;
}

.congrats-c4 .c4-divider span {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, #8ab4f8, transparent);
}

.congrats-c4 .c4-divider .diamond {
    width: 7px;
    height: 7px;
    background: #8ab4f8;
    transform: rotate(45deg);
    box-shadow: 0 0 6px rgba(138,180,248,0.8);
    flex: none;
}

.congrats-c4 .c4-tagline {
    font-size: 0.82rem;
    line-height: 1.5;
    color: rgba(255,255,255,0.75);
    font-weight: 500;
    /* max-width: 320px; */
}

.congrats-c4 .c4-tagline .line2 {
    display: block;
}

/* ---- FOOTER (identical structure to other congrats cards) ---- */
.congrats-c4 .footer-branding {
    display: flex;
    width: 100%;
    height: 65px;
    position: relative;
    background: transparent;
    overflow: hidden;
    z-index: 10;
    flex-shrink: 0;
}

.congrats-c4 .right-section {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 100%;
    background: #1d3878;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 0 5px 0 0;
    gap: 4px;
    z-index: 1;
}

.congrats-c4 .white-content-polygon {
    position: absolute;
    bottom: 0;
    height: 100%;
    width: 44%;
    background-color: #ffffff;
    margin-left: 10px;
    transform: skew(-20deg);
    z-index: 2;
    display: flex;
    align-items: center;
    padding-left: 16px;
}

.congrats-c4 .unskew-content {
    transform: skew(20deg);
}

.congrats-c4 .dealer-info {
    margin-top: -4px;
}

.congrats-c4 .dealer-name {
    font-size: 12px;
    font-weight: 900;
    line-height: 1.1;
    white-space: break-spaces;
}

.congrats-c4 .dealer-name .red-text {
    color: #e60012;
}

.congrats-c4 .dealer-name .blue-text {
    color: #003366;
}

.congrats-c4 .web-link-wrapper {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

.congrats-c4 .globe-icon {
    width: 14px;
    height: 14px;
    color: #003366;
    flex-shrink: 0;
}

.congrats-c4 .dealer-link {
    font-size: 7px;
    color: #003366;
    text-decoration: none;
    font-weight: 700;
}

.congrats-c4 .location-details {
    display: flex;
    flex-direction: column;
    color: #ffffff;
    margin-right: 6px;
}

.congrats-c4 .city {
    font-size: 14px;
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: 0.5px;
}

.congrats-c4 .address {
    font-size: 13px;
    font-weight: 700;
    opacity: 0.95;
    letter-spacing: 0.2px;
}

.congrats-c4 .contact-phone {
    background: #e60012;
    color: #ffffff;
    font-weight: 800;
    font-size: 0.95rem;
    padding: 6px 14px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 10px rgba(230,18,20,0.24);
    text-decoration: none;
}

.congrats-c4 .contact-phone svg {
    width: 14px;
    height: 14px;
}

.congrats-c4 .premium-logo-wrapper {
    background: #ffffff;
    height: 56px;
    width: 56px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 2px;
    padding: 4px;
}

.congrats-c4 .premium-logo-wrapper img {
    height: 24px;
    width: auto;
}

.congrats-c4 .premium-logo-wrapper span {
    font-size: 0.32rem;
    font-weight: 900;
    color: #000000;
    text-align: center;
    line-height: 1;
    margin-top: 3px;
    white-space: nowrap;
}

@media (max-width: 1440px) and (min-width: 1023px) {
.congrats-c4 .c4-ribbon-wrap {
    height: 40px !important;
}
.congrats-c4 .white-content-polygon{
        bottom: 8px;

}
.congrats-c4 .right-section {
    padding: 0 5px 20px 0;
}
.congrats-c4 .c4-title {
    font-size: 14px !important;
}
.congrats-c4 .c4-tagline
 {
    font-size: 11px !important;
}
.congrats-c4 .city {
    font-size: 12px !important;
}
.congrats-c4 .contact-phone {
        padding: 6px 6px !important;
        font-size: 8px !important;
}
.col-card {
    max-width: max-content !important;
}
}

@media(max-width:768px){
    .congrats-c4 .location-details { margin-right: 0; }
    .congrats-c4 .dealer-name { font-size: 12px; }
    .congrats-c4 .dealer-link { font-size: 5px; }
    .congrats-c4 .address { font-size: 9px; }
    .congrats-c4 .city { font-size: 14px; }
    .congrats-c4 .contact-phone { font-size: 8px; }
    .congrats-c4 .c4-title { font-size: 1.6rem; }
    .congrats-c4 .c4-tagline { font-size: 0.74rem; }
    .congrats-c4 .brand-logo-wrap { width: 52px; height: 52px; }
}
/* ==========================
   TABLET VIEW
========================== */
@media (max-width: 991px) {

    .congrats-c4 {
        max-width: 500px;
    }
    .congrats-c4 .top-header {
        padding: 13px 0 0 60px !important;
    }
    .congrats-c4 .c4-title {
        font-size: 1.8rem;
        letter-spacing: 1px;
    }

    .congrats-c4 .c4-tagline {
        font-size: 0.72rem;
        padding: 0 15px;
    }

    .congrats-c4 .brand-logo {
        max-width: 140px;
        height: auto;
    }

    .congrats-c4 .footer-branding {
        height: 60px;
    }

    .congrats-c4 .city {
        font-size: 12px;
    }

    .congrats-c4 .contact-phone {
        font-size: 11px;
        padding: 5px 10px;
    }
}


/* ==========================
   MOBILE VIEW
========================== */
@media (max-width: 767px) {

    .congrats-c4 {
        max-width: 100%;
        border-radius: 12px;
    }

    .congrats-c4 .top-header {
        padding: 13px 0 0 20px !important;
    }

    .congrats-c4 .brand-logo {
        max-width: 95px;
        height: auto;
    }

    .congrats-c4 .c4-photo-zone {
        height: 58%;
    }

    .congrats-c4 .c4-text-zone {
        height: 30%;
        padding: 10px 0px;
    }

    .congrats-c4 .c4-title {
        font-size: 1rem;
        letter-spacing: 1px;
        line-height: 1.1;
        margin-bottom: 4px;
    }

    .congrats-c4 .c4-ribbon-wrap {
        height: 40px;
        margin-bottom: 5px;
    }

    .congrats-c4 .c4-tagline {
        font-size: 0.55rem;
        line-height: 1.3;
        padding: 0 12px;
    }

    .congrats-c4 .footer-branding {
        height: 52px;
    }

    .congrats-c4 .white-content-polygon {
        width: 42%;
    }

    .congrats-c4 .dealer-name {
        font-size: 12px;
        line-height: 1.1;
    }

    .congrats-c4 .dealer-link {
        font-size: 5px;
    }

    .congrats-c4 .city {
        font-size: 14px;
    }

    .congrats-c4 .address {
        font-size: 7px;
    }

    .congrats-c4 .contact-phone {
        font-size: 8px;
        padding: 4px 8px;
        gap: 3px;
    }

    .congrats-c4 .contact-phone svg {
        width: 10px;
        height: 10px;
    }

    .congrats-c4 .location-details {
        margin-right: 3px;
    }
}
/* PURANA */
.congrats-c4 .c4-ribbon-wrap {
    height: 56px;
}

/* NAYA — bas height badlo */
.congrats-c4 .c4-ribbon-wrap {
    height: 68px;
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
                <div class="abm-feature-card" onclick="abmOpenNewEditor()">
                    <div class="abm-card-icon gradient-2">
                        <i class="fa-solid fa-cake-candles"></i>
                    </div>
                    <h4>Birthday Wishes</h4>
                    <p>Auto generate birthday cards and personalized WhatsApp wishes for your customers.</p>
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

        <div class="abm-template-section mt-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                <div>
                    <h3 class="abm-section-title">Ready Template</h3>
                </div>
            </div>
            <div class="row cust-row">

                    <!-- CONGRATS CARD 4 — Excellence Award (Photo Upload Version) -->
                    <div class="col-card">
                        <div class="congrats-card congrats-c4">
                            <div class="card-body">

                                <!-- 60% PHOTO ZONE -->
                                <div class="c4-photo-zone" id="c4PhotoZone">
                                    <img src="" alt="Uploaded photo" class="c4-uploaded-img" id="c4UploadedImg">
                                    <div class="c4-photo-overlay"></div>

                                    <!-- Logo LEFT -->
                                    <div class="top-header">
                                        <div class="brand-logo-wrap">
                                            <img src="{{ $logo }}" alt="Suzuki" class="brand-logo" />
                                        </div>
                                    </div>

                                    <!-- Hidden file input -->
                                    <input type="file" accept="image/*" id="c4PhotoInput" class="c4-file-input">

                                    <!-- Placeholder -->
                                    <div class="c4-photo-placeholder" id="c4PhotoPlaceholder" onclick="document.getElementById('c4PhotoInput').click()">
                                        <div class="c4-upload-icon"><i class="fa-solid fa-image"></i></div>
                                        <span>Click to upload photo</span>
                                    </div>
                                </div>

                                <!-- 40% TEXT ZONE -->
                                <div class="c4-text-zone">
                                    <div class="c4-orb"></div>
                                    <!-- RIBBON + BOW (FULL WIDTH) -->
                                    <div class="c4-ribbon-wrap">
                                        <svg viewBox="0 0 400 70" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;overflow:visible;" preserveAspectRatio="none">
                                            <defs>
                                                <linearGradient id="c4rs1" x1="0%" y1="0%" x2="0%" y2="100%">
                                                    <stop offset="0%" stop-color="#ff4d4d"/>
                                                    <stop offset="50%" stop-color="#d10000"/>
                                                    <stop offset="100%" stop-color="#7a0000"/>
                                                </linearGradient>
                                                <linearGradient id="c4Bow1" x1="0%" y1="0%" x2="100%" y2="100%">
                                                    <stop offset="0%" stop-color="#ff3b3b"/>
                                                    <stop offset="45%" stop-color="#c40d0d"/>
                                                    <stop offset="100%" stop-color="#7a0000"/>
                                                </linearGradient>
                                                <linearGradient id="c4Tail1" x1="0%" y1="0%" x2="0%" y2="100%">
                                                    <stop offset="0%" stop-color="#c40d0d"/>
                                                    <stop offset="100%" stop-color="#5e0000"/>
                                                </linearGradient>
                                            </defs>

                                            <path d="M0,30 C70,10 140,42 195,35 C250,28 330,8 400,28
                                                    L400,42 C330,22 250,42 195,49 C140,56 70,24 0,44 Z"
                                                fill="url(#c4rs1)"/>

                                            <path d="M0,32 C70,12 140,44 195,37 C250,30 330,10 400,30"
                                                stroke="#ff9999" stroke-width="1.2" fill="none" opacity="0.5"/>

                                            <path d="M188,38 L178,68 L186,62 L192,68 L190,40 Z" fill="url(#c4Tail1)"/>
                                            <path d="M212,38 L222,68 L214,62 L208,68 L210,40 Z" fill="url(#c4Tail1)"/>

                                            <path d="M200,35 C200,35 170,18 162,28 C155,37 168,46 200,38 Z" fill="url(#c4Bow1)"/>
                                            <path d="M200,35 C200,35 230,18 238,28 C245,37 232,46 200,38 Z" fill="url(#c4Bow1)"/>

                                            <path d="M174,27 C170,30 172,36 182,37" stroke="#ff9999" stroke-width="1.3" fill="none" opacity="0.7"/>
                                            <path d="M226,27 C230,30 228,36 218,37" stroke="#ff9999" stroke-width="1.3" fill="none" opacity="0.7"/>

                                            <ellipse cx="200" cy="37" rx="9" ry="8" fill="url(#c4Bow1)"/>
                                            <ellipse cx="200" cy="35" rx="5" ry="3.5" fill="#ff5b5b" opacity="0.6"/>
                                        </svg>
                                    </div>

                                    <!-- RIBBON + BOW — Professional Pinched Style -->
                                    <!-- <div class="c4-ribbon-wrap" style="position:relative;width:100%;height:68px;margin:2px 0 4px;flex-shrink:0;">
                                        <svg viewBox="0 0 600 68" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;display:block;" preserveAspectRatio="none">
                                        <defs>

                                            <linearGradient id="rLG" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%"   stop-color="#ff2a45"/>
                                            <stop offset="30%"  stop-color="#cc0018"/>
                                            <stop offset="65%"  stop-color="#a80012"/>
                                            <stop offset="100%" stop-color="#6e000c"/>
                                            </linearGradient>

                                            <linearGradient id="rRG" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%"   stop-color="#ff2a45"/>
                                            <stop offset="30%"  stop-color="#cc0018"/>
                                            <stop offset="65%"  stop-color="#a80012"/>
                                            <stop offset="100%" stop-color="#6e000c"/>
                                            </linearGradient>

                                            <linearGradient id="sheen" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%"   stop-color="#ffffff" stop-opacity="0.28"/>
                                            <stop offset="45%"  stop-color="#ffffff" stop-opacity="0.06"/>
                                            <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                                            </linearGradient>

                                            <radialGradient id="bLG" cx="62%" cy="28%" r="68%">
                                            <stop offset="0%"   stop-color="#ff5566"/>
                                            <stop offset="40%"  stop-color="#d40018"/>
                                            <stop offset="100%" stop-color="#7a000e"/>
                                            </radialGradient>
                                            <radialGradient id="bRG" cx="38%" cy="28%" r="68%">
                                            <stop offset="0%"   stop-color="#ff5566"/>
                                            <stop offset="40%"  stop-color="#d40018"/>
                                            <stop offset="100%" stop-color="#7a000e"/>
                                            </radialGradient>

                                            <radialGradient id="kG" cx="50%" cy="32%" r="62%">
                                            <stop offset="0%"   stop-color="#ff6677"/>
                                            <stop offset="50%"  stop-color="#cc001a"/>
                                            <stop offset="100%" stop-color="#6b0010"/>
                                            </radialGradient>

                                            <linearGradient id="tG" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%"   stop-color="#b50015"/>
                                            <stop offset="100%" stop-color="#5e000b"/>
                                            </linearGradient>

                                            <linearGradient id="eL" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%"   stop-color="#000000" stop-opacity="0.3"/>
                                            <stop offset="100%" stop-color="#000000" stop-opacity="0"/>
                                            </linearGradient>

                                            <linearGradient id="eR" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%"   stop-color="#000000" stop-opacity="0"/>
                                            <stop offset="100%" stop-color="#000000" stop-opacity="0.3"/>
                                            </linearGradient>

                                        </defs>

                                        <path d="M 22,8
                                                L 270,28
                                                L 270,40
                                                L 22,60
                                                Z"
                                                fill="url(#rLG)"/>

                                        <path d="M 0,8 L 22,34 L 0,60 Z"
                                                fill="#0a1628"/>

                                        <path d="M 22,8 L 270,28 L 270,33 L 22,13 Z"
                                                fill="url(#sheen)"/>

                                        <line x1="22" y1="8"  x2="270" y2="28" stroke="#ff5566" stroke-width="0.7" opacity="0.5"/>

                                        <line x1="22" y1="60" x2="270" y2="40" stroke="#4a0008" stroke-width="0.8" opacity="0.6"/>

                                        <path d="M 22,8 L 60,8 L 60,60 L 22,60 Z" fill="url(#eL)" opacity="0.5"/>

                                        <path d="M 330,28
                                                L 578,8
                                                L 578,60
                                                L 330,40
                                                Z"
                                                fill="url(#rRG)"/>

                                        <path d="M 600,8 L 578,34 L 600,60 Z"
                                                fill="#0a1628"/>

                                        <path d="M 330,28 L 578,8 L 578,13 L 330,33 Z"
                                                fill="url(#sheen)"/>

                                        <line x1="330" y1="28" x2="578" y2="8"  stroke="#ff5566" stroke-width="0.7" opacity="0.5"/>

                                        <line x1="330" y1="40" x2="578" y2="60" stroke="#4a0008" stroke-width="0.8" opacity="0.6"/>

                                        <path d="M 540,8 L 578,8 L 578,60 L 540,60 Z" fill="url(#eR)" opacity="0.5"/>

                                        <path d="M 292,42 L 278,68 L 288,61 L 295,68 L 298,42 Z"
                                                fill="url(#tG)"/>

                                        <line x1="293" y1="42" x2="285" y2="66" stroke="#ff4455" stroke-width="0.8" opacity="0.35"/>

                                        <path d="M 308,42 L 322,68 L 312,61 L 305,68 L 302,42 Z"
                                                fill="url(#tG)"/>

                                        <line x1="307" y1="42" x2="315" y2="66" stroke="#ff4455" stroke-width="0.8" opacity="0.35"/>

                                        <path d="M 300,34
                                                C 300,34  262,6  240,14
                                                C 222,21  226,38  252,41
                                                C 272,44  295,36  300,34
                                                Z"
                                                fill="url(#bLG)"/>

                                        <path d="M 300,34 C 278,33 258,33 252,38"
                                                stroke="#5a0008" stroke-width="1.4" fill="none" opacity="0.55"/>

                                        <path d="M 248,12 C 238,20 238,32 248,37"
                                                stroke="#ff8899" stroke-width="2" fill="none" opacity="0.4" stroke-linecap="round"/>

                                        <path d="M 300,34 C 285,24 268,14 252,14"
                                                stroke="#ffffff" stroke-width="0.6" fill="none" opacity="0.2"/>

                                        <path d="M 300,34
                                                C 300,34  338,6  360,14
                                                C 378,21  374,38  348,41
                                                C 328,44  305,36  300,34
                                                Z"
                                                fill="url(#bRG)"/>

                                        <path d="M 300,34 C 322,33 342,33 348,38"
                                                stroke="#5a0008" stroke-width="1.4" fill="none" opacity="0.55"/>

                                        <path d="M 352,12 C 362,20 362,32 352,37"
                                                stroke="#ff8899" stroke-width="2" fill="none" opacity="0.4" stroke-linecap="round"/>

                                        <path d="M 300,34 C 315,24 332,14 348,14"
                                                stroke="#ffffff" stroke-width="0.6" fill="none" opacity="0.2"/>

                                        <ellipse cx="300" cy="38" rx="19" ry="13" fill="#5a0008" opacity="0.5"/>

                                        <ellipse cx="300" cy="36" rx="18" ry="12" fill="url(#kG)"/>

                                        <path d="M 296,25 C 295,30 295,42 296,47" stroke="#7a000e" stroke-width="0.9" fill="none" opacity="0.55"/>
                                        <path d="M 300,24 C 299,30 299,42 300,48" stroke="#550008" stroke-width="1.1" fill="none" opacity="0.45"/>
                                        <path d="M 304,25 C 305,30 305,42 304,47" stroke="#7a000e" stroke-width="0.9" fill="none" opacity="0.55"/>

                                        <ellipse cx="298" cy="30" rx="8"  ry="4"  fill="#ff7788" opacity="0.4"/>

                                        <ellipse cx="302" cy="43" rx="6"  ry="3"  fill="#440006" opacity="0.5"/>

                                        </svg>
                                    </div> -->
                                    
                                    <div class="c4-content-inner">


                                        <h2 class="c4-title">CONGRATULATIONS</h2>

                                        <p class="c4-tagline">
                                            Your dedication and excellence shine brighter than gold.
                                            <span class="line2">We are proud of your remarkable achievement!</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- FOOTER -->
                                <div class="footer-branding">
                                    <div class="right-section">
                                        <div class="location-details">
                                            <span class="city" style="display:inline-flex;align-items:center;gap:3px;">
                                            <svg style="width:15px;height:15px;flex-shrink:0;opacity:0.9;" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                            </svg>{{ $company->city }}</span>
                                        </div>
                                        <a href="tel:8879941296" class="contact-phone">
                                            <svg viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M6.62 10.79a15.149 15.149 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                            </svg>
                                            {{ $company->mobileNo }}
                                        </a>
                                    </div>
                                    <div class="parallelogram shape white-content-polygon">
                                        <div class="unskew-content">
                                            <div class="dealer-info">
                                                <div class="dealer-name"><span class="red-text">{{ $company->companyName }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ✅ BUTTONS NICHE CARD KE BAHAR -->
                        <div style="display:flex; gap:10px; margin-top:14px; justify-content:center;">
                            <label for="c4PhotoInput" style="
                                display: inline-flex;
                                align-items: center;
                                gap: 8px;
                                background: #003399;
                                color: #fff;
                                border: none;
                                border-radius: 12px;
                                padding: 10px 20px;
                                font-size: 14px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: background 0.3s;
                            " onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#003399'">
                                <i class="fa-solid fa-camera"></i> Upload Photo
                            </label>

                            <button onclick="abmDownloadC4Card()" style="
                                display: inline-flex;
                                align-items: center;
                                gap: 8px;
                                background: #10b981;
                                color: #fff;
                                border: none;
                                border-radius: 12px;
                                padding: 10px 20px;
                                font-size: 14px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: background 0.3s;
                            " onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                                <i class="fa-solid fa-download"></i> Download PNG
                            </button>
                        </div>

                    </div>

                    @include('partials.congrats_c5')

					<!-- CONGRATS CARD 1 — Gold Luxury Dark -->
					<!-- <div class="col-card">
						<div class="congrats-card congrats-c1">
							<div class="congrats-bg-orbs"></div>
							<div class="c1-ring"
								style="position:absolute;width:320px;height:320px;border-radius:50%;border:1px solid rgba(212,175,55,0.1);top:50%;left:50%;transform:translate(-50%,-62%);z-index:1;pointer-events:none;">
							</div>
							<div class="c1-ring"
								style="position:absolute;width:220px;height:220px;border-radius:50%;border:1px solid rgba(212,175,55,0.08);top:50%;left:50%;transform:translate(-50%,-60%);z-index:1;pointer-events:none;">
							</div>
							<div class="card-body">
								<div class="top-header">
									<span class="date-badge">AWARD<sup>✦</sup></span>
									<img src="assets/img/logo-main.png" alt="Suzuki" class="brand-logo" />
								</div>
								<div class="main-content">
									<svg class="curve-text-svg" viewBox="0 0 300 80" xmlns="http://www.w3.org/2000/svg">
										<defs>
											<path id="c1-arc" d="M 10,65 Q 150,-10 290,65" />
										</defs>
										<text font-family="Cinzel, serif" font-size="19" font-weight="900"
											fill="url(#c1-goldGrad)" letter-spacing="1">
											<textPath href="#c1-arc">CONGRATULATIONS</textPath>
										</text>
										<defs>
											<linearGradient id="c1-goldGrad" x1="0%" y1="0%" x2="100%" y2="0%">
												<stop offset="0%" stop-color="#f5e642" />
												<stop offset="40%" stop-color="#d4af37" />
												<stop offset="60%" stop-color="#c8960c" />
												<stop offset="100%" stop-color="#f5e642" />
											</linearGradient>
										</defs>
									</svg>
									<div class="stars-row">
										<svg class="star-icon" viewBox="0 0 24 24" fill="currentColor">
											<path
												d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
										</svg>
										<svg class="star-icon" viewBox="0 0 24 24" fill="currentColor">
											<path
												d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
										</svg>
										<svg class="star-icon" viewBox="0 0 24 24" fill="currentColor">
											<path
												d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
										</svg>
									</div>
									<p class="achievement-title">EXCELLENCE AWARD</p>
									<div class="gold-divider"><span></span>
										<div class="diamond"></div><span></span>
									</div>
									<p class="achievement-name">Top Performer<br>of the Month</p>
									<div class="gold-divider" style="margin-top:8px;"><span></span>
										<div class="diamond"></div><span></span>
									</div>
									<p class="tagline-c1">Your dedication and excellence shine brighter than gold. We
										are proud of your remarkable achievement!</p>
								</div>
								<div class="footer-branding">
									<div class="right-section">
										<div class="location-details">
											<span class="city">MAPUSA</span>
											<span class="address">DULER, GOA</span>
										</div>
										<a href="tel:8879941296" class="contact-phone">
											<svg viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M6.62 10.79a15.149 15.149 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
											</svg>
											8879941296
										</a>
										<div class="premium-logo-wrapper">
											<img src="assets/img/logo-main.png" alt="Suzuki" />
											<span>SUZUKI PREMIUM</span>
										</div>
									</div>
									<div class="parallelogram shape white-content-polygon">
										<div class="unskew-content">
											<div class="dealer-info">
												<div class="dealer-name"><span class="red-text">BN THAKUR</span> <span
														class="blue-text">SUZUKI</span></div>
												<div class="web-link-wrapper">
													<svg class="globe-icon" viewBox="0 0 24 24" fill="currentColor">
														<path
															d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
													</svg>
													<a href="https://www.suzukimotorcycleduler.com"
														class="dealer-link">www.suzukimotorcycleduler.com</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> -->

					<!-- CONGRATS CARD 2 — Rose Gold Soft -->
					<!-- <div class="col-card">
						<div class="congrats-card congrats-c2">
							<div class="congrats-ribbons"></div>
							<div class="c2-floating-dots">
								<div class="c2-dot"></div>
								<div class="c2-dot"></div>
								<div class="c2-dot"></div>
								<div class="c2-dot"></div>
							</div>
							<div class="card-body">
								<div class="top-header">
									<span class="date-badge">MILESTONE<sup>★</sup></span>
									<img src="assets/img/logo-main.png" alt="Suzuki" class="brand-logo" />
								</div>
								<div class="main-content">
									<svg viewBox="0 0 300 70"
										style="width:90%;max-width:320px;height:auto;margin-bottom:8px;"
										xmlns="http://www.w3.org/2000/svg">
										<defs>
											<path id="c2-arc" d="M 20,55 Q 150,-5 280,55" />
											<linearGradient id="c2-roseGrad" x1="0%" y1="0%" x2="100%" y2="0%">
												<stop offset="0%" stop-color="#c0686e" />
												<stop offset="50%" stop-color="#b84a74" />
												<stop offset="100%" stop-color="#9d2558" />
											</linearGradient>
										</defs>
										<text font-family="Cinzel, serif" font-size="17" font-weight="900"
											fill="url(#c2-roseGrad)" letter-spacing="1.5">
											<textPath href="#c2-arc">★ CONGRATULATIONS ★</textPath>
										</text>
									</svg>
									<div class="c2-curve-badge"><span>Great Achievement!</span></div>
									<div class="c2-stars-arc">
										<span class="c2-star">🌸</span>
										<span class="c2-star">⭐</span>
										<span class="c2-star">🌸</span>
									</div>
									<p class="c2-main-title">You Did It!</p>
									<p class="c2-sub-title">Record Breaking Sales</p>
									<div class="c2-curve-divider"></div>
									<p class="c2-tagline">Your passion, persistence and performance have set a new
										benchmark. The entire Suzuki family celebrates your success!</p>
								</div>
								<div class="footer-branding">
									<div class="right-section">
										<div class="location-details">
											<span class="city">MAPUSA</span>
											<span class="address">DULER, GOA</span>
										</div>
										<a href="tel:8879941296" class="contact-phone">
											<svg viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M6.62 10.79a15.149 15.149 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
											</svg>
											8879941296
										</a>
										<div class="premium-logo-wrapper">
											<img src="assets/img/logo-main.png" alt="Suzuki" />
											<span>SUZUKI PREMIUM</span>
										</div>
									</div>
									<div class="parallelogram shape white-content-polygon">
										<div class="unskew-content">
											<div class="dealer-info">
												<div class="dealer-name"><span class="red-text">BN THAKUR</span> <span
														class="blue-text">SUZUKI</span></div>
												<div class="web-link-wrapper">
													<svg class="globe-icon" viewBox="0 0 24 24" fill="currentColor">
														<path
															d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
													</svg>
													<a href="https://www.suzukimotorcycleduler.com"
														class="dealer-link">www.suzukimotorcycleduler.com</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> -->

					<!-- CONGRATS CARD 3 — Teal Burst Confetti -->
					<!-- <div class="col-card">
						<div class="congrats-card congrats-c3">
							<div class="c3-teal-ring c3-ring1"></div>
							<div class="c3-teal-ring c3-ring2"></div>
							<div class="c3-burst">
								<svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
									<polygon points="100,10 110,40 140,40 116,58 126,88 100,70 74,88 84,58 60,40 90,40"
										fill="#00e5ff" />
									<polygon points="100,20 108,44 134,44 112,60 120,84 100,70 80,84 88,60 66,44 92,44"
										fill="#00e5ff" opacity="0.5" />
								</svg>
							</div>
							<div class="card-body">
								<div class="top-header">
									<span class="date-badge" style="background:#00e5ff;color:#002b36;">CHEERS! 🎉</span>
									<img src="assets/img/logo-main.png" alt="Suzuki" class="brand-logo" />
								</div>
								<div class="main-content">
									<div class="c3-arc-text">
										<svg viewBox="0 0 260 70" xmlns="http://www.w3.org/2000/svg"
											style="width:100%;height:100%;overflow:visible;">
											<defs>
												<path id="c3-arc" d="M 15,55 Q 130,-5 245,55" />
												<linearGradient id="c3-tealGrad" x1="0%" y1="0%" x2="100%" y2="0%">
													<stop offset="0%" stop-color="#00e5ff" />
													<stop offset="50%" stop-color="#80ffea" />
													<stop offset="100%" stop-color="#00e5ff" />
												</linearGradient>
											</defs>
											<text font-family="Bebas Neue, sans-serif" font-size="20" letter-spacing="3"
												fill="url(#c3-tealGrad)">
												<textPath href="#c3-arc">CONGRATULATIONS!</textPath>
											</text>
										</svg>
									</div>
									<div class="c3-confetti-row">
										<span class="c3-confetti-piece">🎊</span>
										<span class="c3-confetti-piece">🏅</span>
										<span class="c3-confetti-piece">🎉</span>
										<span class="c3-confetti-piece">🥇</span>
										<span class="c3-confetti-piece">🎊</span>
									</div>
									<h1 class="c3-headline">YOU'RE<br>A STAR!</h1>
									<p class="c3-sub">BEST TEAM OF THE YEAR</p>
									<p class="c3-tagline">Together you achieved what seemed impossible. Your teamwork,
										dedication and spirit made all the difference. Keep shining!</p>
								</div>
								<div class="footer-branding">
									<div class="right-section" style="background:#004d5a;">
										<div class="location-details">
											<span class="city">MAPUSA</span>
											<span class="address">DULER, GOA</span>
										</div>
										<a href="tel:8879941296" class="contact-phone">
											<svg viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M6.62 10.79a15.149 15.149 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
											</svg>
											8879941296
										</a>
										<div class="premium-logo-wrapper">
											<img src="assets/img/logo-main.png" alt="Suzuki" />
											<span>SUZUKI PREMIUM</span>
										</div>
									</div>
									<div class="parallelogram shape white-content-polygon">
										<div class="unskew-content">
											<div class="dealer-info">
												<div class="dealer-name"><span class="red-text">BN THAKUR</span> <span
														class="blue-text">SUZUKI</span></div>
												<div class="web-link-wrapper">
													<svg class="globe-icon" viewBox="0 0 24 24" fill="currentColor">
														<path
															d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
													</svg>
													<a href="https://www.suzukimotorcycleduler.com"
														class="dealer-link">www.suzukimotorcycleduler.com</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> -->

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
    abmInitC4PhotoUpload();
});

// ============================================================
// CONGRATS CARD 4 — PHOTO UPLOAD HANDLER
// ============================================================
function abmInitC4PhotoUpload() {
    var input = document.getElementById('c4PhotoInput');
    var zone  = document.getElementById('c4PhotoZone');
    var img   = document.getElementById('c4UploadedImg');

    if (!input || !zone || !img) return;

    input.addEventListener('change', function (e) {
        var file = e.target.files && e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            abmShowToast('Please select a valid image file.', 'error');
            return;
        }

        var reader = new FileReader();
        reader.onload = function (ev) {
            img.src = ev.target.result;
            zone.classList.add('has-photo');
        };
        reader.onerror = function () {
            abmShowToast('Could not read the selected image.', 'error');
        };
        reader.readAsDataURL(file);
    });
}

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

// ============================================================
// CONGRATS CARD 4 — DOWNLOAD AS PNG
// ============================================================
function abmDownloadC4Card() {
    var card = document.querySelector('.congrats-c4');
    if (!card) {
        abmShowToast('Card not found.', 'error');
        return;
    }

    abmShowToast('<i class="fa-solid fa-spinner fa-spin"></i> Generating PNG...', 'info');

    html2canvas(card, {
        scale: 3,
        useCORS: true,
        allowTaint: true,
        backgroundColor: null,
        logging: false
    }).then(function(canvas) {
        var link = document.createElement('a');
        link.download = 'congratulations_card.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        abmShowToast('<i class="fa-solid fa-image"></i> PNG Downloaded!', 'success');
    }).catch(function(err) {
        abmShowToast('Download failed: ' + err.message, 'error');
        console.error(err);
    });
}
</script>

@endsection