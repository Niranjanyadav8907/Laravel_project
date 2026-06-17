@extends('layouts.user_dashboard')

@section('title', 'Task')
@section('page-title', 'Task')
@section('breadcrumb', 'Task')

@section('content')
<style>
    .dt-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    .dt-top-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dt-top-left .refresh_task {
        cursor: pointer;
        font-size: 15px;
        color: #344767;
        transition: color 0.2s;
    }
    .dt-top-left .refresh_task:hover { color: #e91e77; }
    .dt-show-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #344767;
    }
    .dt-show-wrap select {
        height: 30px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 0 6px;
        font-size: 13px;
        color: #344767;
        cursor: pointer;
    }
    .dt-search-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #344767;
    }
    .dt-search-wrap input {
        height: 32px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 0 10px;
        font-size: 13px;
        color: #344767;
        outline: none;
        width: 200px;
        transition: border-color 0.2s;
    }
    .dt-search-wrap input:focus { border-color: #e91e77; }
    .task-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .task-table thead tr {
        border-bottom: 2px solid #dee2e6;
    }
    .task-table thead th {
		padding: 10px 12px;
		color: #344767;
		font-weight: 800;
		font-size: 13px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		white-space: nowrap;
	}
    .task-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.15s;
    }
    .task-table tbody tr:hover { background: #fdf4f9; }
    .task-table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
        color: #344767;
    }
    .quiz-thumb {
        width: 52px;
        height: 52px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }
    .badge-box {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1.5px solid;
        min-width: 80px;
        text-align: center;
    }
    .badge-easy     { color: #28a745; border-color: #28a745; }
    .badge-medium   { color: #fd7e14; border-color: #fd7e14; }
    .badge-hard     { color: #dc3545; border-color: #dc3545; }
    .badge-active   { color: #28a745; border-color: #28a745; }
    .badge-inactive { color: #dc3545; border-color: #dc3545; }
    .badge-draft    { color: #6c757d; border-color: #6c757d; }
    .btn-start-quiz {
        padding: 6px 18px;
        background: linear-gradient(90deg, #ff758c, #ff7eb3);
        color: #fff;
        border: none;
        border-radius: 50px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .btn-start-quiz:hover {
        box-shadow: 0 4px 14px rgba(233,30,119,0.35);
        transform: translateY(-1px);
    }
    #taskPaginationWrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 14px;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 12px;
        border-top: 1px solid #f0f0f0;
    }
    #taskPgInfo { font-size: 13px; color: #67748e; }
    #taskPgBtns { display: flex; align-items: center; gap: 3px; }
    .task-pg-btn {
        padding: 5px 12px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #344767;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
        line-height: 1.5;
    }
    .task-pg-btn:hover:not(:disabled) { background: #f0f0f0; }
    .task-pg-btn:disabled { opacity: 0.45; cursor: default; }
    .task-pg-btn.active {
        background: #e91e77;
        color: #fff;
        border-color: #e91e77;
        font-weight: 600;
    }
    @keyframes fa-spin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    .fa-spin { animation: fa-spin 0.8s linear infinite; }
    .no-task-box {
        width: 100%;
        padding: 60px 20px;
        text-align: center;
    }
    .no-task-box .wait-icon {
        font-size: 52px;
        color: #e91e77;
        margin-bottom: 16px;
        animation: pulse-icon 2s ease-in-out infinite;
    }
    @keyframes pulse-icon {
        0%, 100% { transform: scale(1);    opacity: 1; }
        50%       { transform: scale(1.15); opacity: 0.75; }
    }
    .no-task-box h5 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #344767;
        margin-bottom: 6px;
    }
    .no-task-box p { font-size: 0.97rem; color: #67748e; margin: 0; }
    .no-task-box .badge-wait {
        display: inline-block;
        margin-top: 14px;
        padding: 6px 20px;
        border-radius: 50px;
        background: linear-gradient(90deg, #ff758c, #ff7eb3);
        color: #fff;
        font-size: 0.88rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
</style>

<div class="m-1 py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Task</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2">
                    <div class="p-4">

                        <div class="dt-top-bar">
                            <div class="dt-top-left">
                                <i class="fas fa-sync refresh_task" title="Refresh"></i>
                                <div class="dt-show-wrap">
                                    Show
                                    <select id="taskPerPage">
                                        <option value="5">5</option>
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                    </select>
                                    entries
                                </div>
                            </div>
                            <div class="dt-search-wrap">
                                Search:
                                <input type="text" id="taskSearch" placeholder="">
                            </div>
                        </div>

                        <div style="overflow-x:auto;">
                            <table class="task-table">
                                <thead>
                                    <tr>
                                        <th style="width:60px;"></th>
                                        <th>Quiz Title</th>
                                        <th>Duration / Questions</th>
                                        <th>Difficulty</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="taskTableBody">
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:40px; color:#999;">
                                            Loading...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div id="taskPaginationWrapper" style="display:none;">
                            <span id="taskPgInfo"></span>
                            <div id="taskPgBtns"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    var allQuizzes      = [];
    var filteredQuizzes = [];
    var currentPage     = 1;
    var perPage         = parseInt($('#taskPerPage').val());

    var defaultImg = "{{ asset('assets/images/quiz_images/quiz_default_image.webp') }}";
    var imgBase    = "{{ asset('assets/images/quiz_images') }}/";

    loadTaskQuizData();

    $(document).on('click', '.refresh_task', function () {
        loadTaskQuizData();
    });

    $('#taskPerPage').on('change', function () {
        perPage     = parseInt($(this).val());
        currentPage = 1;
        renderTable();
    });

    $('#taskSearch').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        filteredQuizzes = q
            ? allQuizzes.filter(function (quiz) {
                return (quiz.quiz_title || '').toLowerCase().includes(q)
                    || (quiz.difficulty || '').toLowerCase().includes(q)
                    || (quiz.status || '').toLowerCase().includes(q);
              })
            : allQuizzes.slice();
        currentPage = 1;
        renderTable();
    });

    function loadTaskQuizData() {
        showLoader();
        $('.refresh_task').addClass('fa-spin');

        $.ajax({
            url: "{{ route('quiz.data.for.user') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function (response) {
                hideLoader();
                $('.refresh_task').removeClass('fa-spin');

                if (!response.status || !response.data || response.data.length === 0) {
                    allQuizzes      = [];
                    filteredQuizzes = [];
                    currentPage     = 1;
                    renderTable();
                    return;
                }

                allQuizzes      = response.data;
                filteredQuizzes = response.data.slice();
                currentPage     = 1;
                renderTable();
            },
            error: function () {
                hideLoader();
                $('.refresh_task').removeClass('fa-spin');
                $('#taskTableBody').html(
                    '<tr><td colspan="6" style="text-align:center;color:red;padding:40px;">Failed to load quizzes.</td></tr>'
                );
            }
        });
    }

    function renderTable() {
        var tbody   = document.getElementById('taskTableBody');
        var wrapper = document.getElementById('taskPaginationWrapper');

        if (!filteredQuizzes.length) {
            if (!allQuizzes.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6">
                            <div class="no-task-box">
                                <div class="wait-icon"><i class="fas fa-hourglass-half"></i></div>
                                <h5>Wait for Your Task...</h5>
                                <p>Your quiz will be assigned to you soon by the HR.</p>
                                <p>Stay ready and <strong>Be Confident!</strong></p>
                                <span class="badge-wait">⏳ Task Pending Assignment</span>
                            </div>
                        </td>
                    </tr>`;
            } else {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px;color:#999;">No matching records found</td></tr>';
            }
            wrapper.style.display = 'none';
            return;
        }

        var start    = (currentPage - 1) * perPage;
        var pageData = filteredQuizzes.slice(start, start + perPage);
        var html     = '';

        pageData.forEach(function (quiz) {
            var img        = quiz.quiz_image ? (imgBase + quiz.quiz_image) : defaultImg;
            var totalQ     = quiz.questions ? quiz.questions.length : (quiz.questions_count || 0);
            var difficulty = quiz.difficulty || 'Medium';
            var status     = quiz.status     || 'Active';
            var diffClass   = 'badge-' + difficulty.toLowerCase();
            var statusClass = 'badge-' + status.toLowerCase();
            var categoryName = (quiz.category && quiz.category.name) ? quiz.category.name : '';

            // ✅ Timer — sirf yahan, date bilkul nahi
            var timerSeconds = quiz.timer || 0;
            var timerMins    = Math.floor(timerSeconds / 60);
            var timerSecs    = timerSeconds % 60;
            var timerText    = timerMins > 0
                                ? timerMins + ' min' + (timerSecs > 0 ? ' ' + timerSecs + ' sec' : '')
                                : timerSeconds + ' sec';

            html += `
            <tr>
                <td>
                    <img src="${img}" class="quiz-thumb" alt="quiz">
                </td>
                <td>
                    <div style="font-weight:600; color:#344767; margin-bottom:2px;">
                        ${quiz.quiz_title || ''}
                    </div>
                    <div style="font-size:12px; color:#8392a5;">
                        ${(quiz.quiz_description || '').substring(0, 60)}${(quiz.quiz_description || '').length > 60 ? '...' : ''}
                    </div>
                </td>
                <td>
                    <div style="font-weight:600; color:#344767;">${categoryName}</div>
                    <div style="font-size:15px; color:#8392a5;">Questions: ${totalQ}</div>
                    <div style="font-size:15px; color:#8392a5; margin-top:3px;">
                        <i class="fas fa-clock" style="color:#e91e77;"></i> ${timerText}
                    </div>
                </td>
                <td>
                    <span class="badge-box ${diffClass}">${difficulty}</span>
                </td>
                <td>
                    <span class="badge-box ${statusClass}">${status}</span>
                </td>
                <td>
                    <button class="btn-start-quiz startQuizBtn" data-id="${quiz.id}">
                        Start Quiz
                    </button>
                </td>
            </tr>`;
        });

        tbody.innerHTML = html;
        renderPagination();
        wrapper.style.display = 'flex';
    }

    function renderPagination() {
        var total    = Math.ceil(filteredQuizzes.length / perPage);
        var fromItem = Math.min((currentPage - 1) * perPage + 1, filteredQuizzes.length);
        var toItem   = Math.min(currentPage * perPage, filteredQuizzes.length);

        document.getElementById('taskPgInfo').textContent =
            'Showing ' + fromItem + ' to ' + toItem + ' of ' + filteredQuizzes.length + ' entries';

        var btns = '';
        btns += '<button class="task-pg-btn" onclick="taskGoPage(' + (currentPage - 1) + ')"'
              + (currentPage === 1 ? ' disabled' : '') + '>Previous</button>';

        for (var p = 1; p <= total; p++) {
            btns += '<button class="task-pg-btn' + (p === currentPage ? ' active' : '') + '"'
                  + ' onclick="taskGoPage(' + p + ')">' + p + '</button>';
        }

        btns += '<button class="task-pg-btn" onclick="taskGoPage(' + (currentPage + 1) + ')"'
              + (currentPage === total ? ' disabled' : '') + '>Next</button>';

        document.getElementById('taskPgBtns').innerHTML = btns;
    }

    window.taskGoPage = function (p) {
        var max = Math.ceil(filteredQuizzes.length / perPage);
        if (p < 1 || p > max) return;
        currentPage = p;
        renderTable();
    };

    $(document).on('click', '.startQuizBtn', function (e) {
        e.preventDefault();
        @if(Auth::check())
            var id  = $(this).data('id');
            var url = '{{ route("start.quiz", ["id" => ":id"]) }}';
            window.location = url.replace(':id', id);
        @else
            showToaster('error', 'Please login first to start the quiz!');
            setTimeout(function () { window.location = 'login'; }, 1000);
        @endif
    });

});
</script>
@endsection