@extends('layouts.user_dashboard')
@section('title', 'My Result')
@section('page-title', 'My Result')
@section('breadcrumb', 'My Result')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>
.slip-wrap { font-family: Arial, sans-serif; background: white; }
.slip-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 0 0 10px 0; border-bottom: 2px solid #2c3e50; margin-bottom: 14px;
}
.slip-logo { font-size: 20px; font-weight: bold; color: #2c3e50; }
.slip-date  { font-size: 13px; color: #555; }
.slip-title {
    text-align: center; font-size: 22px; font-weight: bold;
    color: #2c3e50; margin-bottom: 16px; letter-spacing: .5px;
}
.slip-top  { display: flex; justify-content: space-between; margin-bottom: 14px; }
.slip-info { width: 75%; }
.slip-row  { display: flex; margin: 6px 0; font-size: 14px; }
.slip-label { width: 110px; font-weight: bold; color: #333; }
.slip-value { flex: 1; }
.slip-photo {
    width: 120px; height: 140px; border: 1px solid #000;
    object-fit: cover; display: block; background: #eee;
}
.slip-section {
    font-weight: bold; border-bottom: 2px solid #2c3e50;
    padding-bottom: 4px; margin: 16px 0 10px; font-size: 14px;
    color: #2c3e50; text-transform: uppercase; letter-spacing: .4px;
}
.slip-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.slip-table th {
    background: #eee; border: 1px solid #aaa; padding: 7px 9px;
    text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .3px;
}
.slip-table td { border: 1px solid #ccc; padding: 7px 9px; vertical-align: middle; }
.slip-table.dark-head th { background: #2c3e50; color: white; }
.dt-started  { color: green;   font-size: 12px; display: block; }
.dt-finished { color: crimson; font-size: 12px; display: block; }
.slip-note {
    margin-top: 16px; font-size: 13px; color: #555;
    border-top: 1px dashed #ccc; padding-top: 10px;
}
.slip-note ul { padding-left: 18px; margin-top: 6px; }
.slip-print-btn {
    margin-top: 16px; display: block; width: 100%; padding: 10px;
    background: #2563eb; color: white; border: none; cursor: pointer;
    font-size: 14px; font-weight: 600; border-radius: 5px;
    letter-spacing: .4px; transition: background .2s;
}
.slip-print-btn:hover { background: #1d4ed8; }

#custom_search_bar {
    background: linear-gradient(135deg, #fff 0%, #fdf0f8 100%);
    border: 1.5px solid #f0c0dd; border-radius: 10px;
    padding: 16px 20px 12px; margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(233,30,140,.07);
}
#custom_search_bar .search-bar-title {
    font-size: 12px; font-weight: 700; color: #e91e8c;
    text-transform: uppercase; letter-spacing: .6px; margin-bottom: 12px;
    display: flex; align-items: center; gap: 6px;
}
.search-field-wrap { position: relative; margin-bottom: 4px; }
.search-field-wrap label {
    position: absolute; top: -9px; left: 10px; background: #fff;
    padding: 0 5px; font-size: 11px; font-weight: 600;
    color: #e91e8c; letter-spacing: .3px; pointer-events: none;
}
.search-field-wrap input,
.search-field-wrap select {
    width: 100%; border: 1.5px solid #ced4da; border-radius: 6px;
    padding: 9px 12px 9px 36px; font-size: 13px; outline: none;
    transition: border-color .2s, box-shadow .2s; background: #fff; color: #333;
}
.search-field-wrap input:focus,
.search-field-wrap select:focus {
    border-color: #e91e8c; box-shadow: 0 0 0 3px rgba(233,30,140,.1);
}
.search-field-wrap .field-icon {
    position: absolute; left: 11px; top: 50%;
    transform: translateY(-50%); color: #e91e8c; font-size: 13px; pointer-events: none;
}
.search-field-wrap .live-badge {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    font-size: 9px; font-weight: 700; background: #e91e8c; color: #fff;
    padding: 1px 6px; border-radius: 8px; letter-spacing: .4px; text-transform: uppercase;
}
.btn-search-reset {
    background: transparent; border: 1.5px solid #e91e8c; color: #e91e8c;
    font-size: 12px; font-weight: 600; padding: 8px 18px; border-radius: 6px;
    cursor: pointer; letter-spacing: .4px; text-transform: uppercase;
    transition: all .2s; white-space: nowrap;
}
.btn-search-reset:hover { background: #fde8f4; }
#active_filters { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.filter-tag {
    background: #e91e8c; color: #fff; font-size: 11px; font-weight: 600;
    padding: 3px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 5px;
}
.filter-tag .remove-tag { cursor: pointer; font-size: 13px; line-height: 1; opacity: .8; }
.filter-tag .remove-tag:hover { opacity: 1; }
#result_count_badge { font-size: 12px; font-weight: 600; color: #555; margin-top: 8px; display: none; }
#result_count_badge span { color: #e91e8c; }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">My Quiz Result</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2 m-4">

                    <!-- ══ SEARCH BAR ══ -->
                    <div id="custom_search_bar">
                        <div class="search-bar-title">
                            <i class="fas fa-filter"></i> Filter & Search My Results
                        </div>
                        <div class="row g-3 align-items-end">

                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Quiz Name</label>
                                    <i class="fas fa-book field-icon"></i>
                                    <input type="text" id="search_quiz" placeholder="Search by quiz..." autocomplete="off">
                                    <span class="live-badge">Live</span>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Month</label>
                                    <i class="fas fa-calendar-alt field-icon"></i>
                                    <select id="search_month">
                                        <option value="">All Months</option>
                                        <option value="01">January</option>
                                        <option value="02">February</option>
                                        <option value="03">March</option>
                                        <option value="04">April</option>
                                        <option value="05">May</option>
                                        <option value="06">June</option>
                                        <option value="07">July</option>
                                        <option value="08">August</option>
                                        <option value="09">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Year</label>
                                    <i class="fas fa-calendar field-icon"></i>
                                    <select id="search_year">
                                        <option value="">All Years</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Status</label>
                                    <i class="fas fa-check-circle field-icon"></i>
                                    <select id="search_status">
                                        <option value="">All Status</option>
                                        <option value="Qualified">Qualified</option>
                                        <option value="Not Qualified">Not Qualified</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12 d-flex align-items-center gap-3 mt-1">
                                <button class="btn-search-reset" id="reset_search_btn">
                                    <i class="fas fa-times me-1"></i> Clear Filters
                                </button>
                                <div id="result_count_badge">
                                    Showing <span id="result_count_num">0</span> result(s)
                                </div>
                            </div>

                        </div>
                        <div id="active_filters"></div>
                    </div>

                    <div class="table-responsive">
                        <i class="fas fa-sync refresh_result cursor-pointer me-2"
                           style="font-size:1.2rem; color:#555;" title="Refresh"></i>

                        <table class="table resultTable align-items-center mb-0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Quiz</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Category</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Attempts</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Date</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Score</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Points</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2" style="min-width:110px;">Action</th>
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

<!-- MODAL: My Result Slip -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-gradient-dark">
        <h5 class="modal-title text-white" id="resultModalLabel">My Result</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="resultModalBody">
        <div class="text-center py-4"><div class="spinner-border text-dark"></div></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
(function ($) {
    $(document).ready(function () {

        var resultModal = new bootstrap.Modal(document.getElementById('resultModal'));
        var allData     = [];
        var searchTimer = null;

        // ✅ 8 columns — same as thead
        var dtConfig = {
            responsive : true,
            autoWidth  : false,
            columns: [
                { orderable: true  }, // 0 quiz
                { orderable: true  }, // 1 category
                { orderable: true  }, // 2 attempts
                { orderable: true  }, // 3 date
                { orderable: true  }, // 4 score
                { orderable: true  }, // 5 points
                { orderable: true  }, // 6 status
                { orderable: false, searchable: false } // 7 action
            ],
            pageLength: 10,
            order: [[3, 'desc']],
            language: {
                emptyTable:  "No result data available",
                zeroRecords: "No matching records found",
                info:        "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty:   "Showing 0 to 0 of 0 entries",
                paginate: { first:"«", last:"»", next:"›", previous:"‹" }
            }
        };

        var resultTable = $('.resultTable').DataTable(dtConfig);

        getMyResultData();
        $('.refresh_result').on('click', getMyResultData);

        function getMyResultData() {
            showLoader();
            $.ajax({
                url: "{{ route('user.result.data') }}",
                type: "GET",
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function (res) {
                    hideLoader();
                    allData = (res.status && res.data) ? res.data : [];
                    populateYearOptions();
                    renderTable(allData);
                },
                error: function (xhr) {
                    hideLoader();
                    console.error('Failed to load result:', xhr);
                    renderTable([]);
                }
            });
        }

        function populateYearOptions() {
            var years = {};
            $.each(allData, function (i, r) {
                var yr = extractYear(r.started_at);
                if (yr) years[yr] = true;
            });
            $('#search_year').html('<option value="">All Years</option>');
            Object.keys(years).sort(function(a,b){ return b-a; }).forEach(function(yr){
                $('#search_year').append('<option value="' + yr + '">' + yr + '</option>');
            });
        }

        // ✅ FIX: destroy/reinit hataya — row.add() use karo (admin report jaisa)
        function renderTable(data) {

            resultTable.clear();

            if (!data || data.length === 0) {
                resultTable.draw();
                $('#result_count_badge').hide();
                return;
            }

            $.each(data, function (i, r) {
                resultTable.row.add([

                    `<h6 class="mb-0 text-sm">${escHtml(r.quiz_title ?? '-')}</h6>`,

                    `<p class="text-xs text-secondary mb-0">${escHtml(r.category ?? '-')}</p>`,

                    `<span class="badge bg-secondary">${i + 1}</span>`,

                    `<span class="dt-started">
                        <i class="fas fa-play-circle me-1"></i>${r.started_at ?? '-'}
                     </span>
                     <span class="dt-finished">
                        <i class="fas fa-stop-circle me-1"></i>${r.finished_at ?? '-'}
                     </span>`,

                    `<strong>${r.score ?? 0} / ${r.total_questions ?? 0}</strong>`,

                    `<span class="badge bg-dark">${r.score ?? 0}</span>`,

                    `<span class="badge ${r.status === 'Qualified' ? 'bg-success' : 'bg-danger'}">
                        ${escHtml(r.status)}
                     </span>`,

                    `<button class="btn btn-primary btn-sm btn-view-result" data-id="${r.attempt_id}">
                        <i class="fas fa-poll me-1"></i>Result
                     </button>`
                ]);
            });

            resultTable.draw();

            if (data.length < allData.length) {
                $('#result_count_num').text(data.length);
                $('#result_count_badge').show();
            } else {
                $('#result_count_badge').hide();
            }
        }

        // ══ LIVE SEARCH ══
        $('#search_quiz').on('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applySearch, 300);
        });
        $('#search_month, #search_year, #search_status').on('change', applySearch);

        $('#reset_search_btn').on('click', function () {
            $('#search_quiz, #search_month, #search_year, #search_status').val('');
            $('#active_filters').html('');
            $('#result_count_badge').hide();
            renderTable(allData);
        });

        function applySearch() {
            var quiz   = $('#search_quiz').val().trim().toLowerCase();
            var month  = $('#search_month').val();
            var year   = $('#search_year').val();
            var status = $('#search_status').val();

            var filtered = allData.filter(function (r) {
                var matchQuiz   = !quiz   || (r.quiz_title && r.quiz_title.toLowerCase().includes(quiz));
                var matchStatus = !status || (r.status === status);
                var matchMonth  = true, matchYear = true;

                if (month || year) {
                    var dateStr = (r.started_at && r.started_at !== '-') ? r.started_at : '';
                    var parsed  = dateStr ? new Date(dateStr) : null;
                    if (parsed && !isNaN(parsed.getTime())) {
                        if (month) matchMonth = (String(parsed.getMonth()+1).padStart(2,'0') === month);
                        if (year)  matchYear  = (String(parsed.getFullYear()) === year);
                    } else if (dateStr) {
                        var mn = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                        if (month) matchMonth = dateStr.includes(mn[parseInt(month)]);
                        if (year)  matchYear  = dateStr.includes(year);
                    } else {
                        matchMonth = false; matchYear = false;
                    }
                }
                return matchQuiz && matchMonth && matchYear && matchStatus;
            });

            renderTable(filtered);
            renderActiveTags(quiz, month, year, status);
        }

        function renderActiveTags(quiz, month, year, status) {
            var mn  = {'01':'Jan','02':'Feb','03':'Mar','04':'Apr','05':'May','06':'Jun',
                       '07':'Jul','08':'Aug','09':'Sep','10':'Oct','11':'Nov','12':'Dec'};
            var html = '';
            if (quiz)   html += makeTag('Quiz: '   + quiz,   'quiz');
            if (month)  html += makeTag('Month: '  + (mn[month] || month), 'month');
            if (year)   html += makeTag('Year: '   + year,   'year');
            if (status) html += makeTag('Status: ' + status, 'status');
            $('#active_filters').html(html);
        }

        function makeTag(label, field) {
            return `<span class="filter-tag">${label}
                        <span class="remove-tag" data-field="${field}">×</span>
                    </span>`;
        }

        $(document).on('click', '.remove-tag', function () {
            var f = $(this).data('field');
            if (f === 'quiz')   $('#search_quiz').val('');
            if (f === 'month')  $('#search_month').val('');
            if (f === 'year')   $('#search_year').val('');
            if (f === 'status') $('#search_status').val('');
            applySearch();
        });

        // ══ RESULT MODAL ══
        $(document).on('click', '.btn-view-result', function () {
            var attemptId = $(this).data('id');
            $('#resultModalBody').html('<div class="text-center py-4"><div class="spinner-border text-dark"></div></div>');
            resultModal.show();

            $.ajax({
                url: "{{ url('my-result/detail') }}/" + attemptId,
                type: "GET",
                success: function (res) {
                    if (!res.status) {
                        $('#resultModalBody').html('<p class="text-center text-muted p-3">No data found.</p>');
                        return;
                    }

                    var today     = new Date().toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'});
                    var userImg   = res.user_image || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(res.user_name) + '&size=200&background=cccccc&color=333';
                    var statusTxt = res.qualified ? 'Qualified' : 'Not Qualified';
                    var passColor = res.qualified ? '#28a745' : '#dc3545';

                    var attemptsRows = '';
                    $.each(res.attempts, function (i, a) {
                        attemptsRows += `
                        <tr>
                            <td>${i+1}</td>
                            <td>${escHtml(a.quiz_title)}</td>
                            <td>${escHtml(a.category)}</td>
                            <td><strong>${a.score} / ${a.total}</strong></td>
                            <td>${a.date}</td>
                        </tr>`;
                    });

                    var slipHtml = `
                    <div class="slip-wrap p-3">
                        <div class="slip-header">
                            <div class="slip-logo">Assessment Portal</div>
                            <div class="slip-date">Printed On : ${today}</div>
                        </div>
                        <div class="slip-title">Candidate Assessment Result</div>
                        <div class="slip-top">
                            <div class="slip-info">
                                <div class="slip-row">
                                    <div class="slip-label">Name</div>
                                    <div class="slip-value">${escHtml(res.user_name)}</div>
                                </div>
                                <div class="slip-row">
                                    <div class="slip-label">Email</div>
                                    <div class="slip-value">${escHtml(res.user_email)}</div>
                                </div>
                                <div class="slip-row">
                                    <div class="slip-label">Quiz</div>
                                    <div class="slip-value">${escHtml(res.quiz_title)}</div>
                                </div>
                                <div class="slip-row">
                                    <div class="slip-label">Level</div>
                                    <div class="slip-value">${escHtml(res.performance)}</div>
                                </div>
                                <div class="slip-row">
                                    <div class="slip-label">Status</div>
                                    <div class="slip-value" style="color:${passColor}; font-weight:bold;">${statusTxt}</div>
                                </div>
                            </div>
                            <div>
                                <img class="slip-photo" src="${userImg}" alt="My Photo"
                                     onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(res.user_name)}&size=200&background=cccccc&color=333'">
                            </div>
                        </div>
                        <div class="slip-section">Quiz Result Breakdown</div>
                        <table class="slip-table">
                            <thead>
                                <tr><th>#</th><th>Quiz</th><th>Category</th><th>Score</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                ${attemptsRows || '<tr><td colspan="5" class="text-center text-muted">No attempts</td></tr>'}
                            </tbody>
                        </table>
                        <div class="slip-section">Final Result</div>
                        <table class="slip-table">
                            <thead>
                                <tr><th>Total Score</th><th>Percentage</th><th>Result</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>${res.total_obtained} / ${res.total_possible}</td>
                                    <td>${res.percentage}%</td>
                                    <td style="color:${passColor}; font-weight:bold; font-size:16px;">
                                        ${res.qualified ? '✔ PASS' : '✘ FAIL'}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="slip-note">
                            <b>Note :</b>
                            <ul>
                                <li>This is a system generated result slip.</li>
                                <li>Contact administrator for any issue.</li>
                            </ul>
                        </div>
                        <button class="slip-print-btn" id="print_result_btn">
                            <i class="fas fa-print me-2"></i>Print Slip
                        </button>
                    </div>`;

                    $('#resultModalLabel').text('My Result — ' + (res.quiz_title || ''));
                    $('#resultModalBody').html(slipHtml);
                },
                error: function () {
                    $('#resultModalBody').html('<p class="text-center text-danger p-3">Failed to load data.</p>');
                }
            });
        });

        $(document).on('click', '#print_result_btn', function () {
            printSlip($('#resultModalBody').html(), 'My Result');
        });

        function printSlip(htmlContent, title) {
            var win = window.open('', '_blank', 'width=900,height=700');
            win.document.write(`<!DOCTYPE html>
            <html><head><meta charset="UTF-8"><title>${title}</title>
            <style>
              * { box-sizing:border-box; margin:0; padding:0; }
              body { font-family:Arial,sans-serif; background:#fff; padding:24px; color:#333; }
              .slip-print-btn,.spinner-border { display:none !important; }
              .slip-header { display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:2px solid #2c3e50; margin-bottom:14px; }
              .slip-logo { font-size:20px; font-weight:bold; color:#2c3e50; }
              .slip-date { font-size:13px; color:#555; }
              .slip-title { text-align:center; font-size:22px; font-weight:bold; color:#2c3e50; margin-bottom:16px; }
              .slip-top { display:flex; justify-content:space-between; margin-bottom:14px; }
              .slip-info { width:75%; }
              .slip-row { display:flex; margin:6px 0; font-size:14px; }
              .slip-label { width:110px; font-weight:bold; color:#333; }
              .slip-value { flex:1; }
              .slip-photo { width:120px; height:140px; border:1px solid #000; object-fit:cover; display:block; background:#eee; }
              .slip-section { font-weight:bold; border-bottom:2px solid #2c3e50; padding-bottom:4px; margin:16px 0 10px; font-size:14px; color:#2c3e50; text-transform:uppercase; }
              .slip-table { width:100%; border-collapse:collapse; font-size:13px; }
              .slip-table th { background:#eee !important; border:1px solid #aaa; padding:7px 9px; text-align:left; font-size:12px; text-transform:uppercase; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
              .slip-table td { border:1px solid #ccc; padding:7px 9px; vertical-align:middle; }
              .dt-started { color:green; font-size:12px; display:block; }
              .dt-finished { color:crimson; font-size:12px; display:block; }
              .slip-note { margin-top:16px; font-size:13px; color:#555; border-top:1px dashed #ccc; padding-top:10px; }
              .slip-note ul { padding-left:18px; margin-top:6px; }
              @page { margin:15mm; }
              @media print { body { padding:0; } }
            </style></head><body>
            ${htmlContent}
            <script>
              window.onload = function(){
                document.querySelectorAll('.slip-print-btn').forEach(function(b){ b.remove(); });
                setTimeout(function(){ window.print(); window.close(); }, 400);
              };
            <\/script>
            </body></html>`);
            win.document.close();
        }

        function extractYear(dateStr) {
            if (!dateStr || dateStr === '-') return null;
            var m = dateStr.match(/\b(20\d{2})\b/);
            return m ? m[1] : null;
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

    });
})(jQuery);
</script>

@endsection