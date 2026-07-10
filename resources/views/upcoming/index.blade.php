@extends('layouts.app')

@section('title', 'Upcoming')

@push('header_action')
    <button class="btn-add-task" id="addTaskBtn" type="button">
        <i class="bi bi-plus-lg"></i> Add Task
    </button>
@endpush

@section('content')
<div class="animate-fade-in upcoming-master-detail">
<style>
.upcoming-master-detail { height:calc(100vh - 100px); display:flex; flex-direction:column; gap:0; }

/* Master-detail layout */
.upcoming-layout { display:flex; flex:1; gap:0; overflow:hidden; }
.upcoming-list-panel { flex:1; max-width:100%; display:flex; flex-direction:column; overflow:hidden; transition:flex 0.2s ease, max-width 0.2s ease; }
.upcoming-detail-panel { display:none; flex:0 0 35%; max-width:35%; flex-direction:column; overflow:hidden; background:var(--bg-card); border-left:1px solid var(--border-color); }
.upcoming-layout.detail-open .upcoming-list-panel { flex:0 0 65%; max-width:65%; border-right:1px solid var(--border-color); }
.upcoming-layout.detail-open .upcoming-detail-panel { display:flex; }

/* Task list */
.upcoming-task-list { flex:1; overflow-y:auto; padding-right:4px; }
.upcoming-task-list::-webkit-scrollbar { width:5px; }
.upcoming-task-list::-webkit-scrollbar-track { background:transparent; }
.upcoming-task-list::-webkit-scrollbar-thumb { background:var(--border-color); border-radius:10px; }

/* Section grid */
.upcoming-sections-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; align-items:stretch; }

/* Section card */
.upcoming-section { background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; margin-bottom:0; }
.upcoming-section-tasks { flex:1; }

.upcoming-section-header { display:flex; align-items:center; gap:0.6rem; padding:0 0 0.75rem 0; margin-bottom:0.75rem; border-bottom:1px solid var(--border-color); }
.upcoming-section-header .section-icon { width:28px; height:28px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:0.85rem; flex-shrink:0; }
.upcoming-section-header .section-label { font-weight:700; font-size:0.92rem; color:var(--text-primary); }
.upcoming-section-header .section-count { font-size:0.8rem; color:var(--text-secondary); font-weight:500; }

.upcoming-section-empty { text-align:center; padding:2rem 1rem; color:#94A3B8; font-size:0.85rem; border:1.5px dashed var(--border-color); border-radius:12px; flex:1; display:flex; align-items:center; justify-content:center; }

/* Task item */
.upcoming-task-item { display:flex; align-items:center; gap:0.85rem; padding:0.75rem 1rem; border-radius:12px; border:1.5px solid transparent; background:var(--bg-card); transition:all 0.15s ease; cursor:pointer; margin-bottom:0.4rem; }
.upcoming-task-item:hover { border-color:#D1D5DB; background:#F9FAFB; }
.upcoming-task-item.selected { border-color:var(--accent); background:#F1F5F9; box-shadow:0 0 0 1px var(--accent); }
.upcoming-section-tasks .upcoming-task-item:last-child { margin-bottom:0; }
.upcoming-task-item .task-content { flex:1; min-width:0; }
.upcoming-task-item .task-content .task-title { font-weight:600; font-size:0.9rem; color:var(--text-primary); margin-bottom:0.1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.upcoming-task-item .task-content .task-title.completed { text-decoration:line-through; color:var(--text-secondary); }
.upcoming-task-item .task-content .task-meta { display:flex; align-items:center; gap:0.6rem; font-size:0.75rem; color:#64748B; flex-wrap:wrap; }
.upcoming-task-item .task-content .task-meta i { font-size:0.72rem; margin-right:0.15rem; }
.upcoming-task-item .task-arrow { color:#CBD5E1; font-size:0.8rem; flex-shrink:0; }
.upcoming-task-item .task-check { width:20px; height:20px; border:2px solid var(--border-color); border-radius:6px; flex-shrink:0; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; }
.upcoming-task-item .task-check:hover { border-color:var(--success); }
.upcoming-task-item .task-check.checked { background:var(--success); border-color:var(--success); color:white; }
.upcoming-task-item .task-check.checked i { font-size:0.65rem; }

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
    .upcoming-master-detail { height:auto; min-height:calc(100vh - 100px); }
    .upcoming-layout { flex-direction:column; }
    .upcoming-list-panel { flex:none; max-width:100%; border-right:none !important; border-bottom:1px solid var(--border-color); max-height:50vh; }
    .upcoming-layout.detail-open .upcoming-list-panel { flex:none; max-width:100%; border-right:none !important; max-height:50vh; }
    .upcoming-detail-panel { flex:none; max-width:100%; min-height:50vh; border-left:none !important; }
    .upcoming-layout:not(.detail-open) .upcoming-detail-panel { display:none; }
}

@media (max-width:767.98px) {
    .upcoming-sections-grid { grid-template-columns:1fr; }
}
</style>

    <div class="upcoming-layout">
        <!-- Left: Task List -->
        <div class="upcoming-list-panel" id="upcomingListPanel">
            <div class="upcoming-task-list" id="upcomingTasksContainer">
                <div class="text-center py-5">
                    <div class="loading-spinner mx-auto mb-2"></div>
                    <div style="color:var(--text-secondary);font-size:0.9rem;">Loading upcoming tasks...</div>
                </div>
            </div>
        </div>

        <!-- Right: Detail Panel -->
        <div class="upcoming-detail-panel" id="upcomingDetailPanel">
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
                            <label for="detailDueDate">Date</label>
                            <input type="text" class="form-control" id="detailDueDate" placeholder="Pick a date">
                        </div>
                        <div class="detail-field">
                            <label for="detailDueTime">Time</label>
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
                        <label>Tag</label>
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
    let _detailAllTags = [];

    document.addEventListener('DOMContentLoaded', function() {
        loadUpcomingTasks();

        document.getElementById('detailSaveBtn').addEventListener('click', saveDetailPanel);
        document.getElementById('detailDeleteBtn').addEventListener('click', deleteDetailTask);
        document.getElementById('closeDetailBtn').addEventListener('click', closeDetailPanel);
        document.getElementById('addSubtaskBtn').addEventListener('click', addSubtask);
        document.getElementById('newSubtaskInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); addSubtask(); }
        });

        // Ensure our openTaskDetail isn't overridden by the Vite module
        window.openTaskDetail = _upOpenTaskDetail;

        // Delegated click on task container
        document.getElementById('upcomingTasksContainer').addEventListener('click', function(e) {
            var check = e.target.closest('.task-check');
            if (check) {
                e.stopPropagation();
                e.preventDefault();
                var id = parseInt(check.dataset.taskId);
                if (id) window.toggleTask(id);
                return;
            }
            var item = e.target.closest('.upcoming-task-item');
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
    });

    window.addEventListener('taskUpdated', function() {
        loadUpcomingTasks();
        if (currentTaskId) {
            highlightSelectedTask();
            loadTaskIntoPanel(currentTaskId);
        }
    });

    window.loadUpcoming = loadUpcomingTasks;

    function loadUpcomingTasks() {
        const container = document.getElementById('upcomingTasksContainer');
        container.innerHTML = '<div class="text-center py-5"><div class="loading-spinner mx-auto mb-2"></div><div style="color:var(--text-secondary);font-size:0.9rem;">Loading upcoming tasks...</div></div>';

        axios.get('/api/upcoming').then(function(r) {
            renderSections(r.data, container);
        }).catch(function() {
            container.innerHTML = '<div class="empty-state py-5"><i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:var(--danger);"></i><h5 style="color:var(--text-secondary);font-weight:600;">Failed to load tasks</h5></div>';
        });
    }

    function renderSections(groups, container) {
        var html = '';
        var sections = [
            { key: 'tomorrow', label: 'Tomorrow\'s Tasks', icon: 'bi-sunrise', color: '#7DD3FC' },
            { key: 'this_week', label: 'This Week\'s Tasks', icon: 'bi-calendar-week', color: '#C4B5FD' }
        ];

        sections.forEach(function(s) {
            var tasks = groups[s.key] || [];
            html += '<div class="upcoming-section">';
            html += '<div class="upcoming-section-header">';
            html += '<div class="section-icon" style="background:' + s.color + '20;color:' + s.color + ';"><i class="bi ' + s.icon + '"></i></div>';
            html += '<span class="section-label">' + s.label + '</span>';
            html += '<span class="section-count">(' + tasks.length + ')</span>';
            html += '</div>';
            if (tasks.length === 0) {
                var msg = s.key === 'tomorrow' ? 'No tasks for tomorrow.' : 'No tasks this week.';
                html += '<div class="upcoming-section-empty">' + msg + '</div>';
            } else {
                html += '<div class="upcoming-section-tasks">';
                tasks.forEach(function(t) { html += upcomingTaskHtml(t); });
                html += '</div>';
            }
            html += '</div>';
        });

        container.innerHTML = '<div class="upcoming-sections-grid">' + html + '</div>';
    }

    function upcomingTaskHtml(task) {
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
        return '<div class="upcoming-task-item' + selectedClass + '" data-task-id="' + task.id + '">' +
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
    const _upOpenTaskDetail = openTaskDetail;

    function highlightSelectedTask() {
        document.querySelectorAll('.upcoming-task-item').forEach(function(el) {
            el.classList.toggle('selected', parseInt(el.dataset.taskId) === currentTaskId);
        });
    }

    function showDetailPanelContent() {
        document.getElementById('detailEmptyState').style.display = 'none';
        document.getElementById('detailFormWrapper').style.display = 'flex';
        document.querySelector('.upcoming-layout').classList.add('detail-open');
    }

    function closeDetailPanel() {
        currentTaskId = null;
        document.getElementById('detailEmptyState').style.display = '';
        document.getElementById('detailFormWrapper').style.display = 'none';
        document.querySelector('.upcoming-layout').classList.remove('detail-open');
        document.querySelectorAll('.upcoming-task-item.selected').forEach(function(el) {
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
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load task details' });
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
        if (!trigger) return;
        var selectedContainer = trigger.querySelector('.tags-selected');
        var placeholder = trigger.querySelector('.tags-placeholder');
        var selectedIds = [];
        var menu = document.getElementById('detailTagsMenu');
        if (menu) {
            menu.querySelectorAll('.tag-option.selected').forEach(function(el) {
                selectedIds.push(el.dataset.tagId);
            });
        }
        if (selectedIds.length === 0) {
            selectedContainer.innerHTML = '';
            if (placeholder) placeholder.style.display = '';
        } else {
            if (placeholder) placeholder.style.display = 'none';
            selectedContainer.innerHTML = selectedIds.map(function(id) {
                var tag = _detailAllTags.find(function(t) { return String(t.id) === id; });
                if (!tag) return '';
                return '<span class="tag-pill" data-tag-id="' + tag.id + '">' +
                    escapeHtml(tag.name) +
                    '<span class="tag-remove" data-tag-id="' + tag.id + '">&times;</span>' +
                '</span>';
            }).join('');
        }
    }

    function toggleDetailTagsDropdown() {
        var dd = document.getElementById('detailTagsDropdown');
        if (!dd) return;
        var menu = document.getElementById('detailTagsMenu');
        if (dd.classList.contains('open')) {
            dd.classList.remove('open');
            if (menu) menu.classList.remove('open');
        } else {
            dd.classList.add('open');
            if (menu) menu.classList.add('open');
        }
    }

    function closeDetailTagsDropdown() {
        var dd = document.getElementById('detailTagsDropdown');
        if (dd) dd.classList.remove('open');
        var menu = document.getElementById('detailTagsMenu');
        if (menu) menu.classList.remove('open');
    }

    function toggleDetailTagOption(el) {
        el.classList.toggle('selected');
        var checkbox = el.querySelector('.tag-checkbox');
        if (el.classList.contains('selected')) {
            checkbox.innerHTML = '<i class="bi bi-check" style="font-size:0.65rem;"></i>';
        } else {
            checkbox.innerHTML = '';
        }
        syncDetailTagsDisplay();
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
                '<div class="subtask-check' + (s.is_completed ? ' checked' : '') + '" data-subtask-id="' + s.id + '" role="checkbox" aria-checked="' + s.is_completed + '">' +
                    (s.is_completed ? '<i class="bi bi-check"></i>' : '') +
                '</div>' +
                '<div class="subtask-title' + (s.is_completed ? ' completed' : '') + '">' + escapeHtml(s.title) + '</div>' +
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

        axios.post('/api/subtasks', { task_id: currentTaskId, title: title })
            .then(function() {
                input.value = '';
                return axios.get('/api/tasks/' + currentTaskId);
            })
            .then(function(r) {
                renderSubtasks(r.data.subtasks || []);
                loadUpcomingTasks();
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add subtask' });
            });
    }

    function toggleDetailSubtask(id) {
        axios.post('/api/subtasks/' + id + '/toggle-complete')
            .then(function() {
                return axios.get('/api/tasks/' + currentTaskId);
            })
            .then(function(r) {
                renderSubtasks(r.data.subtasks || []);
                loadUpcomingTasks();
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update subtask' });
            });
    }

    function deleteDetailSubtask(id) {
        axios.delete('/api/subtasks/' + id)
            .then(function() {
                return axios.get('/api/tasks/' + currentTaskId);
            })
            .then(function(r) {
                renderSubtasks(r.data.subtasks || []);
                loadUpcomingTasks();
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete subtask' });
            });
    }

    /* === Save / Delete === */
    function saveDetailPanel() {
        if (!currentTaskId) return;
        var selectedTagIds = [];
        var menu = document.getElementById('detailTagsMenu');
        if (menu) {
            menu.querySelectorAll('.tag-option.selected').forEach(function(el) {
                selectedTagIds.push(el.dataset.tagId);
            });
        }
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
            loadUpcomingTasks();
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
                    loadUpcomingTasks();
                    if (typeof loadSidebarData === 'function') loadSidebarData();
                    window.dispatchEvent(new CustomEvent('taskUpdated'));
                });
            }
        });
    }
</script>
@endpush
