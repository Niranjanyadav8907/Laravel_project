@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>
/* ════ QUIZ-MODAL STYLE INPUT FIELDS ════ */
.qm-field {
    position: relative;
    margin-bottom: 18px;
}
/* ───────────────────────────────────────────────────────────
   FIX: scope the floating label ONLY to direct children of
   .qm-field — NOT to labels inside the quiz checklist / dropdown
   that live deeper in the DOM tree.
─────────────────────────────────────────────────────────── */
.qm-field > label {
    position: absolute;
    top: -9px;
    left: 12px;
    background: #fff;
    padding: 0 5px;
    font-size: 11px;
    font-weight: 700;
    color: #e91e8c;
    letter-spacing: .4px;
    text-transform: uppercase;
    z-index: 1;
    pointer-events: none;
}
.qm-field input:not(.eu-quiz-cb):not(#eu_select_all),
.qm-field select,
.qm-field textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid #e91e8c;
    border-radius: 6px;
    font-size: 13px;
    color: #2c3e50;
    outline: none;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
    appearance: none;
    -webkit-appearance: none;
}
.qm-field input:focus,
.qm-field select:focus,
.qm-field textarea:focus {
    border-color: #c4186f;
    box-shadow: 0 0 0 3px rgba(233,30,140,.12);
}
.qm-field input::placeholder,
.qm-field textarea::placeholder { color: #bbb; }
.qm-field .field-err { font-size: 11px; color: #dc3545; margin-top: 4px; display: block; }
.qm-field input:disabled,
.qm-field select:disabled {
    background: #fafafa;
    border-color: #ccc;
    color: #888;
}
.qm-field.disabled > label { color: #aaa; }
.qm-field select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23e91e8c' stroke-width='1.8' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 34px;
}
.qm-pw-wrap { position: relative; }
.qm-pw-wrap input { padding-right: 40px; }
.qm-pw-eye {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    cursor: pointer; color: #e91e8c; font-size: 14px;
}

/* ════ CUSTOM SEARCHABLE DROPDOWN ════ */
.qm-custom-select-wrap {
    position: relative;
}
.qm-custom-select-trigger {
    width: 100%;
    padding: 11px 34px 11px 14px;
    border: 1.5px solid #e91e8c;
    border-radius: 6px;
    font-size: 13px;
    color: #2c3e50;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23e91e8c' stroke-width='1.8' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 12px center;
    cursor: pointer;
    text-align: left;
    transition: border-color .2s, box-shadow .2s;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
    outline: none;
    appearance: none;
    -webkit-appearance: none;
}
.qm-custom-select-trigger:focus,
.qm-custom-select-trigger.open {
    border-color: #c4186f;
    box-shadow: 0 0 0 3px rgba(233,30,140,.12);
}
.qm-custom-select-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0; right: 0;
    background: #fff;
    border: 1.5px solid #e91e8c;
    border-radius: 8px;
    z-index: 9999;
    box-shadow: 0 8px 24px rgba(233,30,140,.15);
    overflow: hidden;
}
.qm-custom-select-dropdown.open { display: block; }
.qm-custom-select-search {
    width: 100%;
    padding: 9px 14px;
    border: none;
    border-bottom: 1px solid #f9d0ea;
    font-size: 13px;
    outline: none;
    background: #fff9fd;
    color: #2c3e50;
}
.qm-custom-select-search::placeholder { color: #ccc; }
.qm-custom-select-list {
    max-height: 200px;
    overflow-y: auto;
}
.qm-custom-select-list::-webkit-scrollbar { width: 4px; }
.qm-custom-select-list::-webkit-scrollbar-thumb { background: #e91e8c; border-radius: 10px; }
.qm-custom-select-option {
    padding: 10px 14px;
    font-size: 13px;
    color: #2c3e50;
    cursor: pointer;
    transition: background .12s;
    border-bottom: 1px solid #fdf0f8;
}
.qm-custom-select-option:last-child { border-bottom: none; }
.qm-custom-select-option:hover { background: #fff5fb; color: #e91e8c; }
.qm-custom-select-option.selected { background: #fff0f8; color: #e91e8c; font-weight: 700; }
.qm-custom-select-option.dimmed {
    color: #bbb;
    cursor: default;
    background: #fafafa;
}
.qm-custom-select-option.dimmed:hover { background: #fafafa; color: #bbb; }
.qm-custom-select-empty {
    padding: 18px 14px;
    text-align: center;
    color: #aaa;
    font-size: 12px;
}

/* ════ MODAL HEADERS ════ */
.qm-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px 16px;
    border-bottom: 1px solid #f0e0f8;
}
.qm-modal-title {
    font-size: 17px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}
.qm-user-meta { display: flex; align-items: center; gap: 12px; }
.qm-user-avatar {
    width: 40px; height: 40px;
    border-radius: 50%; object-fit: cover;
    border: 2px solid #f0c0dd;
    flex-shrink: 0;
}
.qm-user-initials {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.qm-user-name { font-size: 14px; font-weight: 700; color: #2c3e50; }
.qm-user-email { font-size: 11px; color: #999; }

/* ════ QUIZ CHECKLIST ════ */
.qm-section-title {
    font-size: 11px; font-weight: 700; color: #e91e8c;
    text-transform: uppercase; letter-spacing: .6px;
    margin: 6px 0 14px;
    display: flex; align-items: center; gap: 8px;
}
.qm-section-title::after { content:''; flex:1; height:1px; background:#f0c0dd; }

/* ════ HIDDEN REAL CHECKBOX + CUSTOM VISUAL BOX ════
   Real <input type="checkbox"> is hidden (display:none).
   A <span class="eu-chk-box"> acts as the visual checkbox.
   JS toggles .checked class on the span via the data-id.
   This completely avoids any CSS inheritance from .qm-field input.
════════════════════════════════════════════════════════ */

/* Hide the real checkbox entirely — JS reads its value on save */
.eu-quiz-cb {
    display: none !important;
}
#eu_select_all {
    display: none !important;
}

/* Visual checkbox box — used for both quiz items and select-all */
.eu-chk-box {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    min-width: 18px;
    border: 2px solid #ccc;
    border-radius: 4px;
    background: #fff;
    cursor: pointer;
    flex-shrink: 0;
    transition: border-color .15s, background .15s, box-shadow .15s;
    position: relative;
    box-sizing: border-box;
}
.eu-chk-box::after {
    content: '';
    display: none;
    width: 5px;
    height: 9px;
    border: 2.5px solid #fff;
    border-top: none;
    border-left: none;
    transform: rotate(45deg) translateY(-1px);
}
.eu-chk-box.checked {
    background: linear-gradient(135deg, #e91e8c, #c4186f);
    border-color: #e91e8c;
    box-shadow: 0 2px 8px rgba(233,30,140,.3);
}
.eu-chk-box.checked::after {
    display: block;
}
.eu-chk-box:not(.checked):hover {
    border-color: #e91e8c;
    box-shadow: 0 0 0 3px rgba(233,30,140,.1);
}

/* Select-all visual box — slightly smaller */
.eu-chk-box-sa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
    min-width: 16px;
    border: 2px solid #ccc;
    border-radius: 3px;
    background: #fff;
    cursor: pointer;
    flex-shrink: 0;
    transition: border-color .15s, background .15s, box-shadow .15s;
    position: relative;
    box-sizing: border-box;
}
.eu-chk-box-sa::after {
    content: '';
    display: none;
    width: 4px;
    height: 8px;
    border: 2px solid #fff;
    border-top: none;
    border-left: none;
    transform: rotate(45deg) translateY(-1px);
}
.eu-chk-box-sa.checked {
    background: linear-gradient(135deg, #e91e8c, #c4186f);
    border-color: #e91e8c;
    box-shadow: 0 2px 6px rgba(233,30,140,.3);
}
.eu-chk-box-sa.checked::after {
    display: block;
}
.eu-chk-box-sa:not(.checked):hover {
    border-color: #e91e8c;
    box-shadow: 0 0 0 3px rgba(233,30,140,.1);
}

/* ════ QUIZ ITEM ROWS ════ */
.eu-qitem {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 14px;
    cursor: pointer;
    border-bottom: 1px solid #fdf0f8;
    transition: background .12s;
    user-select: none;
    background: #fff;
}
.eu-qitem:last-child { border-bottom: none; }
.eu-qitem:hover { background: #fff5fb !important; }
.eu-qitem:hover .eu-qitem-label { color: #e91e8c; }
.eu-qitem.is-checked { background: #fff0f8 !important; }
.eu-qitem.is-checked .eu-qitem-label { color: #e91e8c; }

.eu-qitem-label {
    flex: 1;
    font-size: 13px;
    font-weight: 600;
    color: #2c3e50;
    cursor: pointer;
    margin: 0;
    position: static !important;
    top: auto !important;
    left: auto !important;
    background: transparent !important;
    padding: 0 !important;
    text-transform: none !important;
    letter-spacing: normal !important;
    pointer-events: auto !important;
    z-index: auto !important;
}

/* Select-all bar */
.eu-selectall-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 14px;
    background: #fff0f8;
    border-bottom: 1px solid #f9d0ea;
}
.eu-selectall-bar label {
    font-size: 11px;
    font-weight: 700;
    color: #e91e8c;
    cursor: pointer;
    margin: 0;
    position: static !important;
    top: auto !important;
    left: auto !important;
    background: transparent !important;
    padding: 0 !important;
    text-transform: none !important;
    pointer-events: auto !important;
    z-index: auto !important;
}

/* ════ MODAL FOOTER ════ */
.qm-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 24px;
    border-top: 1px solid #f0e0f8;
}
.btn-qm-close {
    background: #6c757d; color: #fff; border: none;
    padding: 10px 22px; border-radius: 6px;
    font-size: 13px; font-weight: 700;
    cursor: pointer; letter-spacing: .4px;
    text-transform: uppercase; transition: background .2s;
}
.btn-qm-close:hover { background: #5a6268; }
.btn-qm-save {
    background: linear-gradient(135deg,#e91e8c,#c4186f);
    color: #fff; border: none;
    padding: 10px 22px; border-radius: 6px;
    font-size: 13px; font-weight: 700;
    cursor: pointer; letter-spacing: .4px;
    text-transform: uppercase; transition: opacity .2s;
}
.btn-qm-save:hover { opacity: .88; }
.btn-qm-save:disabled { opacity: .55; cursor: not-allowed; }

/* ════ USER TABLE ════ */
.red-dot {
    display:inline-block; width:10px; height:10px;
    background:red; border-radius:50%;
    position:relative; top:-1px;
}
.user-avatar-circle {
    width:38px; height:38px; border-radius:50%;
    object-fit:cover; border:2px solid #e9ecef;
    flex-shrink:0; cursor:pointer;
}
.user-initials-circle {
    width:38px; height:38px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:700; color:#fff;
    flex-shrink:0; border:2px solid rgba(255,255,255,.3);
}
.author-clickable {
    cursor:pointer; transition:opacity .18s;
    border-radius:8px; padding:4px 6px;
}
.author-clickable:hover { background:#f8f0ff; }
.author-clickable:hover h6 { color:#e91e8c !important; }

/* ════ USER DETAIL MODAL ════ */
#userDetailModal .modal-dialog { max-width:820px; }
#userDetailModal .modal-content { border-radius:16px; overflow:hidden; border:none; box-shadow:0 20px 60px rgba(0,0,0,.2); }
#userDetailModal .modal-header { background:#fff; padding:16px 24px; border-bottom:1px solid #e9ecef; }
.ud-modal-user-info { display:flex; align-items:center; gap:14px; }
.ud-header-avatar { width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #e9ecef; flex-shrink:0; cursor:pointer; }
.ud-header-initials { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700; color:#fff; flex-shrink:0; border:2px solid #e9ecef; }
#userDetailTabs { background:#f8f9fa; border-radius:50px; padding:5px; display:inline-flex; gap:4px; }
#userDetailTabs .nav-link { color:#555; font-weight:600; font-size:12.5px; border-radius:50px; padding:8px 20px; letter-spacing:.3px; transition:all .2s; white-space:nowrap; border:none; }
#userDetailTabs .nav-link.active { background:#e91e8c; color:#fff; box-shadow:0 4px 12px rgba(233,30,140,.3); }
#userDetailTabs .nav-link:hover:not(.active) { background:#f0e0f5; color:#e91e8c; }
.ud-info-box { background:#f8f9fa; border:1px solid #e9ecef; border-radius:10px; padding:14px 16px; height:100%; transition:box-shadow .18s,border-color .18s; }
.ud-info-box:hover { box-shadow:0 2px 10px rgba(233,30,140,.1); border-color:#f5c0dd; }
.ud-info-box h6 { font-size:10px; font-weight:700; color:#e91e8c; text-transform:uppercase; letter-spacing:.6px; margin-bottom:5px; }
.ud-info-box p { font-size:13px; font-weight:600; color:#2c3e50; margin:0; }
.badge-active-ud { background:linear-gradient(135deg,#28a745,#20c997); color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-inactive-ud { background:linear-gradient(135deg,#dc3545,#e74c3c); color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600; }
.ud-doc-card { border:1.5px solid #e0e0e0; border-radius:10px; padding:14px; text-align:center; background:#fff; transition:border-color .18s,box-shadow .18s; }
.ud-doc-card:hover { border-color:#e91e8c; box-shadow:0 2px 10px rgba(233,30,140,.1); }
.ud-doc-img-preview { width:100%; height:120px; object-fit:cover; border-radius:6px; cursor:pointer; border:1px solid #e0e0e0; margin-bottom:8px; transition:opacity .18s; }
.ud-doc-img-preview:hover { opacity:.85; }
.ud-doc-card .btn-view-doc { background:#e91e8c; color:#fff; border:none; border-radius:6px; padding:5px 14px; font-size:11px; font-weight:600; cursor:pointer; text-decoration:none; display:inline-block; }
.ud-doc-card .btn-view-doc:hover { background:#c4186f; color:#fff; }
.ud-doc-empty { border:1.5px dashed #ccc; border-radius:10px; padding:14px; text-align:center; background:#fafafa; }
.ud-doc-empty p { font-size:11px; color:#aaa; margin:0; }
.ud-section-label { font-size:11px; font-weight:700; color:#e91e8c; text-transform:uppercase; letter-spacing:.6px; margin:18px 0 10px; display:flex; align-items:center; gap:8px; }
.ud-section-label::after { content:''; flex:1; height:1px; background:#f0c0dd; }
.ud-tab-loader { text-align:center; padding:50px 0; }
.slip-wrap { font-family:Arial,sans-serif; }
.slip-header { display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:2px solid #2c3e50; margin-bottom:14px; }
.slip-logo { font-size:17px; font-weight:bold; color:#2c3e50; }
.slip-date { font-size:12px; color:#666; }
.slip-title { text-align:center; font-size:20px; font-weight:bold; color:#2c3e50; margin-bottom:16px; }
.slip-top { display:flex; justify-content:space-between; gap:16px; margin-bottom:14px; }
.slip-info { flex:1; }
.slip-row { display:flex; margin:6px 0; font-size:13px; }
.slip-label { width:100px; font-weight:bold; color:#444; flex-shrink:0; }
.slip-value { flex:1; }
.slip-photo-box { width:90px; height:110px; border:1px solid #000; border-radius:4px; overflow:hidden; background:#eee; display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:700; color:#555; flex-shrink:0; cursor:pointer; }
.slip-photo-box img { width:100%; height:100%; object-fit:cover; }
.slip-section { font-weight:bold; border-bottom:2px solid #2c3e50; padding-bottom:4px; margin:14px 0 8px; font-size:12px; color:#2c3e50; text-transform:uppercase; }
.slip-table { width:100%; border-collapse:collapse; font-size:12px; }
.slip-table th { background:#2c3e50; color:#fff; border:1px solid #aaa; padding:6px 8px; text-align:left; font-size:11px; text-transform:uppercase; }
.slip-table td { border:1px solid #ccc; padding:6px 8px; vertical-align:middle; }
.slip-badge { background:#28a745; color:#fff; padding:2px 9px; border-radius:12px; font-size:11px; font-weight:bold; display:inline-block; }
.slip-badge.danger { background:#dc3545; } .slip-badge.warning { background:#fd7e14; }
.dt-started { color:green; font-size:11px; display:block; } .dt-finished { color:crimson; font-size:11px; display:block; }
.slip-note { margin-top:14px; font-size:12px; color:#666; border-top:1px dashed #ccc; padding-top:10px; }
.slip-note ul { padding-left:16px; margin-top:4px; }
.slip-print-btn { background:linear-gradient(135deg,#e91e8c,#c4186f); color:#fff; border:none; padding:10px; border-radius:8px; width:100%; font-weight:600; font-size:13px; cursor:pointer; margin-top:14px; }
.result-pass { color:#28a745; font-weight:bold; font-size:15px; }
.result-fail { color:#dc3545; font-weight:bold; font-size:15px; }

/* ═══════════════════════════════════════════════════════════
   PROFESSIONAL USER TABLE — full redesign
═══════════════════════════════════════════════════════════ */

/* ── Card shell ── */
.ut-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,.07);
    overflow: hidden;
    margin: 8px 0 24px;
}

/* ── Card header ── */
.ut-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px 20px;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
    flex-wrap: wrap;
    gap: 12px;
}
.ut-header-left { display:flex; align-items:center; gap:14px; }
.ut-header-icon {
    width: 46px; height: 46px;
    background: rgba(233,30,140,.2);
    border: 1.5px solid rgba(233,30,140,.4);
    border-radius: 12px;
    display: flex; align-items:center; justify-content:center;
    font-size: 18px; color: #e91e8c;
    flex-shrink: 0;
}
.ut-header-title { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
.ut-header-sub   { font-size:11px; color:rgba(255,255,255,.5); margin:0; }

.ut-header-actions { display:flex; gap:10px; flex-wrap:wrap; }
.ut-btn-refresh, .ut-btn-add {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 18px;
    border: none; border-radius: 8px;
    font-size: 12px; font-weight: 700;
    cursor: pointer; letter-spacing: .3px;
    transition: all .2s;
}
.ut-btn-refresh {
    background: rgba(255,255,255,.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,.2);
}
.ut-btn-refresh:hover { background: rgba(255,255,255,.2); }
.ut-btn-add {
    background: linear-gradient(135deg,#e91e8c,#c4186f);
    color: #fff;
    box-shadow: 0 4px 14px rgba(233,30,140,.4);
}
.ut-btn-add:hover { opacity:.9; box-shadow:0 6px 18px rgba(233,30,140,.5); }

/* ── Card body ── */
.ut-card-body { padding: 0; }

/* ── Table base ── */
.ut-table { width:100%; border-collapse:collapse; }
.ut-table thead tr {
    background: #f8f9fc;
    border-bottom: 2px solid #eef0f6;
}
.ut-table thead th {
    padding: 14px 20px;
    font-size: 11px;
    font-weight: 800;
    color: #8892a4;
    text-transform: uppercase;
    letter-spacing: .7px;
    white-space: nowrap;
}
.ut-table tbody tr {
    border-bottom: 1px solid #f2f4f8;
    transition: background .15s, transform .15s;
}
.ut-table tbody tr:hover {
    background: #fdf5fb;
}
.ut-table tbody tr:last-child { border-bottom: none; }
.ut-table td { padding: 14px 20px; vertical-align: middle; }

/* ── User cell ── */
.ut-user-cell {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 220px;
}

/* ── Avatar ── */
.ut-avatar-img {
    width: 46px; height: 46px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid #f0e0f5;
    flex-shrink: 0;
    cursor: pointer;
    transition: transform .18s, box-shadow .18s;
}
.ut-avatar-img:hover {
    transform: scale(1.08);
    box-shadow: 0 4px 14px rgba(233,30,140,.25);
}
.ut-avatar-init {
    width: 46px; height: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; font-weight: 800; color: #fff;
    flex-shrink: 0;
    cursor: pointer;
    transition: transform .18s, box-shadow .18s;
}
.ut-avatar-init:hover {
    transform: scale(1.08);
    box-shadow: 0 4px 14px rgba(0,0,0,.15);
}

/* ── User info text ── */
.ut-user-info {
    display: flex; flex-direction: column; gap: 2px;
    cursor: pointer;
}
.ut-user-info:hover .ut-user-name { color: #e91e8c; }
.ut-user-name {
    font-size: 14px; font-weight: 700;
    color: #1a1a2e;
    transition: color .15s;
    line-height: 1.3;
}
.ut-user-email {
    font-size: 12px; color: #9aa0b4;
    font-weight: 400;
}

/* ── Role badge ── */
.ut-role-badge {
    display: inline-block;
    padding: 5px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .4px;
    text-transform: uppercase;
}
.ut-role-admin  { background:#1a1a2e; color:#fff; }
.ut-role-user   { background:linear-gradient(135deg,#f39c12,#e67e22); color:#fff; }
.ut-role-moderator { background:linear-gradient(135deg,#27ae60,#2ecc71); color:#fff; }
/* fallback for any other role */
.ut-role-badge:not(.ut-role-admin):not(.ut-role-user):not(.ut-role-moderator) {
    background: linear-gradient(135deg,#8e44ad,#9b59b6); color:#fff;
}

/* ── Status badge ── */
.ut-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .3px;
}
.ut-status-active   { background:#e8f8f0; color:#1a8a4a; }
.ut-status-inactive { background:#fdecea; color:#c0392b; }
.ut-status-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}
.ut-status-active   .ut-status-dot { background:#27ae60; box-shadow:0 0 0 2px rgba(39,174,96,.25); }
.ut-status-inactive .ut-status-dot { background:#e74c3c; }

/* ── Date ── */
.ut-date { font-size: 12px; color: #8892a4; font-weight: 500; white-space:nowrap; }

/* ── Action buttons ── */
.ut-actions { display:flex; align-items:center; gap:6px; }
.ut-action-btn {
    width: 34px; height: 34px;
    border: none; border-radius: 8px;
    display: inline-flex; align-items:center; justify-content:center;
    font-size: 13px;
    cursor: pointer;
    transition: all .18s;
    flex-shrink: 0;
}
.ut-btn-view  { background:#eef4ff; color:#3b82f6; }
.ut-btn-view:hover  { background:#3b82f6; color:#fff; transform:translateY(-2px); box-shadow:0 4px 12px rgba(59,130,246,.3); }
.ut-btn-edit  { background:#fff0fb; color:#e91e8c; }
.ut-btn-edit:hover  { background:#e91e8c; color:#fff; transform:translateY(-2px); box-shadow:0 4px 12px rgba(233,30,140,.3); }
.ut-btn-del   { background:#fef2f2; color:#ef4444; }
.ut-btn-del:hover   { background:#ef4444; color:#fff; transform:translateY(-2px); box-shadow:0 4px 12px rgba(239,68,68,.3); }

/* ── DataTables override ── */
div.dataTables_wrapper div.dataTables_length,
div.dataTables_wrapper div.dataTables_filter,
div.dataTables_wrapper div.dataTables_info,
div.dataTables_wrapper div.dataTables_paginate {
    padding: 14px 20px;
    font-size: 12px;
    color: #8892a4;
}
div.dataTables_wrapper div.dataTables_filter input {
    border: 1.5px solid #e0e0e8;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
div.dataTables_wrapper div.dataTables_filter input:focus {
    border-color: #e91e8c;
    box-shadow: 0 0 0 3px rgba(233,30,140,.1);
}
div.dataTables_wrapper div.dataTables_paginate .paginate_button.current,
div.dataTables_wrapper div.dataTables_paginate .paginate_button.current:hover {
    background: linear-gradient(135deg,#e91e8c,#c4186f) !important;
    border-color: transparent !important;
    color: #fff !important;
    border-radius: 6px;
}
div.dataTables_wrapper div.dataTables_paginate .paginate_button:hover {
    background: #f8f0ff !important;
    border-color: transparent !important;
    color: #e91e8c !important;
    border-radius: 6px;
}
div.dataTables_wrapper div.dataTables_length select {
    border: 1.5px solid #e0e0e8;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 12px;
    outline: none;
}
.ut-table.dataTable thead .sorting:after,
.ut-table.dataTable thead .sorting_asc:after,
.ut-table.dataTable thead .sorting_desc:after { opacity:.5; }

/* ── Red dot for inactive users ── */
.red-dot {
    display:inline-block; width:8px; height:8px;
    background:#e74c3c; border-radius:50%;
    margin-left:5px; position:relative; top:-2px;
}
</style>

{{-- ════ PAGE ════ --}}
<div class="m-1 py-4">
    <div class="row">
        <div class="col-12">
            <div class="ut-card">
                {{-- Header --}}
                <div class="ut-card-header">
                    <div class="ut-header-left">
                        <div class="ut-header-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <h5 class="ut-header-title">User Management</h5>
                            <p class="ut-header-sub">Manage all registered users, roles and quiz assignments</p>
                        </div>
                    </div>
                    <div class="ut-header-actions">
                        <button class="ut-btn-refresh refresh_user" title="Refresh"><i class="fas fa-sync-alt"></i> Refresh</button>
                        <button class="ut-btn-add add_user_icon" title="Add User"><i class="fas fa-user-plus"></i> Add User</button>
                    </div>
                </div>
                {{-- Table --}}
                <div class="ut-card-body">
                    <div class="table-responsive">
                        <table id="usersTable" class="table ut-table mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ════ EDIT USER MODAL ════ --}}
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px; overflow:hidden; border:none; box-shadow:0 20px 60px rgba(0,0,0,.18);">

            <div class="qm-modal-header">
                <div class="qm-user-meta">
                    <div id="eu_avatar"></div>
                    <div>
                        <div class="qm-user-name" id="eu_modal_name">Edit User</div>
                        <div class="qm-user-email" id="eu_modal_email"></div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <input type="hidden" id="eu_user_id">
                <input type="hidden" id="eu_role_val">

                <div class="row">
                    <div class="col-12">
                        {{-- Custom searchable role dropdown --}}
                        <div class="qm-field" style="position:relative;">
                            <label>Role</label>
                            <div class="qm-custom-select-wrap">
                                <button type="button" class="qm-custom-select-trigger" id="eu_role_trigger">
                                    Loading roles...
                                </button>
                                <div class="qm-custom-select-dropdown" id="eu_role_dropdown">
                                    <input type="text" class="qm-custom-select-search" id="eu_role_search" placeholder="&#128269;  Search role...">
                                    <div class="qm-custom-select-list" id="eu_role_list"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quiz dropdown --}}
                <div class="qm-field" style="position:relative; margin-top:4px;">
                    <label>Assign Quizzes</label>
                    <button type="button" class="qm-custom-select-trigger" id="eu_quiz_trigger" style="width:100%;">
                        <span id="eu_quiz_trigger_label">Loading quizzes...</span>
                    </button>
                    <div class="qm-custom-select-dropdown" id="eu_quiz_dropdown" style="padding:0;">
                        {{-- Loading state --}}
                        <div id="eu_quiz_loader_inline" class="text-center py-3">
                            <div class="spinner-border spinner-border-sm" style="color:#e91e8c;"></div>
                            <span class="text-muted ms-2" style="font-size:12px;">Loading...</span>
                        </div>
                        {{-- Loaded state --}}
                        <div id="eu_quiz_wrap_inner" style="display:none;">
                            <input type="text" class="qm-custom-select-search" id="eu_quiz_search" placeholder="&#128269;  Search quiz...">
                            <div class="eu-selectall-bar">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" id="eu_select_all">
                                    <span class="eu-chk-box-sa" id="eu_select_all_box"></span>
                                    <label for="eu_select_all" style="font-size:11px;font-weight:700;color:#e91e8c;cursor:pointer;margin:0;">Select All</label>
                                </div>
                                <span style="font-size:11px;color:#aaa;" id="eu_total_count"></span>
                            </div>
                            <div id="eu_quiz_items" style="max-height:220px;overflow-y:auto;"></div>
                        </div>
                        {{-- Empty state --}}
                        <div id="eu_quiz_empty_inline" class="qm-custom-select-empty" style="display:none;">
                            <i class="fas fa-inbox me-1"></i> No quizzes available.
                        </div>
                    </div>
                </div>
            </div>

            <div class="qm-footer">
                <button type="button" class="btn-qm-close" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-qm-save" id="eu_save_btn">
                    <i class="fas fa-save me-1"></i> Update User
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ════ ADD USER MODAL ════ --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:10px; overflow:hidden; border:none; box-shadow:0 20px 60px rgba(0,0,0,.18);">
            <div class="qm-modal-header">
                <h5 class="qm-modal-title"><i class="fas fa-user-plus me-2" style="color:#e91e8c;"></i>Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Full Name</label>
                            <input type="text" id="au_name" placeholder="Enter full name">
                            <span class="field-err" id="au_name_error"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Email Address</label>
                            <input type="email" id="au_email" placeholder="Enter email">
                            <span class="field-err" id="au_email_error"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Role</label>
                            <select id="au_role">
                                <option value="">Loading roles...</option>
                            </select>
                            <span class="field-err" id="au_role_error"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Category</label>
                            <select id="au_category">
                                <option value="">Select Category (Optional)</option>
                            </select>
                            <span class="field-err" id="au_category_error"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Password</label>
                            <div class="qm-pw-wrap">
                                <input type="password" id="au_password" placeholder="Min 6 characters">
                                <i class="fas fa-eye qm-pw-eye" id="au_pw_eye"></i>
                            </div>
                            <span class="field-err" id="au_password_error"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="qm-field">
                            <label>Status</label>
                            <select id="au_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="qm-footer">
                <button type="button" class="btn-qm-close" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-qm-save" id="au_save_btn">
                    <i class="fas fa-user-plus me-1"></i> Save User
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ════ USER DETAIL MODAL ════ --}}
<div class="modal fade" id="userDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <div class="ud-modal-user-info">
                    <div id="ud_header_avatar_wrap"></div>
                    <div>
                        <h6 class="mb-0 fw-bold" id="ud_modal_name" style="font-size:15px; color:#2c3e50;">Loading...</h6>
                        <p class="mb-0 text-muted" id="ud_modal_email" style="font-size:12px;"></p>
                    </div>
                </div>
                <button type="button" class="btn-close bg-dark ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-center mb-4">
                    <ul class="nav" id="userDetailTabs">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#ud_profile"><i class="fas fa-id-card me-1"></i> Profile</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ud_result"><i class="fas fa-poll me-1"></i> Result</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ud_history"><i class="fas fa-history me-1"></i> Quiz History</button></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="ud_profile"><div id="ud_profile_content"><div class="ud-tab-loader"><div class="spinner-border" style="color:#e91e8c;"></div></div></div></div>
                    <div class="tab-pane fade" id="ud_result"><div id="ud_result_content"><div class="ud-tab-loader"><div class="spinner-border" style="color:#e91e8c;"></div></div></div></div>
                    <div class="tab-pane fade" id="ud_history"><div id="ud_history_content"><div class="ud-tab-loader"><div class="spinner-border" style="color:#e91e8c;"></div></div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Media viewer --}}
<div class="modal fade" id="userMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title mb-0" id="userMediaModalLabel">Preview</h5>
                <button type="button" class="btn-close bg-dark ms-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="text-center m-1" id="userMediaModalBody"></div>
        </div>
    </div>
</div>


<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
(function($){
$(document).ready(function(){

    $('.content_header').hide();

    var editUserModal  = new bootstrap.Modal(document.getElementById('editUserModal'));
    var addUserModal   = new bootstrap.Modal(document.getElementById('addUserModal'));
    var detailModal    = new bootstrap.Modal(document.getElementById('userDetailModal'));
    var mediaModal     = new bootstrap.Modal(document.getElementById('userMediaModal'));

    var usersTable = buildTable();
    function buildTable(){
        return $('#usersTable').DataTable({
            responsive:true,
            columns:[
                {orderable:true},
                {orderable:true},
                {orderable:true},
                {orderable:true},
                {orderable:false, searchable:false}
            ],
            pageLength:10, order:[[4,'desc']]
        });
    }

    /* ── Media modal ── */
    function openMedia(title, url, type){
        $('#userMediaModalLabel').text(title);
        $('#userMediaModalBody').html(type==='image'
            ? '<img src="'+url+'" class="img-fluid rounded" style="width:100%;height:400px;object-fit:contain;">'
            : '<iframe src="'+url+'" style="width:100%;height:500px;border:none;" allowfullscreen></iframe>'
        );
        mediaModal.show();
    }

    /* ════════════════════════════════════════════════════
       CACHED DATA
    ════════════════════════════════════════════════════ */
    var cachedRoles      = [];
    var cachedCategories = [];

    function loadRoles(callback){
        if(cachedRoles.length){ callback(cachedRoles); return; }
        $.get("{{ route('users.roles') }}", function(res){
            cachedRoles = res;
            callback(cachedRoles);
        }).fail(function(){
            cachedRoles = [{id:'admin',name:'admin'},{id:'user',name:'user'},{id:'moderator',name:'moderator'}];
            callback(cachedRoles);
        });
    }

    function loadCategories(callback){
        if(cachedCategories.length){ callback(cachedCategories); return; }
        $.get("{{ route('users.categories') }}", function(res){
            cachedCategories = res;
            callback(cachedCategories);
        }).fail(function(){
            cachedCategories = [];
            callback([]);
        });
    }

    /* ════════════════════════════════════════════════════
       USERS TABLE DATA
    ════════════════════════════════════════════════════ */
    $(document).on('click','.refresh_user', usersData);

    loadRoles(function(){ usersData(); });

    function usersData(){
        showLoader();
        $.get("{{ route('users.data') }}", function(response){
            hideLoader();
            var rows = '';
            var me = "{{ Auth::id() }}";
            $.each(response, function(k, user){
                var dt = new Date(user.created_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit',hour12:true});
                var dot = user.status=='inactive' ? '<span class="red-dot ms-1"></span>' : '';

                var rawRole  = user.role_name || user.role || '';
                var roleName = rawRole;
                if(/^\d+$/.test(String(rawRole)) && cachedRoles.length){
                    var found = cachedRoles.find(function(r){ return String(r.id) === String(rawRole); });
                    roleName  = found ? found.name : rawRole;
                }
                if(!roleName) roleName = '—';

                var roleNameLower = roleName.toLowerCase();
                var rb = roleNameLower === 'admin'
                    ? 'badge badge-sm bg-gradient-dark'
                    : (roleNameLower === 'user'
                        ? 'badge badge-sm bg-gradient-warning'
                        : 'badge badge-sm bg-gradient-success');

                var delBtn = (roleNameLower !== 'admin' && user.id != me && user.id != 1)
                    ? '<button class="ut-action-btn ut-btn-del delete_user" data-id="'+user.id+'" title="Delete User"><i class="fas fa-trash-alt"></i></button>' : '';
                var editBtn = '<button class="ut-action-btn ut-btn-edit open_edit_modal" data-id="'+user.id+'" data-name="'+escAttr(user.name)+'" data-email="'+escAttr(user.email)+'" data-img="'+(user.image||'')+'" title="Edit User"><i class="fas fa-pen"></i></button>';
                var viewBtn = '<button class="ut-action-btn ut-btn-view author-clickable" data-uid="'+user.id+'" data-uname="'+escAttr(user.name)+'" data-uemail="'+escAttr(user.email)+'" data-uimg="'+(user.image||'')+'" title="View Profile"><i class="fas fa-eye"></i></button>';
                var av  = avatarHtml(user, 'ut-avatar-img open-user-img','ut-avatar-init');
                var stBadge = user.status==='active'
                    ? '<span class="ut-status-badge ut-status-active"><span class="ut-status-dot"></span>Active</span>'
                    : '<span class="ut-status-badge ut-status-inactive"><span class="ut-status-dot"></span>Inactive</span>';

                rows += '<tr>'
                    +'<td>'
                    +'<div class="ut-user-cell">'
                    +av
                    +'<div class="ut-user-info author-clickable" data-uid="'+user.id+'" data-uname="'+escAttr(user.name)+'" data-uemail="'+escAttr(user.email)+'" data-uimg="'+(user.image||'')+'">'
                    +'<span class="ut-user-name">'+escHtml(user.name)+dot+'</span>'
                    +'<span class="ut-user-email">'+escHtml(user.email)+'</span>'
                    +'</div>'
                    +'</div>'
                    +'</td>'
                    +'<td><span class="ut-role-badge ut-role-'+roleNameLower+'">'+escHtml(roleName)+'</span></td>'
                    +'<td>'+stBadge+'</td>'
                    +'<td><span class="ut-date">'+dt+'</span></td>'
                    +'<td><div class="ut-actions">'+viewBtn+editBtn+delBtn+'</div></td>'
                    +'</tr>';
            });
            usersTable.destroy();
            $('#usersTable tbody').html(rows);
            usersTable = buildTable();
        }).fail(function(xhr){ hideLoader(); console.error(xhr.responseText); });
    }

    /* ════════════════════════════════════════════════════
       CUSTOM SEARCHABLE ROLE DROPDOWN (Edit Modal)
    ════════════════════════════════════════════════════ */
    var euRoles = [];
    var euCurrentRoleId = null;

    $(document).on('click','#eu_role_trigger', function(e){
        e.stopPropagation();
        $('#eu_role_dropdown').toggleClass('open');
        $('#eu_role_trigger').toggleClass('open');
        if($('#eu_role_dropdown').hasClass('open')){
            $('#eu_role_search').val('').trigger('input').focus();
        }
    });

    $(document).on('click', function(e){
        if(!$(e.target).closest('.qm-custom-select-wrap').length){
            $('#eu_role_dropdown').removeClass('open');
            $('#eu_role_trigger').removeClass('open');
        }
        if(!$(e.target).closest('#eu_quiz_trigger, #eu_quiz_dropdown').length){
            $('#eu_quiz_dropdown').removeClass('open');
            $('#eu_quiz_trigger').removeClass('open');
        }
    });

    $(document).on('input','#eu_role_search', function(){
        var kw = $(this).val().toLowerCase();
        $('#eu_role_list .qm-custom-select-option').each(function(){
            $(this).toggle($(this).text().toLowerCase().includes(kw));
        });
        var visible = $('#eu_role_list .qm-custom-select-option:visible').length;
        $('#eu_role_list .qm-custom-select-empty').toggle(visible === 0);
    });

    $(document).on('click','#eu_role_list .qm-custom-select-option', function(){
        var id   = $(this).data('id');
        var name = $(this).data('name');
        $('#eu_role_val').val(id);
        $('#eu_role_trigger').text(name);
        $('#eu_role_list .qm-custom-select-option').removeClass('selected');
        $(this).addClass('selected');
        $('#eu_role_dropdown').removeClass('open');
        $('#eu_role_trigger').removeClass('open');
    });

    function buildRoleDropdown(roles, currentRoleId){
        euRoles = roles;
        euCurrentRoleId = currentRoleId;
        var html = '';
        roles.forEach(function(r){
            var isSelected = (String(r.id) === String(currentRoleId));
            var cls = 'qm-custom-select-option' + (isSelected ? ' selected' : '');
            html += '<div class="'+cls+'" data-id="'+r.id+'" data-name="'+escAttr(r.name)+'">'+escHtml(r.name)+'</div>';
        });
        html += '<div class="qm-custom-select-empty" style="display:none;">No roles found</div>';
        $('#eu_role_list').html(html);

        var cur = roles.find(function(r){ return String(r.id) === String(currentRoleId); });
        $('#eu_role_trigger').text(cur ? cur.name : 'Select role...');
        $('#eu_role_val').val(currentRoleId);
    }

    /* ════════════════════════════════════════════════════
       OPEN EDIT USER MODAL
    ════════════════════════════════════════════════════ */
    var allQuizzes = [], assignedIds = [];

    $(document).on('click','.open_edit_modal', function(){
        var uid = $(this).data('id');
        $('#eu_user_id').val(uid);
        $('#eu_modal_name').text($(this).data('name'));
        $('#eu_modal_email').text($(this).data('email'));
        $('#eu_avatar').html(buildAvatarHtml($(this).data('name'), $(this).data('img'), 'qm-user-avatar', '', 48));

        $('#eu_role_trigger').text('Loading roles...');
        $('#eu_role_val').val('');

        /* Reset quiz dropdown */
        $('#eu_quiz_dropdown').removeClass('open');
        $('#eu_quiz_trigger').removeClass('open');
        $('#eu_quiz_trigger_label').text('Loading quizzes...');
        $('#eu_quiz_loader_inline').show();
        $('#eu_quiz_wrap_inner').hide();
        $('#eu_quiz_empty_inline').hide();
        $('#eu_quiz_items').html('');

        /* Close role dropdown */
        $('#eu_role_dropdown').removeClass('open');
        $('#eu_role_trigger').removeClass('open');

        editUserModal.show();

        $.get("{{ url('user/ajax/detail') }}/"+uid, function(res){
            if(!res.status) return;

            buildRoleDropdown(res.roles, res.user.role);

            allQuizzes  = res.quizzes || [];
            assignedIds = Array.isArray(res.assigned_quiz_ids)
                ? res.assigned_quiz_ids.map(Number)
                : [];
            renderQuizList(allQuizzes, assignedIds);
        }).fail(function(){
            $('#eu_quiz_loader_inline').hide();
            $('#eu_quiz_empty_inline').show();
            $('#eu_quiz_trigger_label').text('Failed to load quizzes');
        });
    });

    /* ── Quiz dropdown toggle ── */
    $(document).on('click','#eu_quiz_trigger', function(e){
        e.stopPropagation();
        $('#eu_role_dropdown').removeClass('open');
        $('#eu_role_trigger').removeClass('open');

        $('#eu_quiz_dropdown').toggleClass('open');
        $('#eu_quiz_trigger').toggleClass('open');
        if($('#eu_quiz_dropdown').hasClass('open')){
            $('#eu_quiz_search').focus();
        }
    });

   
    function renderQuizList(quizzes, selected){
        $('#eu_quiz_loader_inline').hide();

        if(!quizzes || !quizzes.length){
            $('#eu_quiz_empty_inline').show();
            $('#eu_quiz_trigger_label').text('No quizzes available');
            return;
        }

        var html = '';
        quizzes.forEach(function(q){
            var title   = q.quiz_title || q.title || q.name || 'Untitled Quiz';
            var qid     = q.id;
            var checked = selected.indexOf(Number(qid)) !== -1;
            var bg      = checked ? '#fff0f8' : '#fff';

            html += '<div class="eu-qitem'+(checked?' is-checked':'')+'" data-id="'+qid+'" style="background:'+bg+';">'
                  + '<input type="checkbox" class="eu-quiz-cb" value="'+qid+'" id="qcb_'+qid+'" '+(checked?'checked':'')+' >'
                  + '<span class="eu-chk-box'+(checked?' checked':'')+'"></span>'
                  + '<span class="eu-qitem-label">'+escHtml(title)+'</span>'
                  + '</div>';
        });

        $('#eu_quiz_items').html(html);
        $('#eu_total_count').text(quizzes.length + ' quiz' + (quizzes.length > 1 ? 'zes' : ''));
        $('#eu_quiz_wrap_inner').show();
        updateQuizTriggerLabel();
        syncSelectAll();
    }

    /* Quiz search */
    $(document).on('input','#eu_quiz_search', function(){
        var kw = $(this).val().toLowerCase();
        $('#eu_quiz_items .eu-qitem').each(function(){
            $(this).toggle($(this).find('.eu-qitem-label').text().toLowerCase().includes(kw));
        });
        syncSelectAll();
    });

    /* ── Visual checkbox helpers ── */
    function setItemChecked($item, checked){
        var $cb  = $item.find('.eu-quiz-cb');
        var $box = $item.find('.eu-chk-box');
        $cb.prop('checked', checked);
        $box.toggleClass('checked', checked);
        $item.toggleClass('is-checked', checked);
        $item.css('background', checked ? '#fff0f8' : '#fff');
    }
    function setSAChecked(checked){
        $('#eu_select_all').prop('checked', checked);
        $('#eu_select_all_box').toggleClass('checked', checked);
    }

    /* Click on visual box or label or anywhere on row */
    $(document).on('click','.eu-qitem', function(e){
        var $cb = $(this).find('.eu-quiz-cb');
        setItemChecked($(this), !$cb.prop('checked'));
        updateQuizTriggerLabel();
        syncSelectAll();
    });

    /* Select all — click on visual span or label */
    $(document).on('click','#eu_select_all_box, .eu-selectall-bar label', function(){
        var newVal = !$('#eu_select_all').prop('checked');
        setSAChecked(newVal);
        $('#eu_quiz_items .eu-qitem:visible').each(function(){
            setItemChecked($(this), newVal);
        });
        updateQuizTriggerLabel();
    });

    function updateQuizTriggerLabel(){
        var n = $('.eu-quiz-cb:checked').length;
        $('#eu_quiz_trigger_label').text(n > 0 ? n + ' quiz' + (n > 1 ? 'zes' : '') + ' selected' : 'Select quizzes...');
    }

    function syncSelectAll(){
        var total   = $('#eu_quiz_items .eu-qitem:visible').length;
        var checked = $('#eu_quiz_items .eu-qitem:visible .eu-quiz-cb:checked').length;
        setSAChecked(total > 0 && total === checked);
    }

    /* Save edit */
    $(document).on('click','#eu_save_btn', function(){
        var uid      = $('#eu_user_id').val();
        var roleId   = $('#eu_role_val').val();
        var quizIds  = $('.eu-quiz-cb:checked').map(function(){ return this.value; }).get();

        if(!roleId){ showToaster('error','Please select a role.'); return; }

        $('#eu_save_btn').prop('disabled',true)
            .html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: "{{ route('user.update.role.quizzes') }}",
            type: 'POST',
            data: {
                user_id  : uid,
                role     : roleId,
                quiz_ids : quizIds,
                _token   : "{{ csrf_token() }}"
            },
            success: function(r){
                if(r.status){
                    showToaster('success', r.message);
                    editUserModal.hide();
                    usersData();
                } else {
                    showToaster('error', r.message);
                }
            },
            complete: function(){
                $('#eu_save_btn').prop('disabled',false)
                    .html('<i class="fas fa-save me-1"></i> UPDATE USER');
            }
        });
    });

    /* ════════════════════════════════════════════════════
       ADD USER MODAL
    ════════════════════════════════════════════════════ */
    $(document).on('click','.add_user_icon', function(){
        $('#au_name').val('');
        $('#au_email').val('');
        $('#au_password').val('');
        $('.field-err').text('');
        $('#au_status').val('active');

        loadRoles(function(roles){
            populateAddRoles(roles, 3);
        });
        loadCategories(function(cats){
            var opts = '<option value="">Select Category (Optional)</option>';
            cats.forEach(function(c){
                opts += '<option value="'+c.id+'">'+escHtml(c.name)+'</option>';
            });
            $('#au_category').html(opts);
        });
        addUserModal.show();
    });

    function populateAddRoles(roles, defaultRoleId){
        var opts = '';
        roles.forEach(function(r){
            var selected = (r.id == defaultRoleId) ? 'selected' : '';
            opts += '<option value="'+r.id+'" '+selected+'>'+escHtml(r.name)+'</option>';
        });
        $('#au_role').html(opts);
    }

    $(document).on('click','#au_pw_eye', function(){
        var $i = $('#au_password');
        if($i.attr('type')==='password'){
            $i.attr('type','text');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $i.attr('type','password');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    $(document).on('click','#au_save_btn', function(){
        $('.field-err').text('');
        var name   = $.trim($('#au_name').val());
        var email  = $.trim($('#au_email').val());
        var roleId = $('#au_role').val();
        var pass   = $('#au_password').val();
        var catId  = $('#au_category').val();
        var status = $('#au_status').val();
        var err    = false;
        if(!name)  { $('#au_name_error').text('Name is required.'); err=true; }
        if(!email) { $('#au_email_error').text('Email is required.'); err=true; }
        if(!roleId){ $('#au_role_error').text('Role is required.'); err=true; }
        if(!pass)  { $('#au_password_error').text('Password is required.'); err=true; }
        else if(pass.length < 6){ $('#au_password_error').text('Minimum 6 characters.'); err=true; }
        if(err) return;

        showLoader();
        $('#au_save_btn').prop('disabled',true)
            .html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: "{{ route('user.add.manually') }}",
            type: 'POST',
            data: { name:name, email:email, role:roleId, password:pass, category_id:catId, status:status, _token:"{{ csrf_token() }}" },
            success: function(r){
                hideLoader();
                if(r.status){
                    showToaster('success', r.message);
                    addUserModal.hide();
                    usersData();
                } else {
                    showToaster('error', r.message);
                }
            },
            error: function(xhr){
                hideLoader();
                if(xhr.status === 422){
                    var e = xhr.responseJSON.errors || {};
                    if(e.name)     $('#au_name_error').text(e.name[0]);
                    if(e.email)    $('#au_email_error').text(e.email[0]);
                    if(e.role)     $('#au_role_error').text(e.role[0]);
                    if(e.password) $('#au_password_error').text(e.password[0]);
                } else {
                    showToaster('error', 'Something went wrong!');
                }
            },
            complete: function(){
                $('#au_save_btn').prop('disabled',false)
                    .html('<i class="fas fa-user-plus me-1"></i> Save User');
            }
        });
    });

    /* ════════════════════════════════════════════════════
       DELETE
    ════════════════════════════════════════════════════ */
    $(document).on('click','.delete_user', function(){
        var id = $(this).data('id');
        Swal.fire({ title:'Are you sure?', text:"You won't be able to revert this!", icon:'warning',
            showCancelButton:true, confirmButtonColor:'#e91e8c', cancelButtonColor:'#6c757d', confirmButtonText:'Yes, delete!' })
        .then(function(r){
            if(!r.isConfirmed) return;
            showLoader();
            $.ajax({ url:"{{ route('users.delete') }}", type:'POST',
                data:{ id:id, _token:"{{ csrf_token() }}" },
                success:function(res){ hideLoader(); showToaster('success',res.message); usersData(); },
                error:function(){ hideLoader(); Swal.fire('Error!','Something went wrong.','error'); }
            });
        });
    });

    /* ════════════════════════════════════════════════════
       AVATAR CLICK
    ════════════════════════════════════════════════════ */
    $(document).on('click','.open-user-img', function(e){
        e.stopPropagation();
        openMedia($(this).data('name')+' — Profile Photo', $(this).data('src'), 'image');
    });

    /* ════════════════════════════════════════════════════
       USER DETAIL MODAL
    ════════════════════════════════════════════════════ */
    var curUid=null, loadedTabs={};

    $(document).on('click','.author-clickable', function(){
        var uid=$(this).data('uid'), uname=$(this).data('uname'),
            uemail=$(this).data('uemail'), uimg=$(this).data('uimg');
        curUid=uid; loadedTabs={};

        var hdr='';
        if(uimg){ var u="{{ asset('assets/images/profile_images/') }}/"+uimg;
            hdr='<img class="ud-header-avatar open-user-img" src="'+u+'" data-src="'+u+'" data-name="'+escAttr(uname)+'" onerror="this.style.display=\'none\';this.nextSibling.style.display=\'flex\';">'
               +'<div class="ud-header-initials" style="background:'+sc(uname)+';display:none;">'+ini(uname)+'</div>';
        } else { hdr='<div class="ud-header-initials" style="background:'+sc(uname)+';">'+ini(uname)+'</div>'; }
        $('#ud_header_avatar_wrap').html(hdr);
        $('#ud_modal_name').text(uname); $('#ud_modal_email').text(uemail);
        ['ud_profile_content','ud_result_content','ud_history_content'].forEach(function(id){ setLoader(id); });
        $('#userDetailTabs .nav-link').removeClass('active');
        $('#userDetailTabs .nav-link[data-bs-target="#ud_profile"]').addClass('active');
        $('.tab-pane').removeClass('show active');
        $('#ud_profile').addClass('show active');
        detailModal.show();
        loadProfile(uid);
    });

    document.querySelectorAll('#userDetailTabs .nav-link').forEach(function(btn){
        btn.addEventListener('shown.bs.tab', function(e){
            var t=e.target.getAttribute('data-bs-target');
            if(!curUid) return;
            if(t==='#ud_result'  && !loadedTabs.result)  loadResult(curUid);
            if(t==='#ud_history' && !loadedTabs.history) loadHistory(curUid);
        });
    });

    function loadProfile(uid){
        $.get("{{ url('user/ajax/detail/profile') }}/"+uid, function(res){
            loadedTabs.profile=true;
            if(!res.status){ $('#ud_profile_content').html('<p class="text-center text-muted py-3">No profile data found.</p>'); return; }
            var u=res.data;
            var eduMap={matric:'Matric (10th)',intermediate:'Intermediate (12th)',diploma:'Diploma',btech:'B.Tech',bachelors:"Bachelor's",masters:"Master's",mtech:'M.Tech',phd:'PhD',other:'Other'};
            var workMap={fresher:'Fresher','3_months':'3 Months','6_months':'6 Months','1_year':'1 Year','2_years':'2 Years','2_years_plus':'2 Years +'};
            var eduL  = (u.highest_education && eduMap[u.highest_education]) ? eduMap[u.highest_education] : (u.highest_education||'N/A');
            var workL = (u.work_experience   && workMap[u.work_experience])  ? workMap[u.work_experience]  : (u.work_experience||'N/A');
            var regD  = u.created_at ? new Date(u.created_at).toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'}) : 'N/A';
            var stBadge = u.status==='active'
                ? '<span class="badge-active-ud"><i class="fas fa-circle me-1" style="font-size:7px;"></i>Active</span>'
                : '<span class="badge-inactive-ud"><i class="fas fa-circle me-1" style="font-size:7px;"></i>Inactive</span>';
            var resCard = docCard(u.resume, 'resume', "{{ asset('assets/documents/resume/') }}");
            var cerCard = docCard(u.certificate, 'certificate', "{{ asset('assets/documents/certificate/') }}");
            $('#ud_profile_content').html(
                '<div class="d-flex align-items-center gap-3 mb-3">'
                    +'<div><p class="mb-1 text-muted" style="font-size:12px;"><i class="fas fa-user-tag me-1 text-danger"></i>Role: <strong class="text-capitalize">'+escHtml(u.role||'user')+'</strong></p>'+stBadge+'</div>'
                +'</div>'
                +'<div class="ud-section-label"><i class="fas fa-info-circle"></i> Basic Information</div>'
                +'<div class="row g-2 mb-3">'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-phone me-1"></i>Phone</h6><p>'+escHtml(u.phone_number||'N/A')+'</p></div></div>'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-birthday-cake me-1"></i>Age</h6><p>'+(u.age?u.age+' Years':'N/A')+'</p></div></div>'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-graduation-cap me-1"></i>Education</h6><p>'+escHtml(eduL)+'</p></div></div>'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-briefcase me-1"></i>Experience</h6><p>'+escHtml(workL)+'</p></div></div>'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-calendar-plus me-1"></i>Registered</h6><p>'+regD+'</p></div></div>'
                    +'<div class="col-md-4 col-sm-6"><div class="ud-info-box"><h6><i class="fas fa-envelope me-1"></i>Email</h6><p style="font-size:12px;">'+escHtml(u.email)+'</p></div></div>'
                    +'<div class="col-12"><div class="ud-info-box"><h6><i class="fas fa-align-left me-1"></i>About</h6><p style="font-weight:400;color:#555;font-size:13px;line-height:1.6;">'+escHtml(u.about||'No description.')+'</p></div></div>'
                +'</div>'
                +'<div class="ud-section-label"><i class="fas fa-folder-open"></i> Documents</div>'
                +'<div class="row g-3"><div class="col-md-6">'+resCard+'</div><div class="col-md-6">'+cerCard+'</div></div>'
            );
        }).fail(function(){ $('#ud_profile_content').html('<p class="text-center text-danger py-3">Failed to load profile.</p>'); });
    }

    function docCard(file, label, baseUrl){
        if(!file) return '<div class="ud-doc-empty"><div style="font-size:28px;color:#ccc;margin-bottom:6px;"><i class="fas fa-file-alt"></i></div><div style="font-size:12px;font-weight:700;color:#aaa;text-transform:capitalize;">'+label+'</div><p>Not uploaded</p></div>';
        var url=baseUrl+'/'+file, isImg=file.match(/\.(jpg|jpeg|png|gif|webp)$/i);
        var prev=isImg?'<img src="'+url+'" class="ud-doc-img-preview open-doc-preview" data-url="'+url+'" data-title="'+capitalise(label)+'" data-type="image" alt="'+label+'">':'<div style="font-size:48px;color:#dc3545;text-align:center;padding:10px 0;"><i class="fas fa-file-pdf"></i></div>';
        return '<div class="ud-doc-card">'+prev+'<div style="font-size:12px;font-weight:700;color:#e91e8c;margin-bottom:4px;">'+capitalise(label)+'</div><div style="font-size:11px;color:#555;word-break:break-all;margin-bottom:8px;">'+escHtml(file)+'</div><button class="btn-view-doc open-doc-preview" data-url="'+url+'" data-title="'+capitalise(label)+'" data-type="'+(isImg?'image':'pdf')+'"><i class="fas fa-eye me-1"></i>View File</button></div>';
    }

    $(document).on('click','.open-doc-preview', function(e){ e.stopPropagation(); openMedia($(this).data('title'),$(this).data('url'),$(this).data('type')); });

    function loadResult(uid){
        $.get("{{ url('user/quiz-report/result') }}/"+uid, function(res){
            loadedTabs.result=true;
            if(!res.status){ $('#ud_result_content').html('<p class="text-center text-muted py-3">No result data.</p>'); return; }
            var today=new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'});
            var q=res.qualified, pc=q?'#28a745':'#dc3545';
            var rtxt=q?'<span class="result-pass">&#10003; PASS</span>':'<span class="result-fail">&#10008; FAIL</span>';
            var ph=res.user_image?'<div class="slip-photo-box open-user-img" data-src="'+res.user_image+'" data-name="'+escAttr(res.user_name)+'"><img src="'+res.user_image+'" alt="photo"></div>':'<div class="slip-photo-box">'+ini(res.user_name)+'</div>';
            var rows2='';
            if(res.attempts&&res.attempts.length) $.each(res.attempts,function(i,a){ rows2+='<tr><td>'+(i+1)+'</td><td>'+escHtml(a.quiz_title||'N/A')+'</td><td>'+escHtml(a.category||'General')+'</td><td><strong>'+a.score+' / '+a.total+'</strong></td><td>'+escHtml(a.date)+'</td></tr>'; });
            else rows2='<tr><td colspan="5" class="text-center text-muted">No attempts</td></tr>';
            $('#ud_result_content').html('<div class="slip-wrap"><div class="slip-header"><div class="slip-logo">Assessment Portal</div><div class="slip-date">Printed On : '+today+'</div></div><div class="slip-title">Candidate Assessment Result</div><div class="slip-top"><div class="slip-info"><div class="slip-row"><div class="slip-label">Name</div><div class="slip-value">'+escHtml(res.user_name)+'</div></div><div class="slip-row"><div class="slip-label">Email</div><div class="slip-value">'+escHtml(res.user_email)+'</div></div><div class="slip-row"><div class="slip-label">Level</div><div class="slip-value">'+escHtml(res.performance||'N/A')+'</div></div><div class="slip-row"><div class="slip-label">Status</div><div class="slip-value" style="color:'+pc+';font-weight:600;">'+(q?'Qualified':'Not Qualified')+'</div></div></div>'+ph+'</div><div class="slip-section">Quiz Result Breakdown</div><table class="slip-table"><thead><tr><th>#</th><th>Quiz</th><th>Category</th><th>Score</th><th>Date</th></tr></thead><tbody>'+rows2+'</tbody></table><div class="slip-section">Final Result</div><table class="slip-table"><thead><tr><th>Total Score</th><th>Percentage</th><th>Result</th></tr></thead><tbody><tr><td>'+res.total_obtained+' / '+res.total_possible+'</td><td>'+res.percentage+'%</td><td>'+rtxt+'</td></tr></tbody></table><div class="slip-note"><b>Note:</b><ul><li>System generated result slip.</li></ul></div><button class="slip-print-btn" id="ud_print_result_btn"><i class="fas fa-print me-2"></i>Print Slip</button></div>');
        }).fail(function(){ $('#ud_result_content').html('<p class="text-center text-danger py-3">Failed to load result.</p>'); });
    }

    function loadHistory(uid){
        $.get("{{ url('user/quiz-report/history') }}/"+uid, function(res){
            loadedTabs.history=true;
            var today=new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'});
            if(!res.status||!res.data||!res.data.length){ $('#ud_history_content').html('<p class="text-center text-muted py-3">No quiz history.</p>'); return; }
            var rows3='';
            $.each(res.data,function(i,a){ var bc=a.status&&a.status.toLowerCase().includes('time out')?'danger':(a.status&&a.status.toLowerCase().includes('incomplete')?'warning':''); rows3+='<tr><td>'+escHtml(a.quiz_name||'N/A')+'</td><td><strong>'+a.score+' / '+a.total+'</strong></td><td>'+a.attempted+' / '+a.total+'</td><td><span class="dt-started"><i class="fas fa-play-circle me-1"></i>'+escHtml(a.started_at)+'</span><span class="dt-finished"><i class="fas fa-stop-circle me-1"></i>'+escHtml(a.finished_at)+'</span></td><td><span class="slip-badge '+bc+'">'+escHtml(a.status||'-')+'</span></td><td>'+escHtml(a.message||'-')+'</td></tr>'; });
            $('#ud_history_content').html('<div class="slip-wrap"><div class="slip-header"><div class="slip-logo">Assessment Portal</div><div class="slip-date">Printed On : '+today+'</div></div><div class="slip-title">Quiz History</div><div class="table-responsive"><table class="slip-table"><thead><tr><th>Quiz</th><th>Score</th><th>Attempted</th><th>Date</th><th>Status</th><th>Message</th></tr></thead><tbody>'+rows3+'</tbody></table></div><div class="slip-note"><b>Note:</b><ul><li>System generated.</li></ul></div><button class="slip-print-btn" id="ud_print_history_btn"><i class="fas fa-print me-2"></i>Print Slip</button></div>');
        }).fail(function(){ $('#ud_history_content').html('<p class="text-center text-danger py-3">Failed to load history.</p>'); });
    }

    $(document).on('click','#ud_print_result_btn',  function(){ printSlip($('#ud_result_content').html(),'Candidate Result'); });
    $(document).on('click','#ud_print_history_btn', function(){ printSlip($('#ud_history_content').html(),'Quiz History'); });
    $(document).on('click','.slip-photo-box.open-user-img', function(){ var s=$(this).data('src'),n=$(this).data('name'); if(s) openMedia(n+' — Photo',s,'image'); });

    function printSlip(html,title){
        var w=window.open('','_blank','width=900,height=700');
        w.document.write('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>'+title+'</title><style>*{box-sizing:border-box;margin:0;padding:0;}body{font-family:Arial,sans-serif;padding:24px;color:#333;}.slip-print-btn{display:none!important;}.slip-header{display:flex;justify-content:space-between;align-items:center;padding-bottom:10px;border-bottom:2px solid #2c3e50;margin-bottom:14px;}.slip-logo{font-size:18px;font-weight:bold;color:#2c3e50;}.slip-date{font-size:12px;color:#555;}.slip-title{text-align:center;font-size:20px;font-weight:bold;color:#2c3e50;margin-bottom:16px;}.slip-top{display:flex;justify-content:space-between;gap:16px;margin-bottom:14px;}.slip-info{flex:1;}.slip-row{display:flex;margin:6px 0;font-size:13px;}.slip-label{width:100px;font-weight:bold;color:#444;flex-shrink:0;}.slip-value{flex:1;}.slip-photo-box{width:90px;height:110px;border:1px solid #000;border-radius:4px;overflow:hidden;background:#eee;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#555;flex-shrink:0;}.slip-photo-box img{width:100%;height:100%;object-fit:cover;}.slip-section{font-weight:bold;border-bottom:2px solid #2c3e50;padding-bottom:4px;margin:14px 0 8px;font-size:12px;color:#2c3e50;text-transform:uppercase;}.slip-table{width:100%;border-collapse:collapse;font-size:12px;}.slip-table th{background:#2c3e50!important;color:#fff!important;border:1px solid #aaa;padding:6px 8px;text-align:left;font-size:11px;text-transform:uppercase;-webkit-print-color-adjust:exact;print-color-adjust:exact;}.slip-table td{border:1px solid #ccc;padding:6px 8px;}.slip-badge{background:#28a745!important;color:#fff!important;padding:2px 9px;border-radius:12px;font-size:11px;font-weight:bold;display:inline-block;-webkit-print-color-adjust:exact;print-color-adjust:exact;}.slip-badge.danger{background:#dc3545!important;}.slip-badge.warning{background:#fd7e14!important;}.dt-started{color:green;font-size:11px;display:block;}.dt-finished{color:crimson;font-size:11px;display:block;}.slip-note{margin-top:14px;font-size:12px;color:#666;border-top:1px dashed #ccc;padding-top:10px;}.slip-note ul{padding-left:16px;margin-top:4px;}.result-pass{color:#28a745;font-weight:bold;font-size:15px;}.result-fail{color:#dc3545;font-weight:bold;font-size:15px;}@page{margin:15mm;}</style></head><body>'+html+'<script>window.onload=function(){document.querySelectorAll(".slip-print-btn").forEach(function(b){b.remove();});setTimeout(function(){window.print();window.close();},400);};<\/script></body></html>');
        w.document.close();
    }

    /* ════════════════════════════════════════════════════
       HELPERS
    ════════════════════════════════════════════════════ */
    function setLoader(id){ $('#'+id).html('<div class="ud-tab-loader"><div class="spinner-border" style="color:#e91e8c;"></div></div>'); }
    function ini(n){ if(!n) return '?'; var p=n.trim().split(/\s+/); return p.length===1?p[0][0].toUpperCase():(p[0][0]+p[p.length-1][0]).toUpperCase(); }
    function sc(s){ var c=['#e74c3c','#2ecc71','#3498db','#9b59b6','#e67e22','#1abc9c','#e91e63','#607d8b','#795548','#00bcd4'],h=0; for(var i=0;i<(s||'').length;i++) h=s.charCodeAt(i)+((h<<5)-h); return c[Math.abs(h)%c.length]; }
    function escHtml(s){ if(!s) return ''; return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
    function escAttr(s){ if(!s) return ''; return String(s).replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
    function capitalise(s){ if(!s) return ''; return s.charAt(0).toUpperCase()+s.slice(1).toLowerCase(); }

    function avatarHtml(user, imgClass, initClass){
        var src = user.image ? "{{ asset('assets/images/profile_images/') }}/"+user.image : '';
        if(user.image) return '<img src="'+src+'" class="'+imgClass+'" data-src="'+src+'" data-name="'+escAttr(user.name)+'" onerror="this.style.display=\'none\';this.nextSibling.style.display=\'flex\';">'+'<div class="'+initClass+'" style="background:'+sc(user.name)+';display:none;">'+ini(user.name)+'</div>';
        return '<div class="'+initClass+'" style="background:'+sc(user.name)+';">'+ini(user.name)+'</div>';
    }
    /* author-clickable on the info div — stop propagation from action buttons */
    $(document).on('click','.ut-user-info.author-clickable', function(e){ e.stopPropagation(); });

    function buildAvatarHtml(uname, uimg, imgCls, initCls, size){
        size=size||40;
        var style='width:'+size+'px;height:'+size+'px;border-radius:50%;';
        if(uimg){
            var url="{{ asset('assets/images/profile_images/') }}/"+uimg;
            return '<img src="'+url+'" class="'+imgCls+'" data-src="'+url+'" data-name="'+escAttr(uname)+'" style="'+style+'object-fit:cover;border:2px solid #f0c0dd;" onerror="this.style.display=\'none\';this.nextSibling.style.display=\'flex\';">'
                +'<div class="'+initCls+'" style="'+style+'display:none;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#fff;background:'+sc(uname)+';">'+ini(uname)+'</div>';
        }
        return '<div class="'+initCls+'" style="'+style+'display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#fff;background:'+sc(uname)+';">'+ini(uname)+'</div>';
    }

});
})(jQuery);
</script>

@endsection