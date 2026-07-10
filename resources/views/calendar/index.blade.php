@extends('layouts.app')

@section('title', 'Calendar')

@push('header_action')
    <button class="btn-add-task" id="addTaskBtn" type="button">
        <i class="bi bi-plus-lg"></i> Add Task
    </button>
@endpush

@section('content')
<div class="animate-fade-in calendar-master-detail">
<style>
.calendar-master-detail { height:calc(100vh - 100px); display:flex; flex-direction:column; gap:0; }

/* Master-detail layout */
.calendar-layout { display:flex; flex:1; gap:0; overflow:hidden; }
.calendar-list-panel { flex:1; max-width:100%; display:flex; flex-direction:column; overflow:hidden; transition:flex 0.2s ease, max-width 0.2s ease; }
.calendar-detail-panel { display:none; flex:0 0 35%; max-width:35%; flex-direction:column; overflow:hidden; background:var(--bg-card); border-left:1px solid var(--border-color); }
.calendar-layout.detail-open .calendar-list-panel { flex:0 0 65%; max-width:65%; border-right:1px solid var(--border-color); }
.calendar-layout.detail-open .calendar-detail-panel { display:flex; }

.view-pills { display:flex; gap:0.25rem; background:#F1F5F9; padding:0.2rem; border-radius:50px; }
.pill-btn { border:none; background:transparent; color:var(--text-secondary); font-size:0.8rem; font-weight:600; padding:0.35rem 0.85rem; border-radius:50px; cursor:pointer; transition:all 0.2s ease; font-family:'Inter',sans-serif; }
.pill-btn:hover { color:var(--text-primary); }
.pill-btn.active { background:#FFFFFF; color:var(--text-primary); box-shadow:0 1px 3px rgba(0,0,0,0.1); }
.nav-btn { border:1px solid var(--border-color); border-radius:8px; background:transparent; color:var(--text-secondary); width:34px; height:34px; display:flex; align-items:center; justify-content:center; transition:all 0.2s ease; }
.nav-btn:hover { background:var(--bg-primary); color:var(--text-primary); }
.today-btn { background:var(--accent); color:white; border:none; border-radius:8px; font-weight:500; font-size:0.8rem; padding:0.35rem 0.75rem; transition:all 0.2s ease; font-family:'Inter',sans-serif; }
.today-btn:hover { background:#2D3A4F; transform:translateY(-1px); box-shadow:0 4px 12px rgba(30,41,59,0.25); color:white; }

/* Day View */
.day-planner { display:flex; flex-direction:column; }
.day-section { display:flex; border-bottom:1px solid var(--border-color); }
.day-section-label { width:60px; flex-shrink:0; padding:0.75rem 0.5rem; font-size:0.75rem; font-weight:600; color:var(--text-secondary); text-align:right; border-right:1px solid var(--border-color); }
.day-section-events { flex:1; padding:0.5rem; display:flex; gap:0.5rem; flex-wrap:wrap; }
.hour-row { display:flex; border-bottom:1px solid #F1F5F9; min-height:60px; cursor:pointer; transition:background 0.15s ease; }
.hour-row:hover { background:rgba(30,41,59,0.02); }
.hour-row:last-child { border-bottom:none; }
.hour-label { width:60px; flex-shrink:0; padding:0.5rem 0.5rem; font-size:0.8rem; color:#64748B; text-align:right; border-right:1px solid var(--border-color); padding-top:0.4rem; font-weight:500; }
.hour-content { flex:1; padding:0.35rem; display:flex; gap:0.4rem; flex-wrap:wrap; align-items:flex-start; min-height:52px; }
.event-card { background:#FFFFFF; border:1px solid var(--border-color); border-radius:10px; padding:0.5rem 0.65rem; cursor:pointer; transition:all 0.2s ease; width:100%; max-width:400px; }
.event-card:hover { border-color:#D1D5DB; box-shadow:0 2px 8px rgba(0,0,0,0.06); transform:translateY(-1px); }
.event-card.selected { border-color:var(--accent); box-shadow:0 0 0 1px var(--accent); background:#F1F5F9; }
.event-card.completed { opacity:0.55; }
.event-card.active-task { border-color:#EF4444; border-width:2px; box-shadow:0 0 0 2px rgba(239,68,68,0.15), 0 2px 8px rgba(0,0,0,0.06); background:#FFF5F5; }
.event-card.completed .event-title { text-decoration:line-through; color:var(--text-secondary); }
.event-title { font-size:0.85rem; font-weight:600; color:var(--text-primary); margin-bottom:0.15rem; }
.event-meta { display:flex; align-items:center; gap:0.5rem; font-size:0.72rem; color:var(--text-secondary); flex-wrap:wrap; }
.event-list-badge { font-size:0.65rem; font-weight:600; padding:0.1rem 0.45rem; border-radius:4px; color:white; }

/* Small event card for week view */
.week-event-card { background:var(--bg-card); border:none; border-left:3px solid; border-radius:4px; padding:0.15rem 0.35rem; cursor:pointer; font-size:0.68rem; line-height:1.3; margin-bottom:1px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; transition:background 0.15s; }
.week-event-card:hover { background:#F1F5F9; }
.week-event-card.completed { opacity:0.5; text-decoration:line-through; }
.week-event-card .week-event-time { font-weight:500; opacity:0.7; }
.week-event-card.active-task { border-left-width:5px; box-shadow:0 0 0 2px rgba(30,41,59,0.15); background:#F8FAFC; }

/* Current Time Indicator */
.day-planner { position:relative; }
.time-indicator { position:absolute; left:60px; right:0; height:2px; background:#EF4444; z-index:10; pointer-events:none; transition:top 0.5s linear; }
.time-indicator .time-indicator-dot { position:absolute; left:-5px; top:-4.5px; width:11px; height:11px; background:#EF4444; border-radius:50%; }
.week-grid-wrap { position:relative; }
.week-time-indicator { position:absolute; left:60px; right:0; height:2px; background:#EF4444; z-index:10; pointer-events:none; transition:top 0.5s linear; }
.week-time-indicator .time-indicator-dot { position:absolute; left:-5px; top:-4.5px; width:11px; height:11px; background:#EF4444; border-radius:50%; }
.week-grid { position:relative; }

/* Week View */
.week-grid { display:grid; grid-template-columns:60px repeat(7,1fr); min-width:700px; }
.week-header-cell { padding:0.65rem 0.4rem; text-align:center; font-weight:600; font-size:0.75rem; color:var(--text-secondary); border-right:1px solid var(--border-color); border-bottom:2px solid var(--border-color); background:var(--bg-card); }
.week-header-cell:first-child { border-right:1px solid var(--border-color); color:transparent; }
.week-header-cell .day-name { display:block; text-transform:uppercase; letter-spacing:0.05em; }
.week-header-cell .day-number { display:block; font-size:1.1rem; color:var(--text-primary); margin-top:0.1rem; }
.week-header-cell.today .day-number { background:var(--accent); color:white; width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; }
.week-hour-cell { border-right:1px solid var(--border-color); border-bottom:1px solid #F1F5F9; padding:1px; min-height:36px; position:relative; overflow-y:auto; }
.week-hour-cell:last-child { border-right:none; }
.week-hour-cell.today-cell { background:rgba(30,41,59,0.02); }
.week-label-cell { font-size:0.8rem; color:#64748B; text-align:right; padding:0.35rem 0.5rem; border-right:1px solid var(--border-color); border-bottom:1px solid #F1F5F9; font-weight:500; }

/* Month View */
.month-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:0; }
.month-day-header { text-align:center; font-weight:600; font-size:0.75rem; color:var(--text-secondary); padding:0.5rem 0; text-transform:uppercase; letter-spacing:0.05em; }
.month-cell { border:1px solid var(--border-color); padding:0.4rem; cursor:pointer; transition:all 0.15s ease; display:flex; flex-direction:column; min-height:90px; position:relative; }
.month-cell:hover { background:rgba(30,41,59,0.03); }
.month-cell.other-month { opacity:0.35; }
.month-cell.today { border-color:var(--accent); border-width:2px; background:rgba(30,41,59,0.03); }
.month-cell .month-day-num { font-weight:600; font-size:0.85rem; color:var(--text-primary); margin-bottom:0.15rem; }
.month-cell .month-events { display:flex; flex-direction:column; gap:2px; flex:1; }
.month-cell .month-event-item { display:flex; align-items:center; gap:0.3rem; font-size:0.7rem; color:var(--text-primary); cursor:pointer; padding:0.1rem 0.2rem; border-radius:3px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; transition:background 0.15s; }
.month-cell .month-event-item:hover { background:#F1F5F9; }
.month-cell .month-event-item .evt-dot { width:7px; height:7px; border-radius:50%; flex-shrink:0; }
.month-cell .month-event-item .evt-title { flex:1; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.month-cell .month-event-item.completed { opacity:0.5; text-decoration:line-through; }
.month-cell .more-text { font-size:0.65rem; color:var(--text-secondary); font-weight:500; cursor:pointer; padding:0.1rem 0.2rem; }

/* Calendar view containers */
.calendar-view { flex:1; overflow-y:auto; padding-right:4px; }
.calendar-view::-webkit-scrollbar { width:5px; }
.calendar-view::-webkit-scrollbar-track { background:transparent; }
.calendar-view::-webkit-scrollbar-thumb { background:var(--border-color); border-radius:10px; }
.calendar-view .card { border-radius:16px; }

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

/* Responsive */
@media (max-width:991.98px) {
    .calendar-master-detail { height:auto; min-height:calc(100vh - 100px); }
    .calendar-layout { flex-direction:column; }
    .calendar-list-panel { flex:none; max-width:100%; border-right:none !important; border-bottom:1px solid var(--border-color); max-height:50vh; }
    .calendar-layout.detail-open .calendar-list-panel { flex:none; max-width:100%; border-right:none !important; max-height:50vh; }
    .calendar-detail-panel { flex:none; max-width:100%; min-height:50vh; border-left:none !important; }
    .calendar-layout:not(.detail-open) .calendar-detail-panel { display:none; }
}

@media (max-width:768px) {
    .view-pills { display:none; }
    .hour-label { width:45px; font-size:0.7rem; }
    .day-section-label { width:45px; font-size:0.7rem; }
    .week-grid { grid-template-columns:45px repeat(7,1fr); min-width:0; font-size:0.75rem; }
    .month-cell { min-height:60px; padding:0.25rem; }
    .month-cell .month-day-num { font-size:0.75rem; }
    .event-card { max-width:100%; }
}
</style>

    <div class="calendar-layout">
        <!-- Left: Calendar Views -->
        <div class="calendar-list-panel" id="calendarListPanel">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="nav-btn" onclick="navigateCalendar(-1)"><i class="bi bi-chevron-left"></i></button>
                    <h5 class="fw-bold mb-0" id="calendarHeaderTitle"></h5>
                    <button class="nav-btn" onclick="navigateCalendar(1)"><i class="bi bi-chevron-right"></i></button>
                    <button class="today-btn" onclick="goToToday()">Today</button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="view-pills" id="viewToggle">
                        <button class="pill-btn" data-view="day" onclick="switchView('day')">Day</button>
                        <button class="pill-btn" data-view="week" onclick="switchView('week')">Week</button>
                        <button class="pill-btn active" data-view="month" onclick="switchView('month')">Month</button>
                    </div>
                </div>
            </div>

            <div id="calendarLoading" class="text-center py-5" style="display:none;">
                <div class="loading-spinner mx-auto mb-2"></div>
                <div style="color:var(--text-secondary);font-size:0.9rem;">Loading...</div>
            </div>

            <div id="dayViewContainer" class="calendar-view" style="display:none;">
                <div class="card p-0">
                    <div id="dayPlanner" class="day-planner"></div>
                </div>
            </div>

            <div id="weekViewContainer" class="calendar-view" style="display:none;">
                <div class="card p-0">
                    <div style="overflow-x:auto;">
                        <div class="week-grid-wrap">
                            <div id="weekPlanner" class="week-grid"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="monthViewContainer" class="calendar-view">
                <div class="card p-3">
                    <div id="monthGrid"></div>
                </div>
            </div>
        </div>

        <!-- Right: Detail Panel -->
        <div class="calendar-detail-panel" id="calendarDetailPanel">
            <div class="detail-empty-state" id="detailEmptyState">
                <i class="bi bi-list-task"></i>
                <p>Select a task to view details</p>
            </div>

            <div id="detailFormWrapper" style="display:none;flex-direction:column;height:100%;">
                <div class="detail-panel-header">
                    <h5>Task Details</h5>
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
    let currentView = 'month';
    let currentDate = new Date();
    let currentTaskId = null;
    let _detailAllTags = [];
    let timeIndicatorInterval = null;

    function startTimeIndicator() {
        if (timeIndicatorInterval) clearInterval(timeIndicatorInterval);
        if (currentView === 'day') updateDayTimeIndicator();
        else if (currentView === 'week') updateWeekTimeIndicator();
        timeIndicatorInterval = setInterval(function() {
            if (currentView === 'day') updateDayTimeIndicator();
            else if (currentView === 'week') updateWeekTimeIndicator();
        }, 60000);
    }

    function stopTimeIndicator() {
        if (timeIndicatorInterval) {
            clearInterval(timeIndicatorInterval);
            timeIndicatorInterval = null;
        }
        document.querySelectorAll('.time-indicator, .week-time-indicator').forEach(function(el) { el.remove(); });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.innerWidth <= 768) {
            switchView('day');
        } else {
            switchView('month');
        }

        document.getElementById('detailSaveBtn').addEventListener('click', saveDetailPanel);
        document.getElementById('detailDeleteBtn').addEventListener('click', deleteDetailTask);
        document.getElementById('closeDetailBtn').addEventListener('click', closeDetailPanel);
        document.getElementById('addSubtaskBtn').addEventListener('click', addSubtask);
        document.getElementById('newSubtaskInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); addSubtask(); }
        });

        // Ensure our openTaskDetail isn't overridden by the Vite module
        window.openTaskDetail = _calOpenTaskDetail;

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
            if (dd && !dd.contains(e.target)) { closeDetailTagsDropdown(); }
        });

        // Delegated click on event cards in calendar views
        document.getElementById('dayViewContainer').addEventListener('click', function(e) {
            var card = e.target.closest('.event-card');
            if (!card) { 
                var row = e.target.closest('.hour-row');
                if (!row) return;
                var hourLabel = row.querySelector('.hour-label');
                if (!hourLabel) return;
                var dateStr = formatDate(currentDate);
                var h = hourLabel.textContent.trim().substring(0, 2);
                openAddTaskWithTime(dateStr, h + ':00');
                return;
            }
            e.stopPropagation();
            var taskId = parseInt(card.dataset.taskId);
            if (taskId) openTaskDetail(taskId);
        });
        document.getElementById('weekViewContainer').addEventListener('click', function(e) {
            var card = e.target.closest('.week-event-card');
            if (!card) return;
            e.stopPropagation();
            var taskId = parseInt(card.dataset.taskId);
            if (taskId) openTaskDetail(taskId);
        });
        document.getElementById('monthViewContainer').addEventListener('click', function(e) {
            var item = e.target.closest('.month-event-item');
            if (item) {
                e.stopPropagation();
                var taskId = parseInt(item.dataset.taskId);
                if (taskId) openTaskDetail(taskId);
                return;
            }
            var cell = e.target.closest('.month-cell');
            if (!cell) return;
            var dateStr = cell.dataset.date;
            if (dateStr) openAddTaskWithTime(dateStr, '');
        });
    });

    window.addEventListener('taskUpdated', function() {
        if (currentView === 'day') renderDayView(new Date(currentDate));
        else if (currentView === 'week') renderWeekView(new Date(currentDate));
        else if (currentView === 'month') renderMonthView(currentDate.getMonth(), currentDate.getFullYear());
        if (currentTaskId) {
            highlightSelectedTask();
            loadTaskIntoPanel(currentTaskId);
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768 && currentView !== 'day') {
            switchView('day');
        } else if (currentView === 'day') {
            updateDayTimeIndicator();
        } else if (currentView === 'week') {
            updateWeekTimeIndicator();
        }
    });

    function showLoading() {
        document.getElementById('calendarLoading').style.display = '';
    }

    function hideLoading() {
        document.getElementById('calendarLoading').style.display = 'none';
    }

    function formatDate(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + day;
    }

    function getWeekStart(d) {
        const date = new Date(d);
        const day = date.getDay();
        const diff = date.getDate() - day + (day === 0 ? -6 : 1);
        date.setDate(diff);
        date.setHours(0, 0, 0, 0);
        return date;
    }

    function getWeekEnd(d) {
        const start = getWeekStart(d);
        const end = new Date(start);
        end.setDate(end.getDate() + 6);
        return end;
    }

    function switchView(view) {
        stopTimeIndicator();
        currentView = view;
        document.querySelectorAll('.calendar-view').forEach(function(v) { v.style.display = 'none'; });
        document.getElementById(view + 'ViewContainer').style.display = '';
        document.querySelectorAll('.pill-btn').forEach(function(b) { b.classList.remove('active'); });
        document.querySelector('.pill-btn[data-view="' + view + '"]').classList.add('active');
        if (view === 'day') {
            renderDayView(new Date(currentDate));
            startTimeIndicator();
        } else if (view === 'week') {
            renderWeekView(new Date(currentDate));
            startTimeIndicator();
        } else if (view === 'month') {
            renderMonthView(currentDate.getMonth(), currentDate.getFullYear());
        }
    }

    function navigateCalendar(delta) {
        if (currentView === 'day') {
            currentDate.setDate(currentDate.getDate() + delta);
            renderDayView(new Date(currentDate));
        } else if (currentView === 'week') {
            currentDate.setDate(currentDate.getDate() + (delta * 7));
            renderWeekView(new Date(currentDate));
        } else if (currentView === 'month') {
            currentDate.setMonth(currentDate.getMonth() + delta);
            renderMonthView(currentDate.getMonth(), currentDate.getFullYear());
        }
    }

    function goToToday() {
        currentDate = new Date();
        if (currentView === 'day') renderDayView(new Date(currentDate));
        else if (currentView === 'week') renderWeekView(new Date(currentDate));
        else if (currentView === 'month') renderMonthView(currentDate.getMonth(), currentDate.getFullYear());
    }

    function updateHeaderTitle() {
        const el = document.getElementById('calendarHeaderTitle');
        if (currentView === 'day') {
            el.textContent = currentDate.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
        } else if (currentView === 'week') {
            const start = getWeekStart(currentDate);
            const end = getWeekEnd(currentDate);
            const fmtStart = start.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
            const fmtEnd = end.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
            el.textContent = fmtStart + ' - ' + fmtEnd;
        } else if (currentView === 'month') {
            el.textContent = currentDate.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
        }
    }

    /* === Day View === */
    function renderDayView(date) {
        const dateStr = formatDate(date);
        currentDate = new Date(date);
        showLoading();
        updateHeaderTitle();
        axios.get('/api/calendar/day/' + dateStr)
            .then(function(response) {
                const tasks = response.data.tasks || [];
                const allDayTasks = tasks.filter(function(t) { return !t.due_time; });
                const timedTasks = tasks.filter(function(t) { return t.due_time; });
                var html = '';
                if (allDayTasks.length > 0) {
                    html += '<div class="day-section">' +
                        '<div class="day-section-label">All Day</div>' +
                        '<div class="day-section-events">';
                    allDayTasks.forEach(function(t) { html += eventCardHtml(t); });
                    html += '</div></div>';
                }
                for (var hour = 0; hour < 24; hour++) {
                    var hLabel = String(hour).padStart(2, '0') + ':00';
                    var hourTasks = timedTasks.filter(function(t) {
                        return t.due_time && parseInt(t.due_time.split(':')[0]) === hour;
                    });
                    html += '<div class="hour-row" data-hour="' + hour + '" onclick="openAddTaskWithTime(\'' + dateStr + '\',\'' + hLabel + '\')">' +
                        '<div class="hour-label">' + hLabel + '</div>' +
                        '<div class="hour-content">';
                    if (hourTasks.length > 0) {
                        hourTasks.forEach(function(t) { html += eventCardHtml(t); });
                    }
                    html += '</div></div>';
                }
                document.getElementById('dayPlanner').innerHTML = html;
                highlightSelectedTask();
                highlightActiveTasks(timedTasks);
                updateDayTimeIndicator();
                hideLoading();
            })
            .catch(function() { hideLoading(); });
    }

    function updateDayTimeIndicator() {
        var planner = document.getElementById('dayPlanner');
        if (!planner) return;
        var existing = planner.querySelector('.time-indicator');
        if (existing) existing.remove();
        var now = new Date();
        var curHour = now.getHours();
        var curMin = now.getMinutes();
        var hourRow = planner.querySelector('.hour-row[data-hour="' + curHour + '"]');
        if (!hourRow) {
            if (curHour >= 24) {
                var lastRow = planner.querySelector('.hour-row:last-child');
                if (lastRow) {
                    var ind = document.createElement('div');
                    ind.className = 'time-indicator';
                    ind.style.top = (lastRow.offsetTop + lastRow.offsetHeight) + 'px';
                    planner.appendChild(ind);
                }
            }
            return;
        }
        var topOffset = hourRow.offsetTop + (curMin / 60) * hourRow.offsetHeight;
        var ind = document.createElement('div');
        ind.className = 'time-indicator';
        ind.style.top = topOffset + 'px';
        planner.appendChild(ind);
    }

    function updateWeekTimeIndicator() {
        var wrap = document.querySelector('.week-grid-wrap');
        if (!wrap) return;
        var existing = wrap.querySelector('.week-time-indicator');
        if (existing) existing.remove();
        var now = new Date();
        var curHour = now.getHours();
        var curMin = now.getMinutes();
        var cells = wrap.querySelectorAll('.week-label-cell');
        var targetCell = null;
        for (var i = 0; i < cells.length; i++) {
            var txt = cells[i].textContent.trim();
            var h = parseInt(txt.split(':')[0]);
            if (h === curHour) { targetCell = cells[i]; break; }
        }
        if (!targetCell) {
            if (curHour >= 24) {
                var last = cells[cells.length - 1];
                if (last) {
                    var ind = document.createElement('div');
                    ind.className = 'week-time-indicator';
                    ind.style.top = (last.offsetTop + last.offsetHeight) + 'px';
                    wrap.appendChild(ind);
                }
            }
            return;
        }
        var grid = wrap.querySelector('.week-grid');
        var topOffset = targetCell.offsetTop + (curMin / 60) * targetCell.offsetHeight;
        var ind = document.createElement('div');
        ind.className = 'week-time-indicator';
        ind.style.top = topOffset + 'px';
        wrap.appendChild(ind);
    }

    function highlightActiveTasks(timedTasks) {
        var now = new Date();
        var curHour = now.getHours();
        var curMin = now.getMinutes();
        var todayStr = formatDate(now);
        var today = now.toDateString() === currentDate.toDateString();
        timedTasks.forEach(function(t) {
            if (!t.due_time) return;
            var parts = t.due_time.split(':');
            var th = parseInt(parts[0]);
            var tm = parseInt(parts[1]);
            var isActive = today && (th < curHour || (th === curHour && tm <= curMin));
            var cards = document.querySelectorAll('.event-card[data-task-id="' + t.id + '"], .week-event-card[data-task-id="' + t.id + '"]');
            cards.forEach(function(c) {
                if (isActive && t.status !== 'completed') {
                    c.classList.add('active-task');
                } else {
                    c.classList.remove('active-task');
                }
            });
        });
    }

    /* === Week View === */
    function renderWeekView(date) {
        const start = getWeekStart(date);
        const end = getWeekEnd(date);
        currentDate = new Date(date);
        showLoading();
        updateHeaderTitle();
        const startMonth = start.getMonth();
        const startYear = start.getFullYear();
        const endMonth = end.getMonth();
        const endYear = end.getFullYear();
        var monthsToFetch = [];
        if (startYear === endYear && startMonth === endMonth) {
            monthsToFetch.push({ month: startMonth + 1, year: startYear });
        } else {
            monthsToFetch.push({ month: startMonth + 1, year: startYear });
            monthsToFetch.push({ month: endMonth + 1, year: endYear });
        }
        var requests = monthsToFetch.map(function(m) { return axios.get('/api/calendar?month=' + m.month + '&year=' + m.year); });
        Promise.all(requests)
            .then(function(responses) {
                var allTasks = [];
                responses.forEach(function(r) { allTasks = allTasks.concat(r.data.tasks || []); });
                const startStr = formatDate(start);
                const endStr = formatDate(end);
                const weekTasks = allTasks.filter(function(t) { return t.due_date >= startStr && t.due_date <= endStr; });
                const today = new Date();
                const todayStr = formatDate(today);
                var html = '';
                const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                html += '<div class="week-header-cell"></div>';
                for (var i = 0; i < 7; i++) {
                    var d = new Date(start);
                    d.setDate(start.getDate() + i);
                    const dStr = formatDate(d);
                    const isToday = dStr === todayStr;
                    html += '<div class="week-header-cell' + (isToday ? ' today' : '') + '" onclick="switchToDayView(\'' + dStr + '\')" style="cursor:pointer;">' +
                        '<span class="day-name">' + dayNames[i] + '</span>' +
                        '<span class="day-number">' + d.getDate() + '</span>' +
                    '</div>';
                }
                var timedWeekTasks = [];
                for (var hour = 0; hour < 24; hour++) {
                    const hLabel = String(hour).padStart(2, '0') + ':00';
                    html += '<div class="week-label-cell">' + hLabel + '</div>';
                    for (var i = 0; i < 7; i++) {
                        var d = new Date(start);
                        d.setDate(start.getDate() + i);
                        const dStr = formatDate(d);
                        const isToday = dStr === todayStr;
                        const hourTasks = weekTasks.filter(function(t) {
                            return t.due_date === dStr && t.due_time && parseInt(t.due_time.split(':')[0]) === hour;
                        });
                        timedWeekTasks = timedWeekTasks.concat(hourTasks);
                        html += '<div class="week-hour-cell' + (isToday ? ' today-cell' : '') + '">';
                        hourTasks.forEach(function(t) { html += weekEventCardHtml(t); });
                        html += '</div>';
                    }
                }
                document.getElementById('weekPlanner').innerHTML = html;
                highlightSelectedTask();
                highlightActiveTasks(timedWeekTasks);
                updateWeekTimeIndicator();
                hideLoading();
            })
            .catch(function() { hideLoading(); });
    }

    /* === Month View === */
    function renderMonthView(month, year) {
        currentDate.setMonth(month);
        currentDate.setFullYear(year);
        showLoading();
        updateHeaderTitle();
        axios.get('/api/calendar?month=' + (month + 1) + '&year=' + year)
            .then(function(response) {
                const tasks = response.data.tasks || [];
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, month, 0).getDate();
                const today = new Date();
                const todayStr = formatDate(today);
                var html = '<div class="month-grid">';
                const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                dayNames.forEach(function(d) { html += '<div class="month-day-header">' + d + '</div>'; });
                const firstDayOfWeek = firstDay === 0 ? 6 : firstDay - 1;
                for (var i = firstDayOfWeek - 1; i >= 0; i--) {
                    html += '<div class="month-cell other-month"><div class="month-day-num">' + (daysInPrevMonth - i) + '</div></div>';
                }
                for (var day = 1; day <= daysInMonth; day++) {
                    const dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                    const isToday = dateStr === todayStr;
                    const dayTasks = tasks.filter(function(t) { return t.due_date === dateStr; });
                    html += '<div class="month-cell' + (isToday ? ' today' : '') + '" data-date="' + dateStr + '">' +
                        '<div class="month-day-num">' + day + '</div>';
                    if (dayTasks.length > 0) {
                        html += '<div class="month-events">';
                        const maxLines = 3;
                        var shown = 0;
                        dayTasks.forEach(function(t) {
                            if (shown >= maxLines) return;
                            shown++;
                            const listColor = t.list ? t.list.color : '#7DD3FC';
                            const completedClass = t.status === 'completed' ? ' completed' : '';
                            html += '<div class="month-event-item' + completedClass + '" data-task-id="' + t.id + '">' +
                                '<span class="evt-dot" style="background:' + listColor + ';"></span>' +
                                '<span class="evt-title">' + escapeHtml(t.title) + '</span>' +
                            '</div>';
                        });
                        if (dayTasks.length > maxLines) {
                            html += '<span class="more-text" onclick="event.stopPropagation();switchToDayView(\'' + dateStr + '\')">+' + (dayTasks.length - maxLines) + ' more</span>';
                        }
                        html += '</div>';
                    }
                    html += '</div>';
                }
                const totalCells = firstDayOfWeek + daysInMonth;
                const remainingCells = (7 - (totalCells % 7)) % 7;
                for (var i = 1; i <= remainingCells; i++) {
                    html += '<div class="month-cell other-month"><div class="month-day-num">' + i + '</div></div>';
                }
                html += '</div>';
                document.getElementById('monthGrid').innerHTML = html;
                highlightSelectedTask();
                hideLoading();
            })
            .catch(function() { hideLoading(); });
    }

    function switchToDayView(dateStr) {
        const parts = dateStr.split('-');
        currentDate = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        switchView('day');
    }

    function eventCardHtml(task) {
        const time = task.due_time ? task.due_time.substring(0, 5) : '';
        const listName = task.list ? task.list.name : '';
        const listColor = task.list ? task.list.color : '';
        const selectedClass = currentTaskId && currentTaskId === task.id ? ' selected' : '';
        const completedClass = task.status === 'completed' ? ' completed' : '';
        return '<div class="event-card' + selectedClass + completedClass + '" data-task-id="' + task.id + '">' +
            '<div class="event-title">' + escapeHtml(task.title) + '</div>' +
            '<div class="event-meta">' +
                (time ? '<span><i class="bi bi-clock" style="font-size:0.65rem;"></i> ' + time + '</span>' : '') +
                (listName ? '<span class="event-list-badge" style="background:' + listColor + ';">' + escapeHtml(listName) + '</span>' : '') +
            '</div>' +
        '</div>';
    }

    function weekEventCardHtml(task) {
        const time = task.due_time ? task.due_time.substring(0, 5) : '';
        const listColor = task.list ? task.list.color : '#7DD3FC';
        const completedClass = task.status === 'completed' ? ' completed' : '';
        return '<div class="week-event-card' + completedClass + '" data-task-id="' + task.id + '" style="border-left-color:' + listColor + ';">' +
            (time ? '<span class="week-event-time">' + time + '</span> ' : '') +
            escapeHtml(task.title) +
        '</div>';
    }

    function escapeHtml(text) {
        if (text == null) return '';
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    function openAddTaskWithTime(date, time) {
        const addBtn = document.getElementById('addTaskBtn');
        if (addBtn) addBtn.click();
        setTimeout(function() {
            const dateInput = document.getElementById('taskDueDate');
            const timeInput = document.getElementById('taskDueTime');
            if (dateInput && dateInput._flatpickr) dateInput._flatpickr.setDate(date);
            if (timeInput && timeInput._flatpickr) {
                if (time) {
                    timeInput._flatpickr.setDate(time);
                }
            }
        }, 100);
    }

    /* === Open / Close Detail Panel === */
    function openTaskDetail(taskId) {
        currentTaskId = taskId;
        highlightSelectedTask();
        showDetailPanelContent();
        loadTaskIntoPanel(taskId);
    }
    const _calOpenTaskDetail = openTaskDetail;

    function highlightSelectedTask() {
        document.querySelectorAll('.event-card.selected').forEach(function(el) { el.classList.remove('selected'); });
        document.querySelectorAll('.event-card[data-task-id="' + currentTaskId + '"]').forEach(function(el) { el.classList.add('selected'); });
    }

    function showDetailPanelContent() {
        document.getElementById('detailEmptyState').style.display = 'none';
        document.getElementById('detailFormWrapper').style.display = 'flex';
        document.querySelector('.calendar-layout').classList.add('detail-open');
    }

    function closeDetailPanel() {
        currentTaskId = null;
        document.getElementById('detailEmptyState').style.display = '';
        document.getElementById('detailFormWrapper').style.display = 'none';
        document.querySelector('.calendar-layout').classList.remove('detail-open');
        document.querySelectorAll('.event-card.selected').forEach(function(el) { el.classList.remove('selected'); });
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

            if (document.getElementById('detailDueDate')._flatpickr) {
                document.getElementById('detailDueDate')._flatpickr.destroy();
            }
            flatpickr('#detailDueDate', { dateFormat: 'Y-m-d', allowInput: true, defaultDate: task.due_date || null });

            if (document.getElementById('detailDueTime')._flatpickr) {
                document.getElementById('detailDueTime')._flatpickr.destroy();
            }
            flatpickr('#detailDueTime', { enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true, allowInput: true, defaultDate: task.due_time || null });

            axios.get('/api/task-lists').then(function(r2) {
                document.getElementById('detailList').innerHTML = buildModalListOptions(r2.data, task.list_id);
            });

            axios.get('/api/tags').then(function(r2) {
                _detailAllTags = r2.data || [];
                renderDetailTagsDropdown(task.tags || []);
            });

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
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add subtask' });
            });
    }

    function toggleDetailSubtask(id) {
        axios.post('/api/subtasks/' + id + '/toggle-complete')
            .then(function() { return axios.get('/api/tasks/' + currentTaskId); })
            .then(function(r) { renderSubtasks(r.data.subtasks || []); })
            .catch(function() { Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update subtask' }); });
    }

    function deleteDetailSubtask(id) {
        axios.delete('/api/subtasks/' + id)
            .then(function() { return axios.get('/api/tasks/' + currentTaskId); })
            .then(function(r) { renderSubtasks(r.data.subtasks || []); })
            .catch(function() { Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete subtask' }); });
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
                    if (typeof loadSidebarData === 'function') loadSidebarData();
                    window.dispatchEvent(new CustomEvent('taskUpdated'));
                });
            }
        });
    }

</script>
@endpush
