@extends('layouts.app')

@section('title', 'Today')

@push('header_action')
    <button class="btn-add-task" id="addTaskBtn" type="button">
        <i class="bi bi-plus-lg"></i> Add Task
    </button>
@endpush

@section('content')
<div class="animate-fade-in today-master-detail">
<style>
.today-master-detail { height:calc(100vh - 100px); display:flex; flex-direction:column; gap:0; }
.page-context-bar { display:flex; align-items:center; gap:0.5rem; margin-bottom:1rem; padding:0.5rem 0.85rem; background:white; border:1px solid var(--border-color); border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.04); }
.page-context-bar .context-icon { width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:0.95rem; flex-shrink:0; }
.page-context-bar .context-label { font-weight:600; font-size:0.88rem; color:var(--text-primary); }
.page-context-bar .context-name { font-weight:700; }
.page-context-bar .btn-clear-filter { margin-left:auto; border:1px solid var(--border-color); background:white; color:var(--text-secondary); border-radius:8px; padding:0.3rem 0.7rem; font-size:0.78rem; font-weight:500; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; display:inline-flex; align-items:center; gap:0.3rem; }
.page-context-bar .btn-clear-filter:hover { border-color:var(--danger); color:var(--danger); background:#FEF2F2; }

/* Progress card */
.today-progress-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:1rem 1.25rem; margin-bottom:0.75rem; box-shadow:0 1px 3px rgba(0,0,0,0.04); flex-shrink:0; }
.today-progress-card .progress-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:0.5rem; }
.today-progress-card .progress-header h6 { font-weight:700; margin:0; font-size:0.85rem; color:var(--text-primary); display:flex; align-items:center; gap:0.4rem; }
.today-progress-card .progress-header .progress-pct { font-size:0.85rem; font-weight:700; color:var(--success); }
.today-progress-bar { height:6px; background:#F1F5F9; border-radius:10px; overflow:hidden; }
.today-progress-bar .today-progress-fill { height:100%; background:var(--success); border-radius:10px; transition:width 0.4s ease; }
.today-progress-card .progress-footer { margin-top:0.4rem; font-size:0.78rem; color:var(--text-secondary); }
.today-progress-card .progress-footer span { font-weight:600; color:var(--text-primary); }

/* Master-detail layout */
.today-layout { display:flex; flex:1; gap:0; overflow:hidden; }
.today-list-panel { flex:1; max-width:100%; display:flex; flex-direction:column; overflow:hidden; transition:flex 0.2s ease, max-width 0.2s ease; }
.today-detail-panel { display:none; flex:0 0 35%; max-width:35%; flex-direction:column; overflow:hidden; background:var(--bg-card); border-left:1px solid var(--border-color); }
.today-layout.detail-open .today-list-panel { flex:0 0 65%; max-width:65%; border-right:1px solid var(--border-color); }
.today-layout.detail-open .today-detail-panel { display:flex; }

/* Filter bar */
.filter-bar { display:flex; gap:0.5rem; margin-bottom:0.75rem; flex-wrap:wrap; flex-shrink:0; }
.filter-bar .form-select-sm { border-radius:10px; font-size:0.82rem; padding:0.4rem 2rem 0.4rem 0.7rem; background-position:right 0.5rem center; min-width:120px; flex:1; }

/* Task list */
.today-task-list { flex:1; overflow-y:auto; padding-right:4px; }
.today-task-list::-webkit-scrollbar { width:5px; }
.today-task-list::-webkit-scrollbar-track { background:transparent; }
.today-task-list::-webkit-scrollbar-thumb { background:var(--border-color); border-radius:10px; }

.today-task-item { display:flex; align-items:center; gap:0.85rem; padding:0.75rem 1rem; border-radius:12px; border:1.5px solid transparent; background:var(--bg-card); transition:all 0.15s ease; cursor:pointer; margin-bottom:0.4rem; }
.today-task-item:hover { border-color:#D1D5DB; background:#F9FAFB; }
.today-task-item.selected { border-color:var(--accent); background:#F1F5F9; box-shadow:0 0 0 1px var(--accent); }
.today-task-item .task-content { flex:1; min-width:0; }
.today-task-item .task-content .task-title { font-weight:600; font-size:0.9rem; color:var(--text-primary); margin-bottom:0.1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.today-task-item .task-content .task-title.completed { text-decoration:line-through; color:var(--text-secondary); }
.today-task-item .task-content .task-meta { display:flex; align-items:center; gap:0.6rem; font-size:0.75rem; color:#64748B; flex-wrap:wrap; }
.today-task-item .task-content .task-meta i { font-size:0.72rem; margin-right:0.15rem; }
.today-task-item .task-arrow { color:#CBD5E1; font-size:0.8rem; flex-shrink:0; }

/* Checkbox */
.today-task-item .task-check { width:20px; height:20px; border:2px solid var(--border-color); border-radius:6px; flex-shrink:0; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; }
.today-task-item .task-check:hover { border-color:var(--success); }
.today-task-item .task-check.checked { background:var(--success); border-color:var(--success); color:white; }
.today-task-item .task-check.checked i { font-size:0.65rem; }

/* Detail panel */
.detail-empty-state { display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; color:var(--text-secondary); padding:2rem; text-align:center; }
.detail-empty-state i { font-size:3rem; color:var(--border-color); margin-bottom:1rem; }
.detail-empty-state p { font-size:0.9rem; margin:0; }

.detail-panel-content { flex:1; overflow-y:auto; padding:1.25rem; }
.detail-panel-content::-webkit-scrollbar { width:5px; }
.detail-panel-content::-webkit-scrollbar-track { background:transparent; }
.detail-panel-content::-webkit-scrollbar-thumb { background:var(--border-color); border-radius:10px; }

.detail-panel-header { display:flex; align-items:center; justify-content:space-between; padding:1rem 1.25rem; border-bottom:1px solid var(--border-color); flex-shrink:0; }
.detail-panel-header h5 { font-weight:700; color:var(--text-primary); margin:0; font-size:0.95rem; }
.detail-panel-header .btn-close-detail { width:28px; height:28px; border:none; background:transparent; color:var(--text-secondary); display:flex; align-items:center; justify-content:center; cursor:pointer; border-radius:6px; font-size:0.8rem; transition:all 0.15s; }
.detail-panel-header .btn-close-detail:hover { background:#F1F5F9; color:var(--text-primary); }

.detail-field { margin-bottom:0.85rem; }
.detail-field label { font-size:0.78rem; font-weight:600; color:var(--text-secondary); margin-bottom:0.3rem; text-transform:uppercase; letter-spacing:0.03em; display:block; }
.detail-field .form-control,
.detail-field .form-select { border-radius:10px; font-size:0.85rem; padding:0.5rem 0.75rem; border:1px solid var(--border-color); transition:border-color 0.15s; }
.detail-field .form-control:focus,
.detail-field .form-select:focus { border-color:var(--accent); box-shadow:0 0 0 2px rgba(30,41,59,0.08); }
.detail-field textarea.form-control { resize:vertical; min-height:60px; }

.detail-field-row { display:flex; gap:0.75rem; }
.detail-field-row .detail-field { flex:1; }

/* Tags dropdown */
.detail-tags-dropdown { position:relative; }
.detail-tags-trigger { display:flex; align-items:center; flex-wrap:wrap; gap:0.35rem; min-height:38px; padding:0.35rem 0.6rem; border:1px solid var(--border-color); border-radius:10px; background:white; cursor:pointer; transition:border-color 0.15s; font-size:0.85rem; }
.detail-tags-trigger:hover { border-color:#D1D5DB; }
.detail-tags-trigger.open { border-color:var(--accent); box-shadow:0 0 0 2px rgba(30,41,59,0.08); }
.detail-tags-trigger .tags-placeholder { color:var(--text-secondary); font-size:0.85rem; }
.detail-tags-trigger .tag-pill { display:inline-flex; align-items:center; gap:0.3rem; padding:0.15rem 0.5rem; border-radius:6px; background:#F1F5F9; font-size:0.78rem; font-weight:500; color:var(--text-primary); }
.detail-tags-trigger .tag-pill .tag-remove { cursor:pointer; font-size:0.9rem; line-height:1; opacity:0.5; transition:opacity 0.15s; margin-left:0.15rem; }
.detail-tags-trigger .tag-pill .tag-remove:hover { opacity:1; color:var(--danger); }
.detail-tags-menu { position:absolute; top:calc(100% + 4px); left:0; right:0; background:white; border:1px solid var(--border-color); border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,0.12); z-index:100; max-height:200px; overflow-y:auto; display:none; padding:0.35rem; }
.detail-tags-menu.open { display:block; }
.detail-tags-menu .tag-option { display:flex; align-items:center; gap:0.5rem; padding:0.45rem 0.6rem; border-radius:8px; cursor:pointer; transition:background 0.1s; font-size:0.85rem; }
.detail-tags-menu .tag-option:hover { background:#F1F5F9; }
.detail-tags-menu .tag-option.selected { background:#EFF6FF; }
.detail-tags-menu .tag-option .tag-checkbox { width:16px; height:16px; border:1.5px solid var(--border-color); border-radius:4px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.6rem; }
.detail-tags-menu .tag-option.selected .tag-checkbox { background:var(--accent); border-color:var(--accent); color:white; }
.detail-tags-menu .tag-option .tag-color-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
.detail-tags-menu .tag-option .tag-name { flex:1; }

/* Subtasks */
.subtask-list { margin-top:0.25rem; }
.subtask-item { display:flex; align-items:center; gap:0.5rem; padding:0.4rem 0; border-bottom:1px solid #F1F5F9; }
.subtask-item:last-child { border-bottom:none; }
.subtask-item .subtask-check { width:18px; height:18px; border:2px solid var(--border-color); border-radius:5px; flex-shrink:0; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; }
.subtask-item .subtask-check:hover { border-color:var(--success); }
.subtask-item .subtask-check.checked { background:var(--success); border-color:var(--success); color:white; }
.subtask-item .subtask-check.checked i { font-size:0.6rem; }
.subtask-item .subtask-title { flex:1; font-size:0.83rem; color:var(--text-primary); }
.subtask-item .subtask-title.completed { text-decoration:line-through; color:var(--text-secondary); }
.subtask-item .subtask-actions { display:flex; gap:0.15rem; opacity:0; transition:opacity 0.15s; }
.subtask-item:hover .subtask-actions { opacity:1; }
.subtask-item .subtask-actions .btn-icon { width:22px; height:22px; border:none; background:transparent; color:var(--text-secondary); display:flex; align-items:center; justify-content:center; cursor:pointer; border-radius:4px; font-size:0.7rem; }
.subtask-item .subtask-actions .btn-icon:hover { background:#FEF2F2; color:var(--danger); }
.subtask-add-row { display:flex; gap:0.5rem; margin-top:0.5rem; }
.subtask-add-row input { flex:1; border-radius:8px; font-size:0.83rem; padding:0.4rem 0.65rem; border:1px solid var(--border-color); }
.subtask-add-row input:focus { border-color:var(--accent); outline:none; }
.subtask-add-row button { border:1px solid var(--border-color); background:white; color:var(--text-primary); border-radius:8px; padding:0.4rem 0.75rem; font-size:0.8rem; font-weight:500; cursor:pointer; transition:all 0.15s; white-space:nowrap; }
.subtask-add-row button:hover { border-color:var(--accent); color:var(--accent); }

/* Detail panel footer */
.detail-panel-footer { padding:1rem 1.25rem; border-top:1px solid var(--border-color); flex-shrink:0; display:flex; gap:0.5rem; }
.detail-panel-footer .btn { flex:1; border-radius:10px; font-weight:600; font-size:0.85rem; padding:0.55rem; }
.detail-panel-footer .btn-delete { border:1px solid var(--border-color); background:white; color:var(--danger); }
.detail-panel-footer .btn-delete:hover { background:#FEF2F2; border-color:var(--danger); }
.detail-panel-footer .btn-save { background:var(--accent); color:white; border:none; }
.detail-panel-footer .btn-save:hover { background:#334155; }

/* Mobile responsive */
@media (max-width:991.98px) {
    .today-master-detail { height:auto; min-height:calc(100vh - 100px); }
    .today-layout { flex-direction:column; }
    .today-list-panel { flex:none; max-width:100%; border-right:none !important; border-bottom:1px solid var(--border-color); max-height:50vh; }
    .today-layout.detail-open .today-list-panel { flex:none; max-width:100%; border-right:none !important; max-height:50vh; }
    .today-detail-panel { flex:none; max-width:100%; min-height:50vh; border-left:none !important; }
    .today-layout:not(.detail-open) .today-detail-panel { display:none; }
}
</style>

    <div id="todayContextBar"></div>

    <div class="today-progress-card" id="todayProgressCard">
        <div class="progress-header">
                    <h6><i class="bi bi-graph-up" style="color:var(--success);"></i>Overall Progress</h6>
            <span class="progress-pct" id="overallProgressPercent">0%</span>
        </div>
        <div class="today-progress-bar">
            <div class="today-progress-fill" id="overallProgressFill" style="width:0%"></div>
        </div>
        <div class="progress-footer">
            <span id="overallCompletedCount">0</span> of <span id="overallTotalCount">0</span> tasks completed
        </div>
    </div>

    <div class="today-layout">
        <!-- Left: Task List -->
        <div class="today-list-panel" id="todayListPanel">
            <div class="filter-bar">
                <select class="form-select form-select-sm" id="statusFilter">
                    <option value="all">All</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <select class="form-select form-select-sm" id="priorityFilter">
                    <option value="all">All Priorities</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
                <select class="form-select form-select-sm" id="sortBy">
                    <option value="created_at">Newest</option>
                    <option value="due_time">Due Time</option>
                    <option value="priority">Priority</option>
                    <option value="title">Name</option>
                </select>
            </div>
            <div class="today-task-list" id="todayTasksContainer">
                <div class="text-center py-5">
                    <div class="loading-spinner mx-auto mb-2"></div>
                    <div style="color:var(--text-secondary);font-size:0.9rem;">Loading tasks...</div>
                </div>
            </div>
        </div>

        <!-- Right: Detail Panel -->
        <div class="today-detail-panel" id="todayDetailPanel">
            <!-- Empty state -->
            <div class="detail-empty-state" id="detailEmptyState">
                <i class="bi bi-list-task"></i>
                <p>Select a task to view details</p>
            </div>

            <!-- Detail form (hidden until task selected) -->
            <div id="detailFormWrapper" style="display:none;flex-direction:column;height:100%;">
                <div class="detail-panel-header">
                    <h5>Task Detail</h5>
                    <button class="btn-close-detail" id="closeDetailBtn" type="button" aria-label="Close detail"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="detail-panel-content">
                    <div class="detail-field">
                        <label for="detailTitle">Title</label>
                        <input type="text" class="form-control" id="detailTitle" placeholder="Task title...">
                    </div>
                    <div class="detail-field">
                        <label for="detailDescription">Description</label>
                        <textarea class="form-control" id="detailDescription" rows="2" placeholder="Add a description..."></textarea>
                    </div>
                    <div class="detail-field">
                        <label for="detailList">List</label>
                        <select class="form-select" id="detailList">
                            <option value="">None</option>
                        </select>
                    </div>
                    <div class="detail-field-row">
                        <div class="detail-field">
                            <label for="detailDueDate">Due Date</label>
                            <input type="text" class="form-control" id="detailDueDate" placeholder="Pick a date">
                        </div>
                        <div class="detail-field">
                            <label for="detailDueTime">Due Time</label>
                            <input type="text" class="form-control" id="detailDueTime" placeholder="HH:mm">
                        </div>
                    </div>
                    <div class="detail-field-row">
                        <div class="detail-field">
                            <label for="detailPriority">Priority</label>
                            <select class="form-select" id="detailPriority">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="detail-field">
                            <label for="detailReminder">Reminder</label>
                            <select class="form-select" id="detailReminder">
                                <option value="none">None</option>
                                <option value="5_min">5 minutes before</option>
                                <option value="15_min">15 minutes before</option>
                                <option value="30_min">30 minutes before</option>
                                <option value="1_hour">1 hour before</option>
                                <option value="1_day">1 day before</option>
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <label for="detailRepeat">Repeat</label>
                        <select class="form-select" id="detailRepeat">
                            <option value="none">None</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>
                    <div class="detail-field">
                        <label>Tags</label>
                        <div class="detail-tags-dropdown" id="detailTagsDropdown">
                            <div class="detail-tags-trigger" id="detailTagsTrigger">
                                <span class="tags-placeholder">Select tags...</span>
                                <span class="tags-selected"></span>
                                <i class="bi bi-chevron-down" style="margin-left:auto;font-size:0.7rem;color:var(--text-secondary);"></i>
                            </div>
                            <div class="detail-tags-menu" id="detailTagsMenu"></div>
                        </div>
                    </div>
                    <div class="detail-field">
                        <label>Subtask</label>
                        <div class="subtask-list" id="detailSubtasks"></div>
                        <div class="subtask-add-row">
                            <input type="text" id="newSubtaskInput" placeholder="Add subtask..." autocomplete="off">
                            <button type="button" id="addSubtaskBtn">Add</button>
                        </div>
                    </div>
                </div>
                <div class="detail-panel-footer">
                    <button class="btn btn-delete" id="detailDeleteBtn"><i class="bi bi-trash"></i> Delete</button>
                    <button class="btn btn-save" id="detailSaveBtn"><i class="bi bi-check-lg"></i> Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentTaskId = null;
    let contextList = null;
    let contextTag = null;
    let _detailAllTags = [];

    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const listId = params.get('list_id');
        const tagId = params.get('tag_id');
        const taskIdParam = params.get('task_id');

        if (listId) contextList = parseInt(listId);
        if (tagId) contextTag = parseInt(tagId);

        updatePageContextBar();
        loadTodayTasks();

        // Ensure our openTaskDetail isn't overridden by the Vite module
        window.openTaskDetail = _todayOpenTaskDetail;

        document.getElementById('statusFilter').addEventListener('change', loadTodayTasks);
        document.getElementById('priorityFilter').addEventListener('change', loadTodayTasks);
        document.getElementById('sortBy').addEventListener('change', loadTodayTasks);

        document.getElementById('detailSaveBtn').addEventListener('click', saveDetailPanel);
        document.getElementById('detailDeleteBtn').addEventListener('click', deleteDetailTask);
        document.getElementById('closeDetailBtn').addEventListener('click', closeDetailPanel);
        document.getElementById('addSubtaskBtn').addEventListener('click', addSubtask);
        document.getElementById('newSubtaskInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); addSubtask(); }
        });

        // Delegated click on task container - survives innerHTML re-renders
        document.getElementById('todayTasksContainer').addEventListener('click', function(e) {
            var check = e.target.closest('.task-check');
            if (check) {
                e.stopPropagation();
                e.preventDefault();
                var id = parseInt(check.dataset.taskId);
                if (id) window.toggleTask(id);
                return;
            }
            var item = e.target.closest('.today-task-item');
            if (item) {
                var taskId = parseInt(item.dataset.taskId);
                if (taskId) openTaskDetail(taskId);
            }
        });

        // Tags dropdown events
        document.getElementById('detailTagsTrigger').addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDetailTagsDropdown();
        });
        document.getElementById('detailTagsMenu').addEventListener('click', function(e) {
            const option = e.target.closest('.tag-option');
            if (!option) return;
            e.stopPropagation();
            toggleDetailTagOption(option);
        });
        document.getElementById('detailTagsTrigger').addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.tag-remove');
            if (!removeBtn) return;
            e.stopPropagation();
            const tagId = removeBtn.dataset.tagId;
            const option = document.querySelector('#detailTagsMenu .tag-option[data-tag-id="' + tagId + '"]');
            if (option && option.classList.contains('selected')) {
                toggleDetailTagOption(option);
            }
        });
        document.addEventListener('click', function(e) {
            const dd = document.getElementById('detailTagsDropdown');
            if (dd && !dd.contains(e.target)) closeDetailTagsDropdown();
        });

        if (taskIdParam) {
            setTimeout(function() { openTaskDetail(parseInt(taskIdParam)); }, 350);
        }
    });

    function updatePageContextBar() {
        const bar = document.getElementById('todayContextBar');
        if (contextList) {
            axios.get('/api/task-lists/' + contextList).then(r => {
                const list = r.data;
                bar.innerHTML = '<div class="page-context-bar"><div class="context-icon" style="background:'+list.color+'20;color:'+list.color+';"><i class="bi bi-folder2-open"></i></div><div class="context-label">List : <span class="context-name">'+escapeHtml(list.name)+'</span></div><button type="button" class="btn-clear-filter" onclick="window.location.href=\'/today\'"><i class="bi bi-x-lg"></i> Clear filter</button></div>';
            }).catch(() => { bar.innerHTML = ''; });
        } else if (contextTag) {
            axios.get('/api/tags/' + contextTag).then(r => {
                const tag = r.data;
                bar.innerHTML = '<div class="page-context-bar"><div class="context-icon" style="background:'+tag.color+'20;color:'+tag.color+';"><i class="bi bi-tag"></i></div><div class="context-label">Tag : <span class="context-name">'+escapeHtml(tag.name)+'</span></div><button type="button" class="btn-clear-filter" onclick="window.location.href=\'/today\'"><i class="bi bi-x-lg"></i> Clear filter</button></div>';
            }).catch(() => { bar.innerHTML = ''; });
        } else {
            bar.innerHTML = '';
        }
    }

    function updateProgressCard(data) {
        var progress = data.overall_progress || 0;
        document.getElementById('overallProgressPercent').textContent = progress + '%';
        document.getElementById('overallProgressFill').style.width = progress + '%';
        document.getElementById('overallCompletedCount').textContent = data.completed_tasks || 0;
        document.getElementById('overallTotalCount').textContent = data.total_tasks || 0;
    }

    function loadTodayTasks() {
        const status = document.getElementById('statusFilter').value;
        const priority = document.getElementById('priorityFilter').value;
        const sort = document.getElementById('sortBy').value;
        const container = document.getElementById('todayTasksContainer');
            container.innerHTML = '<div class="text-center py-5"><div class="loading-spinner mx-auto mb-2"></div><div style="color:var(--text-secondary);font-size:0.9rem;">Loading tasks...</div></div>';

        if (contextList || contextTag) {
            let params = '?per_page=100&sort_by=' + encodeURIComponent(sort) + '&sort_order=asc';
            if (status !== 'all') params += '&status=' + encodeURIComponent(status);
            if (priority !== 'all') params += '&priority=' + encodeURIComponent(priority);
            if (contextList) params += '&list_id=' + contextList;
            if (contextTag) params += '&tag_id=' + contextTag;
            axios.get('/api/tasks' + params).then(function(r) {
                renderTasks(r.data.data || [], container);
            }).catch(function() {
                container.innerHTML = '<div class="empty-state py-5"><i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:var(--danger);"></i><h5 style="color:var(--text-secondary);font-weight:600;">Failed to load tasks</h5></div>';
            });
            fetchProgress();
            return;
        }

        let params = '?date=today&sort_by=' + encodeURIComponent(sort);
        if (status !== 'all') params += '&status=' + encodeURIComponent(status);
        if (priority !== 'all') params += '&priority=' + encodeURIComponent(priority);
        axios.get('/api/today' + params).then(function(r) {
            renderTasks(r.data.tasks || [], container);
            updateProgressCard(r.data);
        }).catch(function() {
            container.innerHTML = '<div class="empty-state py-5"><i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:var(--danger);"></i><h5 style="color:var(--text-secondary);font-weight:600;">Failed to load tasks</h5></div>';
        });
    }

    function fetchProgress() {
        axios.get('/api/today?per_page=1').then(function(r) {
            updateProgressCard(r.data);
        }).catch(function() {});
    }

    function renderTasks(tasks, container) {
        if (tasks.length === 0) {
            container.innerHTML = '<div class="empty-state py-5"><i class="bi bi-calendar-check" style="font-size:3rem;color:var(--border-color);"></i><h5 style="color:var(--text-secondary);font-weight:600;">No tasks</h5><p style="color:var(--text-secondary);font-size:0.88rem;">' + (contextList || contextTag ? 'Try a different filter or add a new task.' : 'Enjoy your day or add a new task to get started.') + '</p></div>';
            return;
        }
        container.innerHTML = tasks.map(function(t) { return todayTaskHtml(t); }).join('');
    }

    function todayTaskHtml(task) {
        var statusClass = task.status === 'completed' ? 'checked' : '';
        var titleClass = task.status === 'completed' ? 'completed' : '';
        var selectedClass = currentTaskId && currentTaskId === task.id ? ' selected' : '';
        var dueDate = task.due_date ? '<span><i class="bi bi-calendar3"></i>' + escapeHtml(window.formatTaskDate ? window.formatTaskDate(task) : task.due_date) + '</span>' : '';
        var listBadge = task.list ? '<span class="badge-list" style="background:' + task.list.color + '20;color:' + task.list.color + ';"><i class="bi bi-folder2-open" style="font-size:0.7rem;"></i> ' + escapeHtml(task.list.name) + '</span>' : '';
        var tagBadges = (task.tags || []).map(function(t) { return '<span style="background:' + t.color + '20;color:' + t.color + ';padding:0.1rem 0.4rem;border-radius:4px;font-size:0.7rem;font-weight:500;">' + escapeHtml(t.name) + '</span>'; }).join('');
        var subtaskInfo = '';
        if (task.subtasks && task.subtasks.length > 0) {
            var done = task.subtasks.filter(function(s) { return s.is_completed; }).length;
            subtaskInfo = '<span><i class="bi bi-list-check"></i>' + done + '/' + task.subtasks.length + '</span>';
        }
        return '<div class="today-task-item' + selectedClass + '" data-task-id="' + task.id + '">' +
            '<div class="task-check ' + statusClass + '" data-task-id="' + task.id + '" role="checkbox" aria-checked="' + (task.status === 'completed') + '">' +
                (task.status === 'completed' ? '<i class="bi bi-check"></i>' : '') +
            '</div>' +
            '<div class="task-content" data-task-id="' + task.id + '">' +
                '<div class="task-title ' + titleClass + '">' + escapeHtml(task.title) + '</div>' +
                '<div class="task-meta">' + dueDate + ' ' + listBadge + ' ' + tagBadges + ' ' + subtaskInfo + '</div>' +
            '</div>' +
            '<div class="task-arrow"><i class="bi bi-chevron-right"></i></div>' +
        '</div>';
    }

    function openTaskDetail(taskId) {
        currentTaskId = taskId;
        highlightSelectedTask();
        showDetailPanelContent();
        loadTaskIntoPanel(taskId);
    }
    const _todayOpenTaskDetail = openTaskDetail;

    function highlightSelectedTask() {
        document.querySelectorAll('.today-task-item').forEach(function(el) {
            el.classList.toggle('selected', parseInt(el.dataset.taskId) === currentTaskId);
        });
    }

    function showDetailPanelContent() {
        document.getElementById('detailEmptyState').style.display = 'none';
        document.getElementById('detailFormWrapper').style.display = 'flex';
        document.querySelector('.today-layout').classList.add('detail-open');
    }

    function closeDetailPanel() {
        currentTaskId = null;
        document.getElementById('detailEmptyState').style.display = '';
        document.getElementById('detailFormWrapper').style.display = 'none';
        document.querySelector('.today-layout').classList.remove('detail-open');
        document.querySelectorAll('.today-task-item.selected').forEach(function(el) {
            el.classList.remove('selected');
        });
    }

    function loadTaskIntoPanel(taskId) {
        document.getElementById('detailTitle').value = '';
        document.getElementById('detailDescription').value = '';
        document.getElementById('detailPriority').value = 'medium';
        document.getElementById('detailReminder').value = 'none';
        document.getElementById('detailRepeat').value = 'none';
        document.getElementById('detailSubtasks').innerHTML = '<div style="font-size:0.82rem;color:var(--text-secondary);padding:0.25rem 0;">Loading...</div>';

        axios.get('/api/tasks/' + taskId).then(function(r) {
            var task = r.data;
            document.getElementById('detailTitle').value = task.title || '';
            document.getElementById('detailDescription').value = task.description || '';
            document.getElementById('detailPriority').value = task.priority || 'medium';
            document.getElementById('detailReminder').value = task.reminder || 'none';
            document.getElementById('detailRepeat').value = task.repeat || 'none';

            // Due date
            if (document.getElementById('detailDueDate')._flatpickr) {
                document.getElementById('detailDueDate')._flatpickr.destroy();
            }
            flatpickr('#detailDueDate', { dateFormat: 'Y-m-d', allowInput: true, defaultDate: task.due_date || null });

            // Due time
            if (document.getElementById('detailDueTime')._flatpickr) {
                document.getElementById('detailDueTime')._flatpickr.destroy();
            }
            flatpickr('#detailDueTime', { enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true, allowInput: true, defaultDate: task.due_time || null });

            // List
            axios.get('/api/task-lists').then(function(r2) {
                document.getElementById('detailList').innerHTML = buildModalListOptions(r2.data, task.list_id);
            });

            // Tags
            axios.get('/api/tags').then(function(r2) {
                _detailAllTags = r2.data || [];
                renderDetailTagsDropdown(task.tags || []);
            });

            // Subtasks
            renderSubtasks(task.subtasks || []);
        }).catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load task detail' });
        });
    }

    /* === Tags Dropdown === */
    function renderDetailTagsDropdown(selectedTags) {
        var selectedIds = selectedTags.map(function(t) { return String(t.id); });
        var menu = document.getElementById('detailTagsMenu');
        if (_detailAllTags.length === 0) {
            menu.innerHTML = '<div style="padding:0.5rem 0.65rem;font-size:0.85rem;color:var(--text-secondary);">No tags</div>';
        } else {
            menu.innerHTML = _detailAllTags.map(function(t) {
                var isSel = selectedIds.indexOf(String(t.id)) !== -1;
                return '<div class="tag-option' + (isSel ? ' selected' : '') + '" data-tag-id="' + t.id + '">' +
                    '<span class="tag-checkbox">' + (isSel ? '<i class="bi bi-check" style="font-size:0.65rem;"></i>' : '') + '</span>' +
                    '<span class="tag-color-dot" style="background:' + escapeHtml(t.color) + ';"></span>' +
                    '<span class="tag-name">' + escapeHtml(t.name) + '</span>' +
                '</div>';
            }).join('');
        }
        syncDetailTagsDisplay();
    }

    function syncDetailTagsDisplay() {
        var trigger = document.getElementById('detailTagsTrigger');
        var selectedContainer = trigger.querySelector('.tags-selected');
        var placeholder = trigger.querySelector('.tags-placeholder');
        var menu = document.getElementById('detailTagsMenu');
        var selected = Array.from(menu.querySelectorAll('.tag-option.selected')).map(function(el) { return el.dataset.tagId; });

        if (selected.length === 0) {
            selectedContainer.innerHTML = '';
            placeholder.style.display = '';
        } else {
            placeholder.style.display = 'none';
            selectedContainer.innerHTML = selected.map(function(id) {
                var tag = _detailAllTags.find(function(t) { return String(t.id) === id; });
                if (!tag) return '';
                return '<span class="tag-pill" data-tag-id="' + tag.id + '">' +
                    '<span class="tag-color" style="width:7px;height:7px;border-radius:50%;background:' + escapeHtml(tag.color) + ';display:inline-block;flex-shrink:0;"></span> ' +
                    escapeHtml(tag.name) +
                    '<span class="tag-remove" data-tag-id="' + tag.id + '">&times;</span>' +
                '</span>';
            }).join('');
        }
    }

    function toggleDetailTagOption(el) {
        el.classList.toggle('selected');
        var cb = el.querySelector('.tag-checkbox');
        cb.innerHTML = el.classList.contains('selected') ? '<i class="bi bi-check" style="font-size:0.65rem;"></i>' : '';
        syncDetailTagsDisplay();
    }

    function toggleDetailTagsDropdown() {
        var menu = document.getElementById('detailTagsMenu');
        var trigger = document.getElementById('detailTagsTrigger');
        menu.classList.toggle('open');
        trigger.classList.toggle('open');
    }

    function closeDetailTagsDropdown() {
        document.getElementById('detailTagsMenu').classList.remove('open');
        document.getElementById('detailTagsTrigger').classList.remove('open');
    }

    /* === Subtasks === */
    function renderSubtasks(subtasks) {
        var container = document.getElementById('detailSubtasks');
        if (!subtasks || subtasks.length === 0) {
            container.innerHTML = '<div style="font-size:0.82rem;color:var(--text-secondary);padding:0.25rem 0;">No subtasks</div>';
            return;
        }
        container.innerHTML = subtasks.map(function(s) {
            return '<div class="subtask-item">' +
                '<div class="subtask-check ' + (s.is_completed ? 'checked' : '') + '" data-subtask-id="' + s.id + '" role="checkbox" aria-checked="' + s.is_completed + '">' +
                    (s.is_completed ? '<i class="bi bi-check"></i>' : '') +
                '</div>' +
                '<div class="subtask-title ' + (s.is_completed ? 'completed' : '') + '">' + escapeHtml(s.title) + '</div>' +
                '<div class="subtask-actions">' +
                    '<button class="btn-icon" onclick="deleteDetailSubtask(' + s.id + ')" aria-label="Delete subtask"><i class="bi bi-trash"></i></button>' +
                '</div>' +
            '</div>';
        }).join('');
        container.querySelectorAll('.subtask-check').forEach(function(el) {
            el.addEventListener('click', function() {
                toggleDetailSubtask(parseInt(this.dataset.subtaskId));
            });
        });
    }

    function addSubtask() {
        var input = document.getElementById('newSubtaskInput');
        var title = input.value.trim();
        if (!title || !currentTaskId) return;
        axios.post('/api/subtasks', { task_id: currentTaskId, title: title }).then(function() {
            input.value = '';
            return axios.get('/api/tasks/' + currentTaskId);
        }).then(function(r) {
            renderSubtasks(r.data.subtasks || []);
            loadTodayTasks();
        }).catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add subtask' });
        });
    }

    function toggleDetailSubtask(id) {
        axios.post('/api/subtasks/' + id + '/toggle-complete').then(function() {
            return axios.get('/api/tasks/' + currentTaskId);
        }).then(function(r) {
            renderSubtasks(r.data.subtasks || []);
            loadTodayTasks();
        }).catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update subtask' });
        });
    }

    function deleteDetailSubtask(id) {
        axios.delete('/api/subtasks/' + id).then(function() {
            return axios.get('/api/tasks/' + currentTaskId);
        }).then(function(r) {
            renderSubtasks(r.data.subtasks || []);
            loadTodayTasks();
        }).catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete subtask' });
        });
    }

    /* === Save / Delete === */
    function saveDetailPanel() {
        if (!currentTaskId) return;
        var tagsMenu = document.getElementById('detailTagsMenu');
        var selectedTagIds = Array.from(tagsMenu.querySelectorAll('.tag-option.selected')).map(function(el) { return el.dataset.tagId; });
        var data = {
            title: document.getElementById('detailTitle').value,
            description: document.getElementById('detailDescription').value,
            priority: document.getElementById('detailPriority').value,
            due_date: document.getElementById('detailDueDate').value || null,
            due_time: document.getElementById('detailDueTime').value || null,
            list_id: document.getElementById('detailList').value || null,
            reminder: document.getElementById('detailReminder').value,
            repeat: document.getElementById('detailRepeat').value,
            tags: selectedTagIds
        };
        if (!data.title) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Title is required' });
            return;
        }
        axios.put('/api/tasks/' + currentTaskId, data).then(function() {
            Swal.fire({ icon: 'success', title: 'Saved!', timer: 1200, showConfirmButton: false });
            loadTodayTasks();
            if (typeof loadSidebarData === 'function') loadSidebarData();
            window.dispatchEvent(new CustomEvent('taskUpdated'));
        }).catch(function(error) {
            var msg = error.response && error.response.data && error.response.data.errors ? Object.values(error.response.data.errors).flat().join(', ') : 'Failed to save task';
            Swal.fire({ icon: 'error', title: 'Error', text: msg });
        });
    }

    function deleteDetailTask() {
        if (!currentTaskId) return;
        Swal.fire({
            title: 'Delete task?',
            text: 'This action cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Delete',
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed) {
                axios.delete('/api/tasks/' + currentTaskId).then(function() {
                    Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                    currentTaskId = null;
                    closeDetailPanel();
                    loadTodayTasks();
                    if (typeof loadSidebarData === 'function') loadSidebarData();
                    window.dispatchEvent(new CustomEvent('taskUpdated'));
                });
            }
        });
    }

    window.addEventListener('taskUpdated', function() {
        loadTodayTasks();
        if (currentTaskId) {
            highlightSelectedTask();
            loadTaskIntoPanel(currentTaskId);
        }
        fetchProgress();
    });
</script>
@endpush
