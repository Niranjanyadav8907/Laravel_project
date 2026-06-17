@extends('layouts.admin')

@section('title', 'Hiring Process & Eligibility')
@section('page-title', 'Hiring Process & Eligibility')
@section('breadcrumb', 'Eligibility')

@section('content')

<style>
/* ── Display Text Styles ── */
.eligibility-main-title {
    font-size: 1.6rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 24px;
    color: #1a1a2e;
}
.eligibility-block { margin-bottom: 18px; }
.eligibility-block h5 {
    font-weight: 700;
    font-size: 0.95rem;
    margin-bottom: 6px;
    color: #1a1a2e;
}
.eligibility-block p,
.eligibility-block li {
    font-size: 0.9rem;
    color: #444;
    line-height: 1.7;
}
.eligibility-block ul { padding-left: 20px; }
.e-stage-title { font-weight: 700; }
.note-box {
    background: #f8f9fa;
    border-left: 4px solid #e91e8c;
    padding: 10px 16px;
    border-radius: 4px;
    font-size: 0.88rem;
    color: #333;
    margin-top: 14px;
}
.note-box a { color: #e91e8c; font-weight: 600; }

/* ── No data state ── */
.no-data-state {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}
.no-data-state i { font-size: 48px; margin-bottom: 16px; display: block; }

/* ── Modal ── */
#eligibilityModal .form-label { font-weight: 600; font-size: 13px; color: #555; }
#eligibilityModal textarea { resize: vertical; min-height: 80px; }
.tech-stack-textarea { font-family: monospace; font-size: 12px; }

/* ── Stage items ── */
.stage-item {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 14px;
    margin-bottom: 10px;
    position: relative;
}
.stage-item .stage-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.stage-item .stage-number {
    background: #e91e8c;
    color: #fff;
    width: 26px; height: 26px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
}
.remove-stage {
    position: absolute;
    top: 10px; right: 10px;
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    font-size: 14px;
}
.btn-add-stage {
    border: 2px dashed #e91e8c;
    color: #e91e8c;
    background: none;
    border-radius: 6px;
    padding: 6px 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    width: 100%;
    margin-top: 4px;
}
.btn-add-stage:hover { background: #fff5fb; }

/* ── Refresh spin ── */
.refresh_eligibility.fa-spin {
    animation: fa-spin 1s infinite linear;
}
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Hiring Process & Eligibility</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2 m-4">

                    {{-- ✅ Same as Quiz page: refresh + plus icons --}}
                    <i class="fas fa-sync refresh_eligibility cursor-pointer" title="Refresh"></i>&nbsp;&nbsp;
                    <i class="fas fa-plus open_eligibility_modal cursor-pointer" title="Add / Edit Content"></i>

                    {{-- ✅ Content directly here — no extra wrapper card --}}
                    <div id="eligibility_display" class="mt-3">
                        <div class="no-data-state">
                            <i class="fas fa-file-alt"></i>
                            <p>No content added yet. Click <strong><i class="fas fa-plus"></i></strong> to add hiring process details.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Modal ── --}}
<div class="modal fade" id="eligibilityModal" tabindex="-1" aria-labelledby="eligibilityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eligibilityModalLabel">
                    <i class="fas fa-edit me-2"></i> Add / Edit Hiring Process & Eligibility
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="eligibility_form">
                    @csrf
                    <input type="hidden" id="eligibility_id" name="eligibility_id" value="">

                    {{-- Section 1 --}}
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>Eligibility Criteria
                        </h6>
                        <div class="mb-3">
                            <label class="form-label">Experience Requirement</label>
                            <input type="text" class="form-control" name="experience" id="experience"
                                placeholder="e.g. 2 to 4 years of full-time IT work experience.">
                            <small class="text-danger error-text experience_error"></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Education Requirement</label>
                            <input type="text" class="form-control" name="education" id="education"
                                placeholder="e.g. Full-time Graduate or Postgraduate Degree recognized by AICTE or UGC.">
                            <small class="text-danger error-text education_error"></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Education Note <small class="text-muted">(disclaimer)</small></label>
                            <input type="text" class="form-control" name="education_note" id="education_note"
                                placeholder="e.g. *These degrees must be obtained from a university campus...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Technology Stacks <small class="text-muted">(comma separated)</small></label>
                            <textarea class="form-control tech-stack-textarea" name="tech_stacks" id="tech_stacks" rows="3"
                                placeholder="Java, Embedded C, C++, SQL, .NET, Python, AngularJS, ReactJS, Node.js, ..."></textarea>
                            <small class="text-danger error-text tech_stacks_error"></small>
                        </div>
                    </div>

                    <hr>

                    {{-- Section 2 --}}
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fas fa-tasks text-primary me-2"></i>Assessment Format Stages
                        </h6>
                        <div id="stages_container"></div>
                        <button type="button" class="btn-add-stage" id="add_stage_btn">
                            <i class="fas fa-plus me-1"></i> Add Stage
                        </button>
                        <small class="text-danger error-text stages_error d-block mt-1"></small>
                    </div>

                    <hr>

                    {{-- Section 3 --}}
                    <div class="mb-3">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fas fa-info-circle text-warning me-2"></i>Please Note
                        </h6>
                        <div class="mb-3">
                            <label class="form-label">Note Text</label>
                            <textarea class="form-control" name="note_text" id="note_text" rows="2"
                                placeholder="e.g. It is mandatory to create your profile on the TCS iBegin Portal..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Portal Link Text <small class="text-muted">(anchor text)</small></label>
                            <input type="text" class="form-control" name="portal_link_text" id="portal_link_text"
                                placeholder="e.g. TCS iBegin Portal">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Portal URL</label>
                            <input type="url" class="form-control" name="portal_url" id="portal_url"
                                placeholder="https://ibegin.tcs.com">
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="save_eligibility_btn">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function ($) {
    $(document).ready(function () {

        var eligibilityModal = new bootstrap.Modal(document.getElementById('eligibilityModal'));
        var currentData = null;

        loadEligibility();

        $(document).on('click', '.refresh_eligibility', function () {
            loadEligibility();
        });

        $(document).on('click', '.open_eligibility_modal', function () {
            resetModal();
            if (currentData) {
                populateModal(currentData);
            } else {
                addStage();
            }
            eligibilityModal.show();
        });

        function loadEligibility() {
            showLoader();
            $('.refresh_eligibility').addClass('fa-spin');

            $.get("{{ route('eligibility.get') }}", function (response) {
                hideLoader();
                $('.refresh_eligibility').removeClass('fa-spin');

                if (response.status && response.data) {
                    currentData = response.data;
                    renderDisplay(currentData);
                } else {
                    currentData = null;
                    renderNoData();
                }
            }).fail(function () {
                hideLoader();
                $('.refresh_eligibility').removeClass('fa-spin');
                renderNoData();
            });
        }

        function renderDisplay(data) {
            var stages = [];
            try { stages = JSON.parse(data.stages); } catch(e) { stages = []; }

            var techStacks = data.tech_stacks
                ? data.tech_stacks.split(',').map(s => `<strong>${s.trim()}</strong>`).join(', ')
                : '';

            var stagesHtml = '';
            stages.forEach(function (stage) {
                stagesHtml += `
                    <li class="mb-2">
                        <span class="e-stage-title">${stage.title}:</span>
                        ${stage.description}
                    </li>`;
            });

            var noteHtml = '';
            if (data.note_text) {
                var noteContent = data.note_text;
                if (data.portal_link_text && data.portal_url) {
                    noteContent = noteContent.replace(
                        data.portal_link_text,
                        `<a href="${data.portal_url}" target="_blank">${data.portal_link_text}</a>`
                    );
                }
                noteHtml = `<div class="note-box"><strong>Please Note:</strong><br>${noteContent}</div>`;
            }

            var html = `
                <h2 class="eligibility-main-title">Hiring process and eligibility</h2>

                <div class="eligibility-block">
                    <h5>Eligibility Criteria</h5>
                    <ul>
                        ${data.experience ? `<li>${data.experience}</li>` : ''}
                        ${data.education  ? `<li>${data.education}</li>`  : ''}
                    </ul>
                    ${data.education_note ? `<p class="text-muted" style="font-size:0.85rem;">${data.education_note}</p>` : ''}
                    ${techStacks ? `<p class="mt-2">Applicants must have hands-on experience in one or more of the following technology stacks: ${techStacks}</p>` : ''}
                </div>

                ${stages.length > 0 ? `
                <div class="eligibility-block">
                    <h5>Assessment Format</h5>
                    <ul>${stagesHtml}</ul>
                </div>` : ''}

                ${noteHtml}`;

            $('#eligibility_display').html(html);
        }

        function renderNoData() {
            $('#eligibility_display').html(`
                <div class="no-data-state">
                    <i class="fas fa-file-alt"></i>
                    <p>No content added yet. Click <strong><i class="fas fa-plus"></i></strong> to add hiring process details.</p>
                </div>`);
        }

        function populateModal(data) {
            $('#eligibility_id').val(data.id ?? '');
            $('#experience').val(data.experience ?? '');
            $('#education').val(data.education ?? '');
            $('#education_note').val(data.education_note ?? '');
            $('#tech_stacks').val(data.tech_stacks ?? '');
            $('#note_text').val(data.note_text ?? '');
            $('#portal_link_text').val(data.portal_link_text ?? '');
            $('#portal_url').val(data.portal_url ?? '');

            var stages = [];
            try { stages = JSON.parse(data.stages); } catch(e) {}

            if (stages.length > 0) {
                stages.forEach(function (s) { addStage(s.title, s.description); });
            } else {
                addStage();
            }
        }

        function addStage(title, description) {
            var count    = $('#stages_container .stage-item').length + 1;
            var titleVal = title       || '';
            var descVal  = description || '';

            var html = `
                <div class="stage-item">
                    <div class="stage-header">
                        <div class="stage-number">${count}</div>
                        <input type="text" class="form-control stage-title-input"
                            placeholder="Stage title e.g. Stage 1 / Final Discussion"
                            value="${titleVal}">
                    </div>
                    <textarea class="form-control stage-desc-input" rows="2"
                        placeholder="Stage description...">${descVal}</textarea>
                    <button class="remove-stage" title="Remove stage"><i class="fas fa-times"></i></button>
                </div>`;

            $('#stages_container').append(html);
            reNumberStages();
        }

        function reNumberStages() {
            $('#stages_container .stage-item').each(function (i) {
                $(this).find('.stage-number').text(i + 1);
            });
        }

        $('#add_stage_btn').on('click', function () { addStage(); });

        $(document).on('click', '.remove-stage', function () {
            $(this).closest('.stage-item').remove();
            reNumberStages();
        });

        $('#save_eligibility_btn').on('click', function () {
            $('.error-text').text('');

            var stages = [];
            $('#stages_container .stage-item').each(function () {
                var t = $(this).find('.stage-title-input').val().trim();
                var d = $(this).find('.stage-desc-input').val().trim();
                if (t || d) stages.push({ title: t, description: d });
            });

            var payload = {
                _token           : "{{ csrf_token() }}",
                eligibility_id   : $('#eligibility_id').val(),
                experience       : $('#experience').val(),
                education        : $('#education').val(),
                education_note   : $('#education_note').val(),
                tech_stacks      : $('#tech_stacks').val(),
                stages           : JSON.stringify(stages),
                note_text        : $('#note_text').val(),
                portal_link_text : $('#portal_link_text').val(),
                portal_url       : $('#portal_url').val(),
            };

            showLoader();
            $('#save_eligibility_btn').text('Saving...').prop('disabled', true);

            $.ajax({
                url     : "{{ route('eligibility.save') }}",
                type    : 'POST',
                data    : payload,
                success : function (response) {
                    hideLoader();
                    if (response.status) {
                        showToaster('success', response.message);
                        eligibilityModal.hide();
                        loadEligibility();
                    } else {
                        showToaster('error', response.message);
                    }
                },
                error   : function (xhr) {
                    hideLoader();
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, val) {
                            $('.' + key + '_error').text(val[0]);
                        });
                    } else {
                        showToaster('error', 'Something went wrong!');
                    }
                },
                complete: function () {
                    $('#save_eligibility_btn').text('Save Changes').prop('disabled', false);
                }
            });
        });

        function resetModal() {
            $('#eligibility_form')[0].reset();
            $('#eligibility_id').val('');
            $('#stages_container').empty();
            $('.error-text').text('');
        }

    });
})(jQuery);
</script>

@endsection