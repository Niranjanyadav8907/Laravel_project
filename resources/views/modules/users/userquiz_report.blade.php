@extends('layouts.admin')

@section('title', 'Users Quiz Report')
@section('page-title', 'Users Quiz Report')
@section('breadcrumb', 'Users Quiz Report')

@section('content')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>
/* ══════════════════════════════════════
   Slip Styles
══════════════════════════════════════ */
.slip-wrap {
    font-family: Arial, sans-serif;
    background: white;
}
.slip-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 0 10px 0;
    border-bottom: 2px solid #2c3e50;
    margin-bottom: 14px;
}
.slip-logo { font-size: 20px; font-weight: bold; color: #2c3e50; }
.slip-date  { font-size: 13px; color: #555; }
.slip-title {
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 16px;
    letter-spacing: .5px;
}
.slip-top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 14px;
}
.slip-info { width: 75%; }
.slip-row  { display: flex; margin: 6px 0; font-size: 14px; }
.slip-label { width: 110px; font-weight: bold; color: #333; }
.slip-value { flex: 1; }
.slip-photo {
    width: 120px; height: 140px;
    border: 1px solid #000;
    object-fit: cover;
    display: block;
    background: #eee;
}
.slip-section {
    font-weight: bold;
    border-bottom: 2px solid #2c3e50;
    padding-bottom: 4px;
    margin: 16px 0 10px;
    font-size: 14px;
    color: #2c3e50;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.slip-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.slip-table th {
    background: #eee;
    border: 1px solid #aaa;
    padding: 7px 9px;
    text-align: left;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .3px;
}
.slip-table td {
    border: 1px solid #ccc;
    padding: 7px 9px;
    vertical-align: middle;
}
.slip-table.dark-head th {
    background: #2c3e50;
    color: white;
}
.slip-badge {
    background: #28a745;
    color: white;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
    white-space: nowrap;
}
.slip-badge.danger  { background: #dc3545; }
.slip-badge.warning { background: #fd7e14; }
.dt-started  { color: green;   font-size: 12px; display: block; }
.dt-finished { color: crimson; font-size: 12px; display: block; }
.slip-note {
    margin-top: 16px;
    font-size: 13px;
    color: #555;
    border-top: 1px dashed #ccc;
    padding-top: 10px;
}
.slip-note ul { padding-left: 18px; margin-top: 6px; }
.slip-print-btn {
    margin-top: 16px;
    display: block;
    width: 100%;
    padding: 10px;
    background: #2563eb;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    border-radius: 5px;
    letter-spacing: .4px;
    transition: background .2s;
}
.slip-print-btn:hover { background: #1d4ed8; }

/* ── Bulk Delete Bar ── */
#bulk_delete_bar {
    display: none;
    align-items: center;
    gap: 10px;
    background: #fff5fb;
    border: 1.5px solid #f0c0dd;
    border-radius: 6px;
    padding: 7px 14px;
    margin-bottom: 10px;
}
#bulk_delete_bar span { font-size: 13px; font-weight: 600; color: #c0156e; }
#bulk_delete_bar button {
    background: #e91e8c;
    border: none;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 16px;
    border-radius: 5px;
    text-transform: uppercase;
    cursor: pointer;
    letter-spacing: .4px;
}
#bulk_delete_bar button:hover { background: #c4186f; }

/* ── Checkbox ── */
.report-checkbox, #select_all_report {
    width: 16px; height: 16px;
    accent-color: #e91e8c;
    cursor: pointer;
}

/* ══════════════════════════════════════
   Search Bar — premium look
══════════════════════════════════════ */
#custom_search_bar {
    background: linear-gradient(135deg, #fff 0%, #fdf0f8 100%);
    border: 1.5px solid #f0c0dd;
    border-radius: 10px;
    padding: 16px 20px 12px;
    margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(233,30,140,.07);
}
#custom_search_bar .search-bar-title {
    font-size: 12px;
    font-weight: 700;
    color: #e91e8c;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.search-field-wrap {
    position: relative;
    margin-bottom: 4px;
}
.search-field-wrap label {
    position: absolute;
    top: -9px;
    left: 10px;
    background: #fff;
    padding: 0 5px;
    font-size: 11px;
    font-weight: 600;
    color: #e91e8c;
    letter-spacing: .3px;
    pointer-events: none;
}
.search-field-wrap input,
.search-field-wrap select {
    width: 100%;
    border: 1.5px solid #ced4da;
    border-radius: 6px;
    padding: 9px 12px 9px 36px;
    font-size: 13px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    background: #fff;
    color: #333;
}
.search-field-wrap input:focus,
.search-field-wrap select:focus {
    border-color: #e91e8c;
    box-shadow: 0 0 0 3px rgba(233,30,140,.1);
}
.search-field-wrap .field-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #e91e8c;
    font-size: 13px;
    pointer-events: none;
}
/* Live search indicator */
.search-field-wrap .live-badge {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 9px;
    font-weight: 700;
    background: #e91e8c;
    color: #fff;
    padding: 1px 6px;
    border-radius: 8px;
    letter-spacing: .4px;
    text-transform: uppercase;
}
.btn-search-reset {
    background: transparent;
    border: 1.5px solid #e91e8c;
    color: #e91e8c;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 6px;
    cursor: pointer;
    letter-spacing: .4px;
    text-transform: uppercase;
    transition: all .2s;
    white-space: nowrap;
}
.btn-search-reset:hover { background: #fde8f4; }

/* active filter tags */
#active_filters { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; min-height: 0; }
.filter-tag {
    background: #e91e8c;
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px 3px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.filter-tag .remove-tag {
    cursor: pointer;
    font-size: 13px;
    line-height: 1;
    opacity: .8;
}
.filter-tag .remove-tag:hover { opacity: 1; }

/* result count badge */
#result_count_badge {
    font-size: 12px;
    font-weight: 600;
    color: #555;
    margin-top: 8px;
    display: none;
}
#result_count_badge span { color: #e91e8c; }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Users Quiz Report</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2 m-4">

                    <!-- ══ SEARCH BAR ══ -->
                    <div id="custom_search_bar">
                        <div class="search-bar-title">
                            <i class="fas fa-filter"></i> Filter & Search Reports
                        </div>
                        <div class="row g-3 align-items-end">

                            <!-- Name -->
                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Name</label>
                                    <i class="fas fa-user field-icon"></i>
                                    <input type="text" id="search_name" placeholder="Search by name..." autocomplete="off">
                                    <span class="live-badge">Live</span>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-3 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Email</label>
                                    <i class="fas fa-envelope field-icon"></i>
                                    <input type="text" id="search_email" placeholder="Search by email..." autocomplete="off">
                                    <span class="live-badge">Live</span>
                                </div>
                            </div>

                            <!-- Month -->
                            <div class="col-md-2 col-sm-6">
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

                            <!-- Year -->
                            <div class="col-md-2 col-sm-6">
                                <div class="search-field-wrap">
                                    <label>Year</label>
                                    <i class="fas fa-calendar field-icon"></i>
                                    <select id="search_year">
                                        <option value="">All Years</option>
                                        <!-- Dynamically filled by JS -->
                                    </select>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-2 col-sm-6">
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

                            <!-- Reset -->
                            <div class="col-md-12 d-flex align-items-center gap-3 mt-1">
                                <button class="btn-search-reset" id="reset_search_btn">
                                    <i class="fas fa-times me-1"></i> Clear Filters
                                </button>
                                <div id="result_count_badge">
                                    Showing <span id="result_count_num">0</span> result(s)
                                </div>
                            </div>

                        </div>

                        <!-- Active filter tags -->
                        <div id="active_filters"></div>
                    </div>

                    <div class="table-responsive">
                        <i class="fas fa-sync refresh_report cursor-pointer me-2"
                           style="font-size:1.2rem; color:#555;" title="Refresh"></i>

                        <!-- Bulk Delete Bar -->
                        <div id="bulk_delete_bar">
                            <span id="bulk_selected_count">0 selected</span>
                            <button id="bulk_delete_btn">
                                <i class="fas fa-trash me-1"></i> Delete Selected
                            </button>
                        </div>

                        <table class="table reportTable align-items-center mb-0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th style="width:36px; padding-left:12px;">
                                        <input type="checkbox" id="select_all_report" title="Select All">
                                    </th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">User</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Email</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Attempts</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Date</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Total Score</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Points</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2" style="min-width:190px;">Actions</th>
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

<!-- ===================== MODAL: View Result ===================== -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-gradient-dark">
        <h5 class="modal-title text-white" id="resultModalLabel">User Result</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="resultModalBody">
        <div class="text-center py-4"><div class="spinner-border text-dark"></div></div>
      </div>
    </div>
  </div>
</div>

<!-- ===================== MODAL: Quiz History ===================== -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-gradient-info">
        <h5 class="modal-title text-white" id="historyModalLabel">User Quiz History</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="historyModalBody">
        <div class="text-center py-4"><div class="spinner-border text-info"></div></div>
      </div>
    </div>
  </div>
</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
(function ($) {
    $(document).ready(function () {

        var resultModal  = new bootstrap.Modal(document.getElementById('resultModal'));
        var historyModal = new bootstrap.Modal(document.getElementById('historyModal'));

        var allReportData = [];  // full data store
        var searchTimer   = null; // debounce timer

        // ── Populate year dropdown (current year - 4 years back) ──
        var currentYear = new Date().getFullYear();
        for (var y = currentYear; y >= currentYear - 5; y--) {
            $('#search_year').append('<option value="' + y + '">' + y + '</option>');
        }

        // ══════════════════════════════════════════════════════
        // DataTable config  — 9 columns (checkbox + 7 data + actions)
        // ══════════════════════════════════════════════════════
        var dtConfig = {
            responsive: true,
            autoWidth: false,
            columnDefs: [{ width: '36px', targets: 0 }],
            columns: [
                { orderable: false, searchable: false }, // 0 - checkbox
                { orderable: true  },                   // 1 - name
                { orderable: true  },                   // 2 - email
                { orderable: true  },                   // 3 - attempts
                { orderable: true  },                   // 4 - date
                { orderable: true  },                   // 5 - total score
                { orderable: true  },                   // 6 - points
                { orderable: true  },                   // 7 - status
                { orderable: false, searchable: false }  // 8 - actions
            ],
            pageLength: 10,
            order: [[1, 'asc']],
            language: {
                emptyTable: "No report data available",
                zeroRecords: "No matching records found",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                paginate: {
                    first:    "«",
                    last:     "»",
                    next:     "›",
                    previous: "‹"
                }
            }
        };

        var reportTable = $('.reportTable').DataTable(dtConfig);

        getReportData();
        $('.refresh_report').on('click', getReportData);

        // ── Fetch data ──
        function getReportData() {
            showLoader();
            $.ajax({
                url: "{{ route('user.quiz.report.data') }}",
                type: "GET",
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function (response) {
                    hideLoader();
                    allReportData = (response.status && response.data) ? response.data : [];
                    populateYearOptions();
                    renderTable(allReportData);
                },
                error: function (xhr) {
                    hideLoader();
                    console.error('Failed to load report:', xhr);
                    renderTable([]);
                }
            });
        }

        // ── Populate year options from actual data ──
        function populateYearOptions() {
            var years = {};
            $.each(allReportData, function (i, u) {
                var yr = extractYear(u.started_at);
                if (yr) years[yr] = true;
            });
            $('#search_year').html('<option value="">All Years</option>');
            var sortedYears = Object.keys(years).sort(function(a,b){ return b - a; });
            $.each(sortedYears, function(i, yr) {
                $('#search_year').append('<option value="' + yr + '">' + yr + '</option>');
            });
        }

        // ── Render Table ──
        /* function renderTable(data) {
            var rows = '';
            if (!data || data.length === 0) {
                rows = '<tr><td colspan="9" class="text-center text-muted py-3">No records found</td></tr>';
            } else {
                $.each(data, function (i, u) {
                    rows += `
                    <tr>
                        <td style="padding-left:12px;">
                            <input type="checkbox" class="report-checkbox" value="${u.user_id}">
                        </td>
                        <td><h6 class="mb-0 text-sm text-capitalize">${escHtml(u.name ?? '-')}</h6></td>
                        <td><p class="text-xs text-secondary mb-0">${escHtml(u.email ?? '-')}</p></td>
                        <td><span class="badge bg-secondary">${u.quiz_attempts ?? 0}</span></td>
                        <td>
                            <span class="dt-started"><i class="fas fa-play-circle me-1"></i>${u.started_at}</span>
                            <span class="dt-finished"><i class="fas fa-stop-circle me-1"></i>${u.finished_at}</span>
                        </td>
                        <td><strong>${u.total_obtained} / ${u.total_possible}</strong></td>
                        <td><span class="badge bg-dark">${u.total_points ?? 0}</span></td>
                        <td>
                            <span class="badge ${u.status === 'Qualified' ? 'bg-success' : 'bg-danger'}">
                                ${u.status}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-primary btn-sm me-1 btn-view-result" data-id="${u.user_id}">
                                <i class="fas fa-poll me-1"></i>Result
                            </button>
                            <button class="btn btn-info btn-sm btn-view-history" data-id="${u.user_id}">
                                <i class="fas fa-history me-1"></i>History
                            </button>
                        </td>
                    </tr>`;
                });
            }

            reportTable.destroy();
            $('.reportTable tbody').html(rows);
            reportTable = $('.reportTable').DataTable(dtConfig);
            $('#select_all_report').prop('checked', false);
            updateBulkBar();

            // Update result count badge
            if (data && data.length < allReportData.length) {
                $('#result_count_num').text(data.length);
                $('#result_count_badge').show();
            } else {
                $('#result_count_badge').hide();
            }
        } */
		
		
		function renderTable(data) {

				reportTable.clear();

				if (!data || data.length === 0) {

					reportTable.draw();

					$('#result_count_badge').hide();
					$('#select_all_report').prop('checked', false);
					updateBulkBar();

					return;
				}

				$.each(data, function (i, u) {

					reportTable.row.add([
						`
						<input type="checkbox"
							   class="report-checkbox"
							   value="${u.user_id}">
						`,

						`<h6 class="mb-0 text-sm text-capitalize">
							${escHtml(u.name ?? '-')}
						</h6>`,

						`<p class="text-xs text-secondary mb-0">
							${escHtml(u.email ?? '-')}
						</p>`,

						`<span class="badge bg-secondary">
							${u.quiz_attempts ?? 0}
						</span>`,

						`
						<span class="dt-started">
							<i class="fas fa-play-circle me-1"></i>
							${u.started_at}
						</span>

						<span class="dt-finished">
							<i class="fas fa-stop-circle me-1"></i>
							${u.finished_at}
						</span>
						`,

						`<strong>
							${u.total_obtained} / ${u.total_possible}
						</strong>`,

						`<span class="badge bg-dark">
							${u.total_points ?? 0}
						</span>`,

						`
						<span class="badge ${u.status === 'Qualified'
							? 'bg-success'
							: 'bg-danger'}">
							${u.status}
						</span>
						`,

						`
						<button class="btn btn-primary btn-sm me-1 btn-view-result"
								data-id="${u.user_id}">
							<i class="fas fa-poll me-1"></i>Result
						</button>

						<button class="btn btn-info btn-sm btn-view-history"
								data-id="${u.user_id}">
							<i class="fas fa-history me-1"></i>History
						</button>
						`
					]);

				});

				reportTable.draw();

				$('#select_all_report').prop('checked', false);

				updateBulkBar();

				// Result count badge
				if (data.length < allReportData.length) {

					$('#result_count_num').text(data.length);

					$('#result_count_badge').show();

				} else {

					$('#result_count_badge').hide();
				}
			}

        // ══════════════════════════════════════════════════════
        // LIVE SEARCH — keyup with debounce
        // ══════════════════════════════════════════════════════
        $('#search_name, #search_email').on('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applySearch, 300); // 300ms debounce
        });

        // Dropdowns → instant search
        $('#search_month, #search_year, #search_status').on('change', function () {
            applySearch();
        });

        $('#reset_search_btn').on('click', function () {
            $('#search_name').val('');
            $('#search_email').val('');
            $('#search_month').val('');
            $('#search_year').val('');
            $('#search_status').val('');
            $('#active_filters').html('');
            $('#result_count_badge').hide();
            renderTable(allReportData);
        });

        function applySearch() {
            var name   = $('#search_name').val().trim().toLowerCase();
            var email  = $('#search_email').val().trim().toLowerCase();
            var month  = $('#search_month').val();
            var year   = $('#search_year').val();
            var status = $('#search_status').val();

            var filtered = allReportData.filter(function (u) {
                var matchName   = !name   || (u.name  && u.name.toLowerCase().includes(name));
                var matchEmail  = !email  || (u.email && u.email.toLowerCase().includes(email));
                var matchStatus = !status || (u.status === status);

                var matchMonth = true, matchYear = true;
                if (month || year) {
                    var dateStr = (u.started_at && u.started_at !== '-') ? u.started_at : '';
                    var parsed  = dateStr ? new Date(dateStr) : null;
                    if (parsed && !isNaN(parsed.getTime())) {
                        if (month) {
                            matchMonth = (String(parsed.getMonth() + 1).padStart(2,'0') === month);
                        }
                        if (year) {
                            matchYear = (String(parsed.getFullYear()) === year);
                        }
                    } else if (dateStr) {
                        // fallback string match
                        var monthNames = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                        if (month) matchMonth = dateStr.includes(monthNames[parseInt(month)]);
                        if (year)  matchYear  = dateStr.includes(year);
                    } else {
                        matchMonth = false;
                        matchYear  = false;
                    }
                }

                return matchName && matchEmail && matchMonth && matchYear && matchStatus;
            });

            renderTable(filtered);
            renderActiveTags(name, email, month, year, status);
        }

        function renderActiveTags(name, email, month, year, status) {
            var html = '';
            var monthNames = {'01':'Jan','02':'Feb','03':'Mar','04':'Apr','05':'May','06':'Jun',
                              '07':'Jul','08':'Aug','09':'Sep','10':'Oct','11':'Nov','12':'Dec'};
            if (name)   html += makeTag('Name: ' + name,   'name');
            if (email)  html += makeTag('Email: ' + email, 'email');
            if (month)  html += makeTag('Month: ' + (monthNames[month] || month), 'month');
            if (year)   html += makeTag('Year: ' + year,   'year');
            if (status) html += makeTag('Status: ' + status, 'status');
            $('#active_filters').html(html);
        }

        function makeTag(label, field) {
            return `<span class="filter-tag">
                        ${label}
                        <span class="remove-tag" data-field="${field}">×</span>
                    </span>`;
        }

        // Remove individual tag
        $(document).on('click', '.remove-tag', function () {
            var field = $(this).data('field');
            if (field === 'name')   $('#search_name').val('');
            if (field === 'email')  $('#search_email').val('');
            if (field === 'month')  $('#search_month').val('');
            if (field === 'year')   $('#search_year').val('');
            if (field === 'status') $('#search_status').val('');
            applySearch();
        });

        // ══════════════════════════════════════════════════════
        // CHECKBOX / BULK DELETE
        // ══════════════════════════════════════════════════════
        $(document).on('change', '#select_all_report', function () {
            $('.reportTable tbody input.report-checkbox').prop('checked', $(this).is(':checked'));
            updateBulkBar();
        });

        $(document).on('change', '.report-checkbox', function () {
            var total   = $('.reportTable tbody input.report-checkbox').length;
            var checked = $('.reportTable tbody input.report-checkbox:checked').length;
            $('#select_all_report').prop('checked', total > 0 && total === checked);
            updateBulkBar();
        });

        function updateBulkBar() {
            var count = $('.reportTable tbody input.report-checkbox:checked').length;
            if (count > 0) {
                $('#bulk_selected_count').text(count + ' selected');
                $('#bulk_delete_bar').css('display', 'flex');
            } else {
                $('#bulk_delete_bar').css('display', 'none');
            }
        }

        $(document).on('click', '#bulk_delete_btn', function () {
            var ids = [];
            $('.reportTable tbody input.report-checkbox:checked').each(function () {
                ids.push($(this).val());
            });
            if (!ids.length) return;

            Swal.fire({
                title: 'Delete ' + ids.length + ' record' + (ids.length > 1 ? 's' : '') + '?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e91e8c',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  'Yes, delete!',
                cancelButtonText:   'Cancel'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                showLoader();
                var token = "{{ csrf_token() }}";
                var done = 0, failed = 0;

                function deleteNext(index) {
                    if (index >= ids.length) {
                        hideLoader();
                        getReportData();
                        var msg = done + ' record' + (done !== 1 ? 's' : '') + ' deleted!';
                        if (failed > 0) msg += ' ' + failed + ' failed.';
                        showToaster('success', msg);
                        return;
                    }
                    $.ajax({
                        url: "{{ url('user/quiz-report/delete') }}/" + ids[index],
                        type: 'DELETE',
                        data: { _token: token },
                        success : function (res) { if (res.status) done++; else failed++; },
                        error   : function ()    { failed++; },
                        complete: function ()    { deleteNext(index + 1); }
                    });
                }
                deleteNext(0);
            });
        });

        // ══════════════════════════════════════════════════════
        // RESULT MODAL
        // ══════════════════════════════════════════════════════
        $(document).on('click', '.btn-view-result', function () {
            var userId = $(this).data('id');
            $('#resultModalBody').html('<div class="text-center py-4"><div class="spinner-border text-dark"></div></div>');
            resultModal.show();

            $.ajax({
                url: "{{ url('user/quiz-report/result') }}/" + userId,
                type: "GET",
                success: function (res) {
                    if (!res.status) {
                        $('#resultModalBody').html('<p class="text-center text-muted p-3">No data found.</p>');
                        return;
                    }
                    var today      = new Date().toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
                    var userImg    = res.user_image || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(res.user_name) + '&size=200&background=cccccc&color=333';
                    var statusText = res.qualified ? 'Qualified' : 'Not Qualified';
                    var passColor  = res.qualified ? '#28a745' : '#dc3545';

                    var attemptsRows = '';
                    $.each(res.attempts, function (i, a) {
                        attemptsRows += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${escHtml(a.quiz_title)}</td>
                            <td>${escHtml(a.category)}</td>
                            <td><strong>${a.score} / ${a.total}</strong></td>
                            <td>${a.date}</td>
                        </tr>`;
                    });

                    var slipHtml = buildSlipHtml({
                        today, userImg, userName: res.user_name,
                        userEmail: res.user_email, level: res.performance,
                        statusText, passColor,
                        totalObtained: res.total_obtained, totalPossible: res.total_possible,
                        percentage: res.percentage, qualified: res.qualified,
                        attemptsRows,
                        printBtnId: 'print_result_btn'
                    });

                    $('#resultModalLabel').text(res.user_name + ' — Result');
                    $('#resultModalBody').html(slipHtml);
                },
                error: function () {
                    $('#resultModalBody').html('<p class="text-center text-danger p-3">Failed to load data.</p>');
                }
            });
        });

        // ── Print Result — open new window ──
        $(document).on('click', '#print_result_btn', function () {
            printSlip($('#resultModalBody').html(), 'Candidate Result');
        });

        // ══════════════════════════════════════════════════════
        // HISTORY MODAL
        // ══════════════════════════════════════════════════════
        $(document).on('click', '.btn-view-history', function () {
            var userId = $(this).data('id');
            $('#historyModalBody').html('<div class="text-center py-4"><div class="spinner-border text-info"></div></div>');
            historyModal.show();

            $.ajax({
                url: "{{ url('user/quiz-report/history') }}/" + userId,
                type: "GET",
                success: function (res) {
                    if (!res.status || res.data.length === 0) {
                        $('#historyModalBody').html('<p class="text-center text-muted p-3">No history found.</p>');
                        return;
                    }
                    var today = new Date().toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
                    var rows  = '';
                    $.each(res.data, function (i, a) {
                        var badgeClass = getStatusBadgeClass(a.status);
                        rows += `
                        <tr>
                            <td>${escHtml(a.quiz_name)}</td>
                            <td><strong>${a.score} / ${a.total}</strong></td>
                            <td>${a.attempted} / ${a.total}</td>
                            <td>
                                <span class="dt-started">Started: ${a.started_at}</span>
                                <span class="dt-finished">Finished: ${a.finished_at}</span>
                            </td>
                            <td><span class="slip-badge ${badgeClass}">${escHtml(a.status)}</span></td>
                            <td>${escHtml(a.message)}</td>
                        </tr>`;
                    });

                    var slipHtml = `
                        <div class="slip-wrap p-3">
                            <div class="slip-header">
                                <div class="slip-logo">Assessment Portal</div>
                                <div class="slip-date">Printed On : ${today}</div>
                            </div>
                            <div class="slip-title">Quiz History</div>
                            <table class="slip-table dark-head">
                                <thead>
                                    <tr>
                                        <th>Quiz</th><th>Score</th><th>Attempted</th>
                                        <th>Date</th><th>Status</th><th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                            </table>
                            <div class="slip-note">
                                <b>Note :</b>
                                <ul>
                                    <li>This is a system generated quiz history.</li>
                                    <li>Contact administrator for any discrepancy.</li>
                                </ul>
                            </div>
                            <button class="slip-print-btn" id="print_history_btn">
                                <i class="fas fa-print me-2"></i>Print Slip
                            </button>
                        </div>`;

                    $('#historyModalLabel').text(res.user_name + ' — Quiz History');
                    $('#historyModalBody').html(slipHtml);
                },
                error: function () {
                    $('#historyModalBody').html('<p class="text-center text-danger p-3">Failed to load data.</p>');
                }
            });
        });

        // ── Print History ──
        $(document).on('click', '#print_history_btn', function () {
            printSlip($('#historyModalBody').html(), 'Quiz History');
        });

        // ══════════════════════════════════════════════════════
        // PRINT — new window approach (fixes blank print bug)
        // ══════════════════════════════════════════════════════
        function printSlip(htmlContent, title) {
            var win = window.open('', '_blank', 'width=900,height=700');
            win.document.write(`<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>${title}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: white; padding: 24px; color: #333; }

        .slip-print-btn { display: none !important; }
        .spinner-border  { display: none !important; }

        .slip-header {
            display: flex; justify-content: space-between; align-items: center;
            padding-bottom: 10px; border-bottom: 2px solid #2c3e50; margin-bottom: 14px;
        }
        .slip-logo { font-size: 20px; font-weight: bold; color: #2c3e50; }
        .slip-date { font-size: 13px; color: #555; }
        .slip-title {
            text-align: center; font-size: 22px; font-weight: bold;
            color: #2c3e50; margin-bottom: 16px; letter-spacing: .5px;
        }
        .slip-top { display: flex; justify-content: space-between; margin-bottom: 14px; }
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
            background: #eee !important; border: 1px solid #aaa;
            padding: 7px 9px; text-align: left; font-size: 12px;
            text-transform: uppercase; letter-spacing: .3px;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .slip-table td { border: 1px solid #ccc; padding: 7px 9px; vertical-align: middle; }
        .slip-table.dark-head th {
            background: #2c3e50 !important; color: white !important;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .slip-badge {
            background: #28a745 !important; color: white !important;
            padding: 3px 10px; border-radius: 12px; font-size: 12px;
            font-weight: bold; display: inline-block; white-space: nowrap;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .slip-badge.danger  { background: #dc3545 !important; }
        .slip-badge.warning { background: #fd7e14 !important; }
        .dt-started  { color: green;   font-size: 12px; display: block; }
        .dt-finished { color: crimson; font-size: 12px; display: block; }
        .slip-note {
            margin-top: 16px; font-size: 13px; color: #555;
            border-top: 1px dashed #ccc; padding-top: 10px;
        }
        .slip-note ul { padding-left: 18px; margin-top: 6px; }

        @page { margin: 15mm; }
        @media print {
            body { padding: 0; }
            .slip-print-btn { display: none !important; }
        }
    </style>
</head>
<body>
    ${htmlContent}
    <script>
        window.onload = function () {
            // Remove print button from new window
            var btns = document.querySelectorAll('.slip-print-btn');
            btns.forEach(function(b){ b.remove(); });
            setTimeout(function () {
                window.print();
                window.close();
            }, 400);
        };
    <\/script>
</body>
</html>`);
            win.document.close();
        }

        // ══════════════════════════════════════════════════════
        // HELPER: build result slip HTML
        // ══════════════════════════════════════════════════════
        function buildSlipHtml(d) {
            return `
            <div class="slip-wrap p-3">
                <div class="slip-header">
                    <div class="slip-logo">Assessment Portal</div>
                    <div class="slip-date">Printed On : ${d.today}</div>
                </div>
                <div class="slip-title">Candidate Assessment Result</div>
                <div class="slip-top">
                    <div class="slip-info">
                        <div class="slip-row">
                            <div class="slip-label">Name</div>
                            <div class="slip-value">${escHtml(d.userName)}</div>
                        </div>
                        <div class="slip-row">
                            <div class="slip-label">Email</div>
                            <div class="slip-value">${escHtml(d.userEmail)}</div>
                        </div>
                        <div class="slip-row">
                            <div class="slip-label">Level</div>
                            <div class="slip-value">${escHtml(d.level)}</div>
                        </div>
                        <div class="slip-row">
                            <div class="slip-label">Status</div>
                            <div class="slip-value">${escHtml(d.statusText)}</div>
                        </div>
                    </div>
                    <div>
                        <img class="slip-photo" src="${d.userImg}"
                             alt="User Photo"
                             onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(d.userName)}&size=200&background=cccccc&color=333'">
                    </div>
                </div>
                <div class="slip-section">Quiz Result Breakdown</div>
                <table class="slip-table">
                    <thead>
                        <tr><th>#</th><th>Quiz</th><th>Category</th><th>Score</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        ${d.attemptsRows || '<tr><td colspan="5" class="text-center text-muted">No attempts</td></tr>'}
                    </tbody>
                </table>
                <div class="slip-section">Final Result</div>
                <table class="slip-table">
                    <thead>
                        <tr><th>Total Score</th><th>Percentage</th><th>Result</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>${d.totalObtained} / ${d.totalPossible}</td>
                            <td>${d.percentage}%</td>
                            <td style="color:${d.passColor}; font-weight:bold; font-size:16px;">
                                ${d.qualified ? '✔ PASS' : '✘ FAIL'}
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
                <button class="slip-print-btn" id="${d.printBtnId}">
                    <i class="fas fa-print me-2"></i>Print Slip
                </button>
            </div>`;
        }

        // ── Helpers ──
        function extractYear(dateStr) {
            if (!dateStr || dateStr === '-') return null;
            var m = dateStr.match(/\b(20\d{2})\b/);
            return m ? m[1] : null;
        }

        function getStatusBadgeClass(status) {
            if (!status) return '';
            var s = status.toLowerCase();
            if (s.includes('time out'))   return 'danger';
            if (s.includes('incomplete')) return 'warning';
            return '';
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g,'&amp;').replace(/</g,'&lt;')
                .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

    });
})(jQuery);
</script>

@endsection