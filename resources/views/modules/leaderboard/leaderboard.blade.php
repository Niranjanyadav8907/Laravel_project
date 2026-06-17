@extends('layouts.admin')

@section('title', 'Top Scorers')
@section('page-title', 'Top Scorers')
@section('breadcrumb', 'Top Scorers')

@section('content')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>
/* ── Achievement Icon ── */
.achievement-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #fff3cd;
    border: 2px solid #ffc107;
    font-size: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ── Bulk Delete Bar ── */
#lb_bulk_delete_bar {
    display: none;
    align-items: center;
    gap: 10px;
    background: #fff5fb;
    border: 1.5px solid #f0c0dd;
    border-radius: 6px;
    padding: 7px 14px;
    margin-bottom: 10px;
}
#lb_bulk_delete_bar span {
    font-size: 13px;
    font-weight: 600;
    color: #c0156e;
}
#lb_bulk_delete_bar button {
    background: #e91e8c;
    border: none;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 16px;
    border-radius: 5px;
    text-transform: uppercase;
    letter-spacing: .4px;
    cursor: pointer;
    transition: background .2s;
}
#lb_bulk_delete_bar button:hover { background: #c4186f; }

/* ── Checkbox Style ── */
.lb-checkbox,
#select_all_lb {
    width: 16px;
    height: 16px;
    accent-color: #e91e8c;
    cursor: pointer;
}

/* ── Fix blank column issue ── */
.leaderboardTable th:first-child,
.leaderboardTable td:first-child {
    width: 30px !important;
    min-width: 30px !important;
    max-width: 30px !important;
}
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Top Scorers</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2 m-4">
                    <div class="table-responsive">

                        <!-- Toolbar Icons -->
                        <i class="fas fa-sync refresh_leaderboard cursor-pointer me-2" style="font-size:1.1rem;" title="Refresh"></i>

                        <!-- Bulk Delete Bar -->
                        <div id="lb_bulk_delete_bar">
                            <span id="lb_bulk_selected_count">0 selected</span>
                            <button id="lb_bulk_delete_btn">
                                <i class="fas fa-trash me-1"></i> Delete Selected
                            </button>
                        </div>

                        <table class="table leaderboardTable align-items-center mb-0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2" style="width:30px;">
                                        <input type="checkbox" id="select_all_lb" title="Select All">
                                    </th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Rank</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">User</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Score / Attempts</th>
                                    <th class="text-uppercase text-dark text-xxl font-weight-bolder opacity-7 ps-2">Action</th>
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

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
(function ($) {
    $(document).ready(function () {

        /* ─────────────────────────────────────────────
           DataTable Config
        ───────────────────────────────────────────── */
        var dtConfig = {
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { width: '30px', targets: 0 }
            ],
            columns: [
                { orderable: false, searchable: false },  // checkbox
                { orderable: true },                       // rank
                { orderable: true },                       // user
                { orderable: true },                       // score
                { orderable: false, searchable: false }    // action
            ],
            pageLength: 10,
            order: []
        };

        var lbTable = $('.leaderboardTable').DataTable(dtConfig);

        /* ─────────────────────────────────────────────
           Load Leaderboard Data
        ───────────────────────────────────────────── */
        function getLeaderboardData() {
            showLoader();

            $.ajax({
                url: "{{ route('leaderboard.data') }}",
                type: "GET",
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function (response) {
                    hideLoader();

                    lbTable.destroy();
                    var tbody = $('.leaderboardTable tbody');
                    tbody.html('');

                    if (!response.status || response.data.length === 0) {
                        tbody.html(`
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No leaderboard data found
                                </td>
                            </tr>
                        `);
                        lbTable = $('.leaderboardTable').DataTable(dtConfig);
                        return;
                    }

                    let rows = '';
                    $.each(response.data, function (index, item) {
                        const rank     = item.rank ?? (index + 1);
                        const userName = item.user?.name ?? '-';
                        const attempts = item.total_attempts ?? 0;
                        const totalScore = item.total_score ?? item.sum_score ?? 0;

                        rows += `
                            <tr>
                                <td>
                                    <input type="checkbox" class="lb-checkbox" value="${item.user_id}">
                                </td>
                                <td>
                                    <div class="achievement-icon rank-${rank}">
                                        ${getRankIcon(rank)}
                                    </div>
                                </td>
                                <td>
									<div class="font-weight-bold text-dark text-capitalize">${userName}</div>
									<div class="text-xs text-secondary">${item.user?.email ?? '-'}</div>
								</td>
                                <td>
                                    <div>
                                        <h6 class="mb-0 text-sm">Score: ${totalScore}</h6>
                                        <p class="text-xs text-secondary mb-0">Attempts: ${attempts}</p>
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-trash text-danger cursor-pointer delete_lb_entry"
                                       data-id="${item.user_id}"
                                       data-name="${userName}"
                                       title="Delete">
                                    </i>
                                </td>
                            </tr>
                        `;
                    });

                    tbody.html(rows);
                    lbTable = $('.leaderboardTable').DataTable(dtConfig);

                    // Reset bulk bar after reload
                    $('#select_all_lb').prop('checked', false);
                    updateLbBulkBar();
                },
                error: function (xhr) {
                    hideLoader();
                    console.error('Failed to load leaderboard:', xhr);
                    showToaster('error', 'Something went wrong while loading leaderboard!');
                }
            });
        }

        /* ─────────────────────────────────────────────
           Rank Icon Helper
        ───────────────────────────────────────────── */
        function getRankIcon(rank) {
            switch (rank) {
                case 1:  return '👑';
                case 2:  return '🥈';
                case 3:  return '🥉';
                case 4:  return '🏅';
                case 5:  return '🎖️';
                case 6:  return '⭐';
                case 7:  return '🌟';
                case 8:  return '✨';
                case 9:  return '🔥';
                default: return rank;
            }
        }

        /* ─────────────────────────────────────────────
           Refresh Button
        ───────────────────────────────────────────── */
        $('.refresh_leaderboard').on('click', function () {
            getLeaderboardData();
        });

        /* ─────────────────────────────────────────────
           Single Delete
        ───────────────────────────────────────────── */
        $(document).on('click', '.delete_lb_entry', function () {
            var userId = $(this).data('id');
            var name   = $(this).data('name');

            Swal.fire({
                title: 'Delete ' + name + '\'s record?',
                text: "All quiz attempts of this user will be removed. This cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then(function (result) {
                if (result.isConfirmed) {
                    showLoader();
                    $.ajax({
                        url: "{{ route('leaderboard.delete') }}",
                        type: "POST",
                        data: {
                            user_id: userId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (response) {
                            hideLoader();
                            if (response.status) {
                                showToaster('success', response.message);
                                getLeaderboardData();
                            } else {
                                showToaster('error', response.message);
                            }
                        },
                        error: function () {
                            hideLoader();
                            Swal.fire('Error!', 'Something went wrong during deletion.', 'error');
                        }
                    });
                }
            });
        });

        /* ─────────────────────────────────────────────
           Checkbox: Select All
        ───────────────────────────────────────────── */
        $(document).on('change', '#select_all_lb', function () {
            $('.leaderboardTable tbody input.lb-checkbox').prop('checked', $(this).is(':checked'));
            updateLbBulkBar();
        });

        /* ─────────────────────────────────────────────
           Checkbox: Individual
        ───────────────────────────────────────────── */
        $(document).on('change', '.lb-checkbox', function () {
            var total   = $('.leaderboardTable tbody input.lb-checkbox').length;
            var checked = $('.leaderboardTable tbody input.lb-checkbox:checked').length;
            $('#select_all_lb').prop('checked', total > 0 && total === checked);
            updateLbBulkBar();
        });

        /* ─────────────────────────────────────────────
           Bulk Bar Update
        ───────────────────────────────────────────── */
        function updateLbBulkBar() {
            var count = $('.leaderboardTable tbody input.lb-checkbox:checked').length;
            if (count > 0) {
                $('#lb_bulk_selected_count').text(count + ' selected');
                $('#lb_bulk_delete_bar').css('display', 'flex');
            } else {
                $('#lb_bulk_delete_bar').css('display', 'none');
            }
        }

        /* ─────────────────────────────────────────────
           Bulk Delete Button
        ───────────────────────────────────────────── */
        $(document).on('click', '#lb_bulk_delete_btn', function () {
            var ids = [];
            $('.leaderboardTable tbody input.lb-checkbox:checked').each(function () {
                ids.push($(this).val());
            });
            if (!ids.length) return;

            Swal.fire({
                title: 'Delete ' + ids.length + ' record' + (ids.length > 1 ? 's' : '') + '?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete!'
            }).then(function (result) {
                if (!result.isConfirmed) return;

                showLoader();
                var token  = "{{ csrf_token() }}";
                var done   = 0;
                var failed = 0;

                function deleteNext(index) {
                    if (index >= ids.length) {
                        hideLoader();
                        getLeaderboardData();
                        var msg = done + ' record' + (done !== 1 ? 's' : '') + ' deleted successfully!';
                        if (failed > 0) msg += ' ' + failed + ' failed.';
                        showToaster('success', msg);
                        return;
                    }
                    $.ajax({
                        url: "{{ route('leaderboard.delete') }}",
                        type: 'POST',
                        data: { user_id: ids[index], _token: token },
                        success : function (res) { if (res.status) done++; else failed++; },
                        error   : function ()    { failed++; },
                        complete: function ()    { deleteNext(index + 1); }
                    });
                }

                deleteNext(0);
            });
        });

        /* ─────────────────────────────────────────────
           Initial Load
        ───────────────────────────────────────────── */
        getLeaderboardData();

    });
})(jQuery);
</script>

@endsection