@extends('layouts.admin')

@section('title', 'Move Closer to Your Future-Tech Role')
@section('page-title', 'Hiring Steps')
@section('breadcrumb', 'Hiring Steps')

@section('content')

<style>
/* ══════════════════════════════════════════
   PAGE TITLE
══════════════════════════════════════════ */
.steps-page-title {
    font-size: 1.5rem;
    font-weight: 700;
    text-align: center;
    color: #1a1a2e;
    margin-bottom: 50px;
    font-family: Georgia, 'Times New Roman', serif;
}

/* ══════════════════════════════════════════
   STEPS OUTER WRAPPER
══════════════════════════════════════════ */
.steps-outer {
    position: relative;
    width: 100%;
    overflow-x: auto;
    padding-bottom: 10px;
}

/* ── SVG wave sits behind everything ── */
.steps-svg-wave {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100px;
    pointer-events: none;
    z-index: 0;
}

/* ── Flex row of steps ── */
.steps-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-around;
    position: relative;
    z-index: 1;
    padding: 10px 20px 0;
    min-width: 600px;
}

/* ══════════════════════════════════════════
   SINGLE STEP
══════════════════════════════════════════ */
.step-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    flex: 1;
    max-width: 160px;
    padding: 0 4px;
}

/* ── Circle ── */
.step-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #f5f6fa;
    border: 1.5px solid #d0d5dd;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    margin-bottom: 12px;
    flex-shrink: 0;
}

.step-circle svg {
    width: 40px;
    height: 40px;
}

/* ── "Step 1" label ── */
.step-label {
    font-size: 0.85rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 8px;
}

/* ── Dynamic description text ── */
.step-desc {
    font-size: 0.8rem;
    color: #555;
    line-height: 1.55;
    max-width: 140px;
}

/* ══════════════════════════════════════════
   NO DATA
══════════════════════════════════════════ */
.no-data-state {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}
.no-data-state i { font-size: 48px; margin-bottom: 16px; display: block; }

/* ── Refresh spin ── */
.refresh_steps.fa-spin { animation: fa-spin 1s infinite linear; }

/* ══════════════════════════════════════════
   MODAL
══════════════════════════════════════════ */
.step-modal-item {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 14px 14px 10px;
    margin-bottom: 10px;
    position: relative;
}
.step-modal-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.step-modal-num {
    background: #1a1a2e;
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
.remove-step-btn {
    position: absolute;
    top: 10px; right: 10px;
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    font-size: 14px;
}
.btn-add-step {
    border: 2px dashed #1a1a2e;
    color: #1a1a2e;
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
.btn-add-step:hover { background: #f0f0f0; }
#stepsModal .form-label { font-weight: 600; font-size: 13px; color: #555; }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Move Closer to Your Future-Tech Role</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2 m-4">

                    {{-- Same as Quiz: refresh + plus icons --}}
                    <i class="fas fa-sync refresh_steps cursor-pointer" title="Refresh"></i>&nbsp;&nbsp;
                    <i class="fas fa-plus open_steps_modal cursor-pointer" title="Edit Steps"></i>

                    <div id="steps_display" class="mt-4">
                        <div class="no-data-state">
                            <i class="fas fa-shoe-prints"></i>
                            <p>No steps added yet. Click <strong><i class="fas fa-plus"></i></strong> to add steps.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Modal ── --}}
<div class="modal fade" id="stepsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Hiring Steps
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted" style="font-size:13px;">
                    <i class="fas fa-info-circle me-1 text-primary"></i>
                    Step <strong>icons are static</strong> (same as design). Only <strong>Label</strong> &amp; <strong>Description</strong> are editable.
                </p>
                <div id="steps_modal_container"></div>
                <button type="button" class="btn-add-step" id="add_step_btn">
                    <i class="fas fa-plus me-1"></i> Add Step
                </button>
                <small class="text-danger d-block mt-2" id="steps_modal_error"></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="save_steps_btn">
                    <i class="fas fa-save me-1"></i> Save Steps
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function ($) {
    $(document).ready(function () {

        var stepsModal  = new bootstrap.Modal(document.getElementById('stepsModal'));
        var currentSteps = [];

        /* ══════════════════════════════════
           STATIC SVG ICONS — exactly image
        ══════════════════════════════════ */
        var ICONS = [
            /* 0 – clipboard checklist */
            `<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="12" y="8" width="24" height="32" rx="2" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <rect x="18" y="4" width="12" height="7" rx="2" fill="#3a5fa0"/>
                <line x1="17" y1="20" x2="31" y2="20" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="17" y1="26" x2="31" y2="26" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="17" y1="32" x2="26" y2="32" stroke="#3a5fa0" stroke-width="1.8"/>
                <polyline points="17,15 19.5,18 23,13" stroke="#3a5fa0" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>`,

            /* 1 – clipboard with ticks */
            `<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="12" y="8" width="24" height="32" rx="2" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <rect x="18" y="4" width="12" height="7" rx="2" fill="#3a5fa0"/>
                <polyline points="15,18 18,21 23,15" stroke="#3a5fa0" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="15,26 18,29 23,23" stroke="#3a5fa0" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="26" y1="18" x2="33" y2="18" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="26" y1="26" x2="33" y2="26" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="15" y1="34" x2="33" y2="34" stroke="#3a5fa0" stroke-width="1.8"/>
            </svg>`,

            /* 2 – briefcase */
            `<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="8" y="18" width="32" height="22" rx="2" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <path d="M18 18v-5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v5" stroke="#3a5fa0" stroke-width="2"/>
                <line x1="8" y1="28" x2="40" y2="28" stroke="#3a5fa0" stroke-width="1.8"/>
                <rect x="20" y="25" width="8" height="5" rx="1" fill="#3a5fa0"/>
            </svg>`,

            /* 3 – buildings */
            `<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="6"  y="14" width="18" height="28" rx="1" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <rect x="24" y="22" width="18" height="20" rx="1" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <rect x="10" y="19" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="17" y="19" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="10" y="27" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="17" y="27" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="28" y="27" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="35" y="27" width="4" height="4" rx="0.5" fill="#3a5fa0"/>
                <rect x="16" y="33" width="6" height="9"  rx="0.5" fill="#3a5fa0"/>
                <line x1="5"  y1="42" x2="43" y2="42" stroke="#3a5fa0" stroke-width="1.8"/>
            </svg>`,

            /* 4 – doc + gear */
            `<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="6" y="8" width="22" height="30" rx="2" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <line x1="11" y1="16" x2="23" y2="16" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="11" y1="22" x2="23" y2="22" stroke="#3a5fa0" stroke-width="1.8"/>
                <line x1="11" y1="28" x2="19" y2="28" stroke="#3a5fa0" stroke-width="1.8"/>
                <circle cx="35" cy="34" r="9" fill="#eef2f9" stroke="#3a5fa0" stroke-width="2"/>
                <circle cx="35" cy="34" r="3"  fill="#3a5fa0"/>
                <line x1="35" y1="25" x2="35" y2="28" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
                <line x1="35" y1="40" x2="35" y2="43" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
                <line x1="26" y1="34" x2="29" y2="34" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
                <line x1="41" y1="34" x2="44" y2="34" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
                <line x1="28.5" y1="27.5" x2="30.6" y2="29.6" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
                <line x1="39.4" y1="38.4" x2="41.5" y2="40.5" stroke="#3a5fa0" stroke-width="2" stroke-linecap="round"/>
            </svg>`,
        ];

        function getIcon(i) {
            return ICONS[i] !== undefined ? ICONS[i] : ICONS[ICONS.length - 1];
        }

        /* ══════════════ LOAD ══════════════ */
        loadSteps();

        $(document).on('click', '.refresh_steps', function () { loadSteps(); });

        $(document).on('click', '.open_steps_modal', function () {
            resetModal();
            if (currentSteps.length > 0) {
                currentSteps.forEach(function (s, i) {
                    addStepModal(i + 1, s.step_label, s.step_text);
                });
            } else {
                addStepModal(1, 'Step 1', '');
            }
            checkMaxSteps();
            stepsModal.show();
        });

        function loadSteps() {
            showLoader();
            $('.refresh_steps').addClass('fa-spin');

            $.get("{{ route('steps.get') }}", function (res) {
                hideLoader();
                $('.refresh_steps').removeClass('fa-spin');

                if (res.status && res.steps && res.steps.length > 0) {
                    currentSteps = res.steps;
                    renderSteps(currentSteps);
                } else {
                    currentSteps = [];
                    renderNoSteps();
                }
            }).fail(function () {
                hideLoader();
                $('.refresh_steps').removeClass('fa-spin');
                renderNoSteps();
            });
        }

        /* ══════════════════════════════════
           RENDER — exactly like the image
        ══════════════════════════════════ */
        function renderSteps(steps) {

            /* Build step columns */
            var cols = '';
            steps.forEach(function (step, i) {
                cols += `
                <div class="step-col" id="stepcol_${i}">
                    <div class="step-circle">${getIcon(i)}</div>
                    <div class="step-label">${step.step_label}</div>
                    <div class="step-desc">${step.step_text}</div>
                </div>`;
            });

            var html = `
                <h2 class="steps-page-title">Move closer to your future-tech role</h2>
                <div class="steps-outer" id="steps_outer">
                    <svg class="steps-svg-wave" id="steps_svg_wave">
                        <path id="wave_path" fill="none"
                              stroke="#3a5fa0" stroke-width="2"
                              stroke-dasharray="7 5"
                              stroke-linecap="round"/>
                    </svg>
                    <div class="steps-row" id="steps_row">
                        ${cols}
                    </div>
                </div>`;

            $('#steps_display').html(html);

            /* Draw wave after DOM is painted */
            setTimeout(drawWave, 80);
        }

        /* ── Draw the dashed wave through circle centres ── */
        function drawWave() {
            var $outer = $('#steps_outer');
            var $row   = $('#steps_row');
            if (!$outer.length || !$row.length) return;

            var outerTop  = $outer.offset().top;
            var outerLeft = $outer.offset().left;

            var points = [];
            $row.find('.step-col').each(function () {
                var $c  = $(this).find('.step-circle');
                var cx  = $(this).offset().left - outerLeft + $(this).outerWidth() / 2;
                var cy  = $(this).offset().top  - outerTop  + $c.outerHeight() / 2;
                points.push({ x: cx, y: cy });
            });

            if (points.length < 2) return;

            /* Smooth cubic bezier wave — alternates up / down */
            var d = `M ${points[0].x} ${points[0].y}`;
            for (var i = 0; i < points.length - 1; i++) {
                var p1  = points[i];
                var p2  = points[i + 1];
                var mx  = (p1.x + p2.x) / 2;
                var amp = 28; /* wave amplitude — same as image */
                var dir = (i % 2 === 0) ? -1 : 1;
                d += ` C ${mx} ${p1.y + dir * amp}, ${mx} ${p2.y + dir * amp}, ${p2.x} ${p2.y}`;
            }

            /* Resize SVG to fit outer div */
            var svgH = $outer.outerHeight();
            $('#steps_svg_wave')
                .attr('viewBox', `0 0 ${$outer.outerWidth()} ${svgH}`)
                .height(svgH);

            $('#wave_path').attr('d', d);
        }

        $(window).on('resize', function () { drawWave(); });

        function renderNoSteps() {
            $('#steps_display').html(`
                <div class="no-data-state">
                    <i class="fas fa-shoe-prints"></i>
                    <p>No steps added yet. Click <strong><i class="fas fa-plus"></i></strong> to add steps.</p>
                </div>`);
        }

        /* ══════════════════════════════════
           MODAL helpers
        ══════════════════════════════════ */
        function addStepModal(order, label, text) {
            var n   = $('#steps_modal_container .step-modal-item').length + 1;
            var lbl = label || ('Step ' + n);
            var txt = text  || '';

            $('#steps_modal_container').append(`
                <div class="step-modal-item" data-order="${n}">
                    <div class="step-modal-header">
                        <div class="step-modal-num">${n}</div>
                        <input type="text" class="form-control step-label-input"
                               placeholder="e.g. Step 1" value="${lbl}">
                    </div>
                    <label class="form-label mt-1">Step Description</label>
                    <textarea class="form-control step-text-input" rows="2"
                              placeholder="What happens in this step...">${txt}</textarea>
                    <button class="remove-step-btn" title="Remove"><i class="fas fa-times"></i></button>
                </div>`);

            reNumber();
        }

        function reNumber() {
            $('#steps_modal_container .step-modal-item').each(function (i) {
                $(this).attr('data-order', i + 1)
                       .find('.step-modal-num').text(i + 1);
            });
        }

        var MAX_STEPS = 5;

        $('#add_step_btn').on('click', function () {
            var current = $('#steps_modal_container .step-modal-item').length;
            if (current >= MAX_STEPS) {
                $('#steps_modal_error').text('Maximum ' + MAX_STEPS + ' steps allowed.');
                return;
            }
            $('#steps_modal_error').text('');
            var n = current + 1;
            addStepModal(n, 'Step ' + n, '');
            checkMaxSteps();
        });

        $(document).on('click', '.remove-step-btn', function () {
            $(this).closest('.step-modal-item').remove();
            reNumber();
            $('#steps_modal_error').text('');
            checkMaxSteps();
        });

        function checkMaxSteps() {
            var current = $('#steps_modal_container .step-modal-item').length;
            if (current >= MAX_STEPS) {
                $('#add_step_btn').prop('disabled', true)
                    .css({ opacity: '0.4', cursor: 'not-allowed' })
                    .html('<i class="fas fa-ban me-1"></i> Max ' + MAX_STEPS + ' Steps Reached');
            } else {
                $('#add_step_btn').prop('disabled', false)
                    .css({ opacity: '1', cursor: 'pointer' })
                    .html('<i class="fas fa-plus me-1"></i> Add Step');
            }
        }

        /* ── Save ── */
        $('#save_steps_btn').on('click', function () {
            $('#steps_modal_error').text('');

            var steps = [];
            var valid = true;

            $('#steps_modal_container .step-modal-item').each(function () {
                var lbl = $(this).find('.step-label-input').val().trim();
                var txt = $(this).find('.step-text-input').val().trim();
                var ord = parseInt($(this).attr('data-order'));
                if (!lbl || !txt) { valid = false; return false; }
                steps.push({ step_order: ord, step_label: lbl, step_text: txt });
            });

            if (!valid) { $('#steps_modal_error').text('Please fill in all labels and descriptions.'); return; }
            if (!steps.length) { $('#steps_modal_error').text('Add at least one step.'); return; }

            showLoader();
            $('#save_steps_btn').text('Saving...').prop('disabled', true);

            $.ajax({
                url  : "{{ route('steps.save') }}",
                type : 'POST',
                data : { _token: "{{ csrf_token() }}", steps: steps },
                success : function (res) {
                    hideLoader();
                    if (res.status) {
                        showToaster('success', res.message);
                        stepsModal.hide();
                        loadSteps();
                    } else {
                        showToaster('error', res.message);
                    }
                },
                error : function (xhr) {
                    hideLoader();
                    if (xhr.status === 422) {
                        var msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join(' ');
                        $('#steps_modal_error').text(msg);
                    } else {
                        showToaster('error', 'Something went wrong!');
                    }
                },
                complete: function () {
                    $('#save_steps_btn').text('Save Steps').prop('disabled', false);
                }
            });
        });

        function resetModal() {
            $('#add_step_btn').prop('disabled', false).css({ opacity: '1', cursor: 'pointer' }).html('<i class="fas fa-plus me-1"></i> Add Step');
            $('#steps_modal_container').empty();
            $('#steps_modal_error').text('');
        }

    });
})(jQuery);
</script>

@endsection