@extends('layouts.user_dashboard')

@section('title', 'User Profile') 
@section('page-title', 'user Profile')
@section('breadcrumb', 'user Profile')

@section('content')

@php
    $eduMap = [
        'matric'       => 'Matric (10th)',
        'intermediate' => 'Intermediate (12th)',
        'diploma'      => 'Diploma / Certificate',
        'btech'        => 'B.Tech / B.E.',
        'bachelors'    => "Bachelor's Degree (BCA/BA/BSc/BCom)",
        'masters'      => "Master's Degree (MCA/MA/MSc/MCom)",
        'mtech'        => 'M.Tech / M.E.',
        'phd'          => 'PhD / Doctorate',
        'other'        => 'Other',
    ];
    $workMap = [
        'fresher'      => 'Fresher',
        '3_months'     => '3 Months',
        '6_months'     => '6 Months',
        '1_year'       => '1 Year',
        '2_years'      => '2 Years',
        '2_years_plus' => '2 Years +',
    ];
    $savedEduLabel  = $eduMap[auth()->user()->highest_education]  ?? '';
    $savedWorkLabel = $workMap[auth()->user()->work_experience]    ?? '';

    $resumeExt      = auth()->user()->resume      ? strtolower(pathinfo(auth()->user()->resume,      PATHINFO_EXTENSION)) : '';
    $certificateExt = auth()->user()->certificate ? strtolower(pathinfo(auth()->user()->certificate, PATHINFO_EXTENSION)) : '';
@endphp

<style>
/* ===== Password Toggle ===== */
.input-group-text.toggle-password {
    cursor: pointer !important;
    user-select: none;
    background: #fff;
    border-left: 0 !important;
    pointer-events: all !important;
    z-index: 99 !important;
    position: relative;
}
.input-group-text.toggle-password:hover { background: #f8f9fa; }
.input-group .form-control { border-right: 0 !important; }
#passwordDropdown { pointer-events: all !important; }

/* ===== Searchable Education Dropdown ===== */
.custom-select-wrapper { position: relative; }
.custom-select-wrapper .edu-trigger {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 44px;
}
.edu-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0; right: 0;
    background: white;
    border: 2px solid #8b5cf6;
    border-radius: 10px;
    z-index: 9999;
    box-shadow: 0 10px 30px rgba(109,40,217,0.15);
    overflow: hidden;
}
.edu-dropdown.open { display: block; }
.edu-search-wrap {
    padding: 8px 12px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    gap: 8px;
}
.edu-search-wrap svg { flex-shrink: 0; color: #9ca3af; }
.edu-search-input {
    border: none; outline: none;
    font-size: 0.92rem; width: 100%; color: #1f2937;
}
.edu-options { max-height: 180px; overflow-y: auto; }
.edu-option {
    padding: 9px 14px;
    font-size: 0.92rem;
    color: #1f2937;
    cursor: pointer;
    transition: background 0.15s;
}
.edu-option:hover { background: #f3e8ff; color: #6d28d9; }
.edu-option.selected-option { background: #ede9fe; color: #6d28d9; font-weight: 600; }
.edu-option.no-results { color: #9ca3af; cursor: default; }
.edu-option.no-results:hover { background: none; color: #9ca3af; }

/* ===== Work Experience Select ===== */
.work-exp-select {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 44px;
    cursor: pointer;
}

/* ===== Uploaded Documents Section ===== */
.documents-section {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}
.documents-section h6 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 16px;
}
.doc-upload-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 16px;
}
.doc-card {
    background: #fff;
    border: 2px dashed #d1d5db;
    border-radius: 10px;
    padding: 18px 12px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s, box-shadow 0.2s;
    position: relative;
}
.doc-card:hover {
    border-color: #8b5cf6;
    box-shadow: 0 4px 12px rgba(139,92,246,0.12);
}
.doc-card.has-file {
    border-style: solid;
    border-color: #8b5cf6;
    cursor: default;
}
.doc-card .doc-icon {
    font-size: 2.4rem;
    margin-bottom: 8px;
    display: block;
    line-height: 1;
}
.doc-card .doc-label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 4px;
    word-break: break-all;
}
.doc-card .doc-hint {
    font-size: 0.75rem;
    color: #9ca3af;
}
.doc-card .doc-actions {
    display: flex;
    gap: 6px;
    justify-content: center;
    margin-top: 10px;
    flex-wrap: wrap;
}
.doc-card .doc-actions .btn {
    font-size: 0.72rem;
    padding: 3px 10px;
    border-radius: 6px;
}
.doc-card .doc-remove-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    background: #fee2e2;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 0.65rem;
    color: #ef4444;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    line-height: 1;
}
.doc-card .doc-remove-btn:hover {
    background: #ef4444;
    color: #fff;
}
.doc-upload-trigger {
    cursor: pointer;
}

/* ===== Document View Modal ===== */
#docViewModal .modal-body {
    padding: 8px;
    min-height: 420px;
    display: flex;
    align-items: center;
    justify-content: center;
}
#docViewModal iframe {
    width: 100%;
    height: 500px;
    border: none;
    border-radius: 6px;
    display: block;
}
#docViewModal .doc-img-preview {
    max-width: 100%;
    max-height: 500px;
    border-radius: 6px;
    display: block;
    margin: 0 auto;
}
#docViewModal .doc-pdf-fallback {
    text-align: center;
    padding: 30px;
}
#docViewModal .doc-pdf-fallback i {
    font-size: 3rem;
    color: #ef4444;
    margin-bottom: 12px;
    display: block;
}
</style>

<div class="container-fluid px-2 px-md-4">
    <div class="page-header min-height-300 border-radius-xl mt-4"
         style="background-image: url('https://images.unsplash.com/photo-1531512073830-ba890ca4eba2?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
                background-position-y: 50%;">
        <span class="mask bg-gradient-primary opacity-6"></span>
    </div>

    <div class="card card-body mx-3 mx-md-4 mt-n6">

        {{-- Profile Header --}}
        <div class="row gx-4 mb-2">
            <div class="col-auto">
                <div class="avatar avatar-xl position-relative">
                    <img src="{{ auth()->user()->image
                                    ? asset('assets/images/profile_images/' . auth()->user()->image)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=200&background=random' }}"
                         alt="profile_image"
                         class="w-100 border-radius-lg shadow-sm"
                         style="cursor:pointer;"
                         id="profileImage"
                         data-toggle="tooltip"
                         title="Click to update profile image">
                </div>
            </div>
            <div class="col-auto my-auto">
                <div class="h-100">
                    <h5 class="mb-1" id="profileName">{{ auth()->user()->name }}</h5>
                    <p class="mb-0 font-weight-normal text-sm">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <div class="card card-plain h-100">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-3">Profile Information</h6>
            </div>

            <div class="card-body p-3">
                <form class="update_profile_form" enctype="multipart/form-data">
                    @csrf

                    {{-- Hidden file inputs --}}
                    <input type="file" class="d-none" name="image"       id="profile_image_input"   accept="image/*">
                    <input type="file" class="d-none" name="resume"      id="resume_file_input"     accept=".pdf,.doc,.docx">
                    <input type="file" class="d-none" name="certificate" id="certificate_file_input" accept="image/*,.pdf">

                    <input type="hidden" name="existing_image"       id="existing_image"       value="{{ auth()->user()->image }}">
                    <input type="hidden" name="existing_resume"      id="existing_resume"      value="{{ auth()->user()->resume }}">
                    <input type="hidden" name="existing_certificate" id="existing_certificate" value="{{ auth()->user()->certificate }}">

                    <div class="row">

                        {{-- Email (readonly) --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Email address</label>
                            <input type="email"
                                   class="form-control border border-2 p-2"
                                   value="{{ auth()->user()->email }}"
                                   readonly
                                   style="background-color:#f0f0f0; cursor:not-allowed;">
                        </div>

                        {{-- Name --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name" id="name"
                                   class="form-control border border-2 p-2"
                                   value="{{ auth()->user()->name }}"
                                   placeholder="Enter your full name"
                                   onfocus="focused(this)" onfocusout="defocused(this)">
                            <small class="text-danger error-text name_error"></small>
                        </div>

                        {{-- Phone Number --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Phone Number</label>
                            <input type="text"
                                   name="phone_number" id="phone_number"
                                   class="form-control border border-2 p-2"
                                   value="{{ auth()->user()->phone_number }}"
                                   placeholder="Enter your phone number"
                                   onfocus="focused(this)" onfocusout="defocused(this)">
                            <small class="text-danger error-text phone_number_error"></small>
                        </div>

                        {{-- Age --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Age</label>
                            <input type="number"
                                   name="age" id="age"
                                   class="form-control border border-2 p-2"
                                   value="{{ auth()->user()->age }}"
                                   placeholder="Enter your age" min="1" max="120"
                                   onfocus="focused(this)" onfocusout="defocused(this)">
                            <small class="text-danger error-text age_error"></small>
                        </div>

                        {{-- Highest Education — Searchable Dropdown --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Highest Education</label>
                            <div class="custom-select-wrapper">
                                <input type="text"
                                       class="form-control border border-2 p-2 edu-trigger"
                                       id="eduTrigger"
                                       placeholder="Select Highest Education"
                                       value="{{ $savedEduLabel }}"
                                       readonly>
                                <input type="hidden" name="highest_education" id="educationValue"
                                       value="{{ auth()->user()->highest_education }}">
                                <div class="edu-dropdown" id="eduDropdown">
                                    <div class="edu-search-wrap">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                        </svg>
                                        <input type="text" class="edu-search-input" id="eduSearch" placeholder="Search education...">
                                    </div>
                                    <div class="edu-options" id="eduOptions">
                                        <div class="edu-option {{ auth()->user()->highest_education == 'matric'       ? 'selected-option' : '' }}" data-value="matric">Matric (10th)</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'intermediate' ? 'selected-option' : '' }}" data-value="intermediate">Intermediate (12th)</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'diploma'      ? 'selected-option' : '' }}" data-value="diploma">Diploma / Certificate</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'btech'        ? 'selected-option' : '' }}" data-value="btech">B.Tech / B.E.</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'bachelors'    ? 'selected-option' : '' }}" data-value="bachelors">Bachelor's Degree (BCA/BA/BSc/BCom)</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'masters'      ? 'selected-option' : '' }}" data-value="masters">Master's Degree (MCA/MA/MSc/MCom)</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'mtech'        ? 'selected-option' : '' }}" data-value="mtech">M.Tech / M.E.</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'phd'          ? 'selected-option' : '' }}" data-value="phd">PhD / Doctorate</div>
                                        <div class="edu-option {{ auth()->user()->highest_education == 'other'        ? 'selected-option' : '' }}" data-value="other">Other</div>
                                    </div>
                                </div>
                            </div>
                            <small class="text-danger error-text highest_education_error"></small>
                        </div>

                        {{-- Work Experience --}}
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Work Experience</label>
                            <select name="work_experience" id="workExperienceSelect"
                                    class="form-control border border-2 p-2 work-exp-select"
                                    onfocus="focused(this)" onfocusout="defocused(this)">
                                <option value="" disabled {{ !auth()->user()->work_experience ? 'selected' : '' }}>Select Work Experience</option>
                                <option value="fresher"      {{ auth()->user()->work_experience == 'fresher'      ? 'selected' : '' }}>Fresher</option>
                                <option value="3_months"     {{ auth()->user()->work_experience == '3_months'     ? 'selected' : '' }}>3 Months</option>
                                <option value="6_months"     {{ auth()->user()->work_experience == '6_months'     ? 'selected' : '' }}>6 Months</option>
                                <option value="1_year"       {{ auth()->user()->work_experience == '1_year'       ? 'selected' : '' }}>1 Year</option>
                                <option value="2_years"      {{ auth()->user()->work_experience == '2_years'      ? 'selected' : '' }}>2 Years</option>
                                <option value="2_years_plus" {{ auth()->user()->work_experience == '2_years_plus' ? 'selected' : '' }}>2 Years +</option>
                            </select>
                            <small class="text-danger error-text work_experience_error"></small>
                        </div>

                        {{-- ===== Uploaded Documents Section ===== --}}
                        <div class="col-md-12 mb-3">
                            <div class="documents-section">
                                <h6><i class="fas fa-folder-open me-2 text-primary"></i>Uploaded Documents</h6>
                                <div class="doc-upload-grid">

                                    {{-- Resume Card --}}
                                    <div class="doc-card {{ auth()->user()->resume ? 'has-file' : 'doc-upload-trigger' }}" id="resumeCard">

                                        @if(auth()->user()->resume)
                                            <button type="button" class="doc-remove-btn remove_resume_btn" title="Remove Resume">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <span class="doc-icon">
                                                @if($resumeExt === 'pdf')
                                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><path d="M14 2v5h5" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>
                                                @else
                                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#dbeafe"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#3b82f6" stroke-width="1.5" fill="none"/><path d="M14 2v5h5" stroke="#3b82f6" stroke-width="1.5" fill="none"/></svg>
                                                @endif
                                            </span>
                                            <div class="doc-label">{{ auth()->user()->resume }}</div>
                                            <div class="doc-actions">
                                                <button type="button"
                                                        class="btn btn-sm btn-primary view-doc-btn"
                                                        data-url="{{ asset('assets/documents/resume/' . auth()->user()->resume) }}"
                                                        data-name="{{ auth()->user()->resume }}"
                                                        data-ext="{{ $resumeExt }}">
                                                    <i class="fas fa-eye me-1"></i> View File
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary"
                                                        onclick="$('#resume_file_input').click()">
                                                    <i class="fas fa-sync-alt me-1"></i> Replace
                                                </button>
                                            </div>
                                        @else
                                            <span class="doc-icon">
                                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><path d="M14 2v5h5" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>
                                            </span>
                                            <div class="doc-label" style="color:#6b7280;">Resume</div>
                                            <div class="doc-hint">PDF, DOC, DOCX</div>
                                            <div class="doc-actions">
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="$('#resume_file_input').click()">
                                                    <i class="fas fa-upload me-1"></i> Upload
                                                </button>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Certificate Card --}}
                                    <div class="doc-card {{ auth()->user()->certificate ? 'has-file' : 'doc-upload-trigger' }}" id="certificateCard">

                                        @if(auth()->user()->certificate)
                                            <button type="button" class="doc-remove-btn remove_certificate_btn" title="Remove Certificate">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <span class="doc-icon">
                                                @if(in_array($certificateExt, ['jpg','jpeg','png','gif','webp']))
                                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#d1fae5"/><path d="M21 19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14z" stroke="#059669" stroke-width="1.5" fill="none"/><circle cx="8.5" cy="8.5" r="1.5" fill="#059669"/><path d="M21 15l-5-5L5 21" stroke="#059669" stroke-width="1.5" fill="none"/></svg>
                                                @else
                                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>
                                                @endif
                                            </span>
                                            <div class="doc-label">{{ auth()->user()->certificate }}</div>
                                            <div class="doc-actions">
                                                <button type="button"
                                                        class="btn btn-sm btn-primary view-doc-btn"
                                                        data-url="{{ asset('assets/documents/certificate/' . auth()->user()->certificate) }}"
                                                        data-name="{{ auth()->user()->certificate }}"
                                                        data-ext="{{ $certificateExt }}">
                                                    <i class="fas fa-eye me-1"></i> View File
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary"
                                                        onclick="$('#certificate_file_input').click()">
                                                    <i class="fas fa-sync-alt me-1"></i> Replace
                                                </button>
                                            </div>
                                        @else
                                            <span class="doc-icon">
                                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#d1fae5"/><path d="M21 19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14z" stroke="#059669" stroke-width="1.5" fill="none"/><circle cx="8.5" cy="8.5" r="1.5" fill="#059669"/><path d="M21 15l-5-5L5 21" stroke="#059669" stroke-width="1.5" fill="none"/></svg>
                                            </span>
                                            <div class="doc-label" style="color:#6b7280;">Certificate</div>
                                            <div class="doc-hint">JPG, PNG, PDF</div>
                                            <div class="doc-actions">
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="$('#certificate_file_input').click()">
                                                    <i class="fas fa-upload me-1"></i> Upload
                                                </button>
                                            </div>
                                        @endif
                                    </div>

                                </div>{{-- end doc-upload-grid --}}
                            </div>
                        </div>

                        {{-- About --}}
                        <div class="mb-3 col-md-12">
                            <label for="about">About</label>
                            <textarea class="form-control border border-2 p-2"
                                      placeholder="Write something about yourself"
                                      id="about" name="about" rows="4"
                                      onfocus="focused(this)" onfocusout="defocused(this)">{{ auth()->user()->about }}</textarea>
                            <small class="text-danger error-text about_error"></small>
                        </div>

                        {{-- Change Password --}}
                        <div class="mb-3 col-md-6">
                            <label class="form-label d-block">&nbsp;</label>
                            <button type="button" class="btn btn-outline-danger w-100" id="togglePasswordFields">
                                <i class="fas fa-lock me-2"></i> CHANGE PASSWORD
                                <i class="fas fa-chevron-down ms-2" id="passwordChevron"></i>
                            </button>

                            <div id="passwordDropdown"
                                 style="display:none;
                                        border:1px solid #dee2e6;
                                        border-radius:8px;
                                        padding:16px;
                                        margin-top:8px;
                                        background:#fff;
                                        box-shadow:0 4px 15px rgba(0,0,0,0.1);
                                        position:relative;
                                        z-index:10;">

                                <div class="mb-3">
                                    <label class="form-label">Old Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="old_password" id="old_password"
                                               class="form-control border border-2 p-2"
                                               placeholder="Enter your current password" autocomplete="new-password">
                                        <span class="input-group-text toggle-password" data-target="old_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    <small class="text-danger error-text old_password_error"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="new_password" id="new_password"
                                               class="form-control border border-2 p-2"
                                               placeholder="Enter new password (min 8 characters)" autocomplete="new-password">
                                        <span class="input-group-text toggle-password" data-target="new_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    <small class="text-danger error-text new_password_error"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                               class="form-control border border-2 p-2"
                                               placeholder="Re-enter new password" autocomplete="new-password">
                                        <span class="input-group-text toggle-password" data-target="new_password_confirmation">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    <small class="text-danger error-text new_password_confirmation_error"></small>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-outline-secondary" id="cancelPasswordBtn">
                                        <i class="fas fa-times me-1"></i> CANCEL
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>{{-- end .row --}}

                    <button type="button" class="btn bg-gradient-dark update_profile_btn">
                        UPDATE PROFILE
                    </button>

                    @if(auth()->user()->image)
                        <button type="button" class="btn btn-outline-danger remove_profile_image_btn">
                            REMOVE IMAGE
                        </button>
                    @endif

                </form>
            </div>
        </div>
    </div>
</div>

{{-- ===== Document View Modal ===== --}}
<div class="modal fade" id="docViewModal" tabindex="-1" aria-labelledby="docViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title mb-0" id="docViewModalLabel">Document Preview</h5>
                <button type="button" class="btn-close bg-dark ms-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="docModalBody">
                {{-- Content injected by JS --}}
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    $('.content_header').hide();

    // =====================================================
    // Searchable Education Dropdown
    // =====================================================
    $('#eduTrigger').on('click', function (e) {
        e.stopPropagation();
        $('#eduDropdown').toggleClass('open');
        if ($('#eduDropdown').hasClass('open')) {
            $('#eduSearch').val('').trigger('input').focus();
            const $sel = $('#eduOptions .selected-option');
            if ($sel.length) $('#eduOptions').scrollTop($sel.index() * 38);
        }
    });
    $('#eduSearch').on('input', function () {
        const q = $(this).val().toLowerCase();
        let found = 0;
        $('#eduOptions .edu-option').each(function () {
            const match = $(this).text().toLowerCase().includes(q);
            $(this).toggle(match);
            if (match) found++;
        });
        $('#eduOptions .no-results').remove();
        if (found === 0) $('#eduOptions').append('<div class="edu-option no-results">No results found</div>');
    });
    $('#eduOptions').on('click', '.edu-option:not(.no-results)', function () {
        $('#educationValue').val($(this).data('value'));
        $('#eduTrigger').val($(this).text().trim());
        $('#eduOptions .edu-option').removeClass('selected-option');
        $(this).addClass('selected-option');
        $('#eduDropdown').removeClass('open');
        $('.highest_education_error').text('');
    });
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.custom-select-wrapper').length) {
            $('#eduDropdown').removeClass('open');
        }
    });

    // =====================================================
    // Profile Image Click to Upload
    // =====================================================
    $('#profileImage').on('click', function () { $('#profile_image_input').click(); });
    $('#profile_image_input').on('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (ev) { $('#profileImage').attr('src', ev.target.result); };
            reader.readAsDataURL(file);
        }
    });

    // =====================================================
    // Resume Upload — preview card
    // =====================================================
    $('#resume_file_input').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const ext   = file.name.split('.').pop().toLowerCase();
        const isPdf = ext === 'pdf';
        const iconSvg = isPdf
            ? `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><path d="M14 2v5h5" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>`
            : `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#dbeafe"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#3b82f6" stroke-width="1.5" fill="none"/></svg>`;

        $('#resumeCard').addClass('has-file').removeClass('doc-upload-trigger').html(`
            <button type="button" class="doc-remove-btn remove_resume_btn" title="Remove Resume">
                <i class="fas fa-times"></i>
            </button>
            <span class="doc-icon">${iconSvg}</span>
            <div class="doc-label">${file.name}</div>
            <div class="doc-actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="$('#resume_file_input').click()">
                    <i class="fas fa-sync-alt me-1"></i> Replace
                </button>
            </div>
        `);
    });

    // =====================================================
    // Certificate Upload — preview card
    // =====================================================
    $('#certificate_file_input').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const ext   = file.name.split('.').pop().toLowerCase();
        const isImg = ['jpg','jpeg','png','gif','webp'].includes(ext);
        const iconSvg = isImg
            ? `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#d1fae5"/><path d="M21 19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14z" stroke="#059669" stroke-width="1.5" fill="none"/><circle cx="8.5" cy="8.5" r="1.5" fill="#059669"/><path d="M21 15l-5-5L5 21" stroke="#059669" stroke-width="1.5" fill="none"/></svg>`
            : `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>`;

        $('#certificateCard').addClass('has-file').removeClass('doc-upload-trigger').html(`
            <button type="button" class="doc-remove-btn remove_certificate_btn" title="Remove Certificate">
                <i class="fas fa-times"></i>
            </button>
            <span class="doc-icon">${iconSvg}</span>
            <div class="doc-label">${file.name}</div>
            <div class="doc-actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="$('#certificate_file_input').click()">
                    <i class="fas fa-sync-alt me-1"></i> Replace
                </button>
            </div>
        `);
    });

    // =====================================================
    // View File Button — Open Modal
    // =====================================================
    $(document).on('click', '.view-doc-btn', function (e) {
        e.stopPropagation();
        const url  = $(this).data('url');
        const name = $(this).data('name');
        const ext  = String($(this).data('ext')).toLowerCase();
        const imgExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        $('#docViewModalLabel').text(name);

        let content = '';
        if (imgExts.includes(ext)) {
            content = `<img src="${url}" class="doc-img-preview img-fluid" alt="${name}"
                            style="max-width:100%; max-height:500px; border-radius:6px; display:block; margin:0 auto;">`;
        } else {
            // PDF / DOC — iframe embed
            content = `<iframe src="${url}" style="width:100%; height:500px; border:none; border-radius:6px; display:block;"></iframe>`;
        }

        $('#docModalBody').html(content);
        const modal = new bootstrap.Modal(document.getElementById('docViewModal'));
        modal.show();
    });

    // Clear modal body on close (free memory / stop PDF load)
    $('#docViewModal').on('hidden.bs.modal', function () {
        $('#docModalBody').html('');
    });

    // =====================================================
	// Remove Resume
	// =====================================================
	$(document).on('click', '.remove_resume_btn', function (e) {
		e.stopPropagation();
		const hasSaved = $('#existing_resume').val();
		if (hasSaved) {
			Swal.fire({
				title: 'Remove Resume?',
				text : 'This will permanently delete your resume.',
				icon : 'warning',
				showCancelButton  : true,
				confirmButtonColor: '#d33',
				cancelButtonColor : '#aaa',
				confirmButtonText : 'Yes, remove it!'
			}).then((result) => {
				if (result.isConfirmed) {
					showLoader();
					$.ajax({
						url    : "{{ route('profile.remove-document') }}",
						type   : "POST",
						data   : { _token: "{{ csrf_token() }}", type: "resume" },
						success: function (response) {
							hideLoader();
							if (response.status) {
								showToaster('success', response.message);
								$('#existing_resume').val('');
								renderEmptyDocCard('#resumeCard', 'Resume', 'PDF, DOC, DOCX', '#resume_file_input', 'pdf');
							} else {
								showToaster('error', response.message);
							}
						},
						error: function () { hideLoader(); showToaster('error', 'Something went wrong!'); }
					});
				}
			});
		} else {
			$('#resume_file_input').val('');
			renderEmptyDocCard('#resumeCard', 'Resume', 'PDF, DOC, DOCX', '#resume_file_input', 'pdf');
		}
	});

	// =====================================================
	// Remove Certificate
	// =====================================================
	$(document).on('click', '.remove_certificate_btn', function (e) {
		e.stopPropagation();
		const hasSaved = $('#existing_certificate').val();
		if (hasSaved) {
			Swal.fire({
				title: 'Remove Certificate?',
				text : 'This will permanently delete your certificate.',
				icon : 'warning',
				showCancelButton  : true,
				confirmButtonColor: '#d33',
				cancelButtonColor : '#aaa',
				confirmButtonText : 'Yes, remove it!'
			}).then((result) => {
				if (result.isConfirmed) {
					showLoader();
					$.ajax({
						url    : "{{ route('profile.remove-document') }}",
						type   : "POST",
						data   : { _token: "{{ csrf_token() }}", type: "certificate" },
						success: function (response) {
							hideLoader();
							if (response.status) {
								showToaster('success', response.message);
								$('#existing_certificate').val('');
								renderEmptyDocCard('#certificateCard', 'Certificate', 'JPG, PNG, PDF', '#certificate_file_input', 'img');
							} else {
								showToaster('error', response.message);
							}
						},
						error: function () { hideLoader(); showToaster('error', 'Something went wrong!'); }
					});
				}
			});
		} else {
			$('#certificate_file_input').val('');
			renderEmptyDocCard('#certificateCard', 'Certificate', 'JPG, PNG, PDF', '#certificate_file_input', 'img');
		}
	});

    // Helper — render empty card
    function renderEmptyDocCard(cardSelector, label, hint, inputSelector, iconType) {
        const pdfIcon = `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#fee2e2"/><path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><path d="M14 2v5h5" stroke="#ef4444" stroke-width="1.5" fill="none"/><text x="4" y="19" font-size="5" fill="#ef4444" font-weight="700">PDF</text></svg>`;
        const imgIcon = `<svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="#d1fae5"/><path d="M21 19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14z" stroke="#059669" stroke-width="1.5" fill="none"/><circle cx="8.5" cy="8.5" r="1.5" fill="#059669"/><path d="M21 15l-5-5L5 21" stroke="#059669" stroke-width="1.5" fill="none"/></svg>`;
        const icon = iconType === 'img' ? imgIcon : pdfIcon;

        $(cardSelector).removeClass('has-file').addClass('doc-upload-trigger').html(`
            <span class="doc-icon">${icon}</span>
            <div class="doc-label" style="color:#6b7280;">${label}</div>
            <div class="doc-hint">${hint}</div>
            <div class="doc-actions">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="$('${inputSelector}').click()">
                    <i class="fas fa-upload me-1"></i> Upload
                </button>
            </div>
        `);
    }

    // =====================================================
    // Toggle Password Dropdown
    // =====================================================
    $('#togglePasswordFields').on('click', function () {
        const $dd = $('#passwordDropdown'), $ch = $('#passwordChevron');
        if ($dd.is(':visible')) {
            $dd.slideUp(200); $ch.removeClass('fa-chevron-up').addClass('fa-chevron-down'); clearPasswordFields();
        } else {
            $dd.slideDown(200, function () { $('#old_password').focus(); });
            $ch.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        }
    });
    $('#cancelPasswordBtn').on('click', function () {
        $('#passwordDropdown').slideUp(200);
        $('#passwordChevron').removeClass('fa-chevron-up').addClass('fa-chevron-down');
        clearPasswordFields();
    });

    // Eye Toggle
    $(document).on('mousedown', '.toggle-password', function (e) {
        e.preventDefault(); e.stopPropagation();
        const $input = $('#' + $(this).attr('data-target'));
        const $icon  = $(this).find('i');
        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text'); $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password'); $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // =====================================================
    // UPDATE PROFILE — Submit
    // =====================================================
    $('.update_profile_btn').on('click', function () {
        if ($('#passwordDropdown').is(':visible')) {
            const op = $('#old_password').val().trim();
            const np = $('#new_password').val().trim();
            const cp = $('#new_password_confirmation').val().trim();
            if (!op) $('.old_password_error').text('Old password is required.');
            if (!np) $('.new_password_error').text('New password is required.');
            if (!cp) $('.new_password_confirmation_error').text('Please confirm your new password.');
            if (!op || !np || !cp) return;
            if (np.length < 8) { $('.new_password_error').text('New password must be at least 8 characters.'); return; }
            if (np !== cp)     { $('.new_password_confirmation_error').text('Passwords do not match.'); return; }
        } else {
            $('#old_password, #new_password, #new_password_confirmation').val('');
        }

        showLoader();
        $('.error-text').text('');
        const formData = new FormData(document.querySelector('.update_profile_form'));

        $.ajax({
            url: "{{ route('profile.update') }}", type: "POST",
            data: formData, processData: false, contentType: false,
            beforeSend: function () { $('.update_profile_btn').text('Please wait...').prop('disabled', true); },
            success: function (response) {
                hideLoader();
                if (response.status) {
                    showToaster('success', response.message);
                    if (response.data && response.data.image) {
                        $('#profileImage').attr('src', "{{ asset('assets/images/profile_images/') }}/" + response.data.image);
                        $('#existing_image').val(response.data.image);
                        if ($('.remove_profile_image_btn').length === 0)
                            $('.update_profile_btn').after('<button type="button" class="btn btn-outline-danger remove_profile_image_btn">REMOVE IMAGE</button>');
                    }
                    if (response.data && response.data.name) $('#profileName').text(response.data.name);
                    if (response.data && response.data.highest_education_label) {
                        $('#eduTrigger').val(response.data.highest_education_label);
                        $('#educationValue').val(response.data.highest_education);
                        $('#eduOptions .edu-option').removeClass('selected-option');
                        $('#eduOptions .edu-option[data-value="' + response.data.highest_education + '"]').addClass('selected-option');
                    }
                    if (response.data && response.data.resume)      $('#existing_resume').val(response.data.resume);
                    if (response.data && response.data.certificate) $('#existing_certificate').val(response.data.certificate);

                    $('#passwordDropdown').slideUp(200);
                    $('#passwordChevron').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                    clearPasswordFields();
                    $('#profile_image_input, #resume_file_input, #certificate_file_input').val('');
                } else {
                    showToaster('error', response.message);
                }
            },
            error: function (xhr) {
                hideLoader();
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, val) { $('.' + key + '_error').text(val[0]); });
                    if (errors.old_password || errors.new_password) {
                        $('#passwordDropdown').slideDown(200);
                        $('#passwordChevron').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                    }
                } else { showToaster('error', 'Something went wrong!'); }
            },
            complete: function () { $('.update_profile_btn').text('UPDATE PROFILE').prop('disabled', false); }
        });
    });

    // =====================================================
    // Remove Profile Image
    // =====================================================
    $(document).on('click', '.remove_profile_image_btn', function () {
        Swal.fire({
            title: 'Are you sure?', text: 'You want to remove your profile image!', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#3085d6', cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();
                $.ajax({
                    url : "{{ route('profile.remove-image') }}", type: "POST",
                    data: { _token: "{{ csrf_token() }}", _method: "DELETE" },
                    success: function (response) {
                        hideLoader();
                        if (response.status) {
                            showToaster('success', response.message);
                            $('#profileImage').attr('src', "https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=200&background=random");
                            $('.remove_profile_image_btn').remove();
                            $('#profile_image_input').val('');
                            $('#existing_image').val('');
                        } else { showToaster('error', response.message); }
                    },
                    error: function () { hideLoader(); Swal.fire('Error!', 'Something went wrong.', 'error'); }
                });
            }
        });
    });

    // =====================================================
    // Helper — Clear Password Fields
    // =====================================================
    function clearPasswordFields() {
        $('#old_password, #new_password, #new_password_confirmation').val('').attr('type', 'password');
        $('.old_password_error, .new_password_error, .new_password_confirmation_error').text('');
        $('#passwordDropdown .toggle-password i').removeClass('fa-eye-slash').addClass('fa-eye');
    }

});
</script>

@endsection