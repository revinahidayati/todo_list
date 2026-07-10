function escapeHtml(text) {
    if (text == null) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

function taskItemHtml(task) {
    const statusClass = task.status === 'completed' ? 'checked' : '';
    const dueDate = task.due_date ? `<span><i class="bi bi-calendar3"></i> ${escapeHtml(task.due_date)}</span>` : '';
    const listBadge = task.list ? `<span class="badge-list" style="background:${task.list.color}20;color:${task.list.color};"><i class="bi bi-folder2-open" style="font-size:0.7rem;"></i> ${escapeHtml(task.list.name)}</span>` : '';
    let subtaskCount = '';
    if (task.subtasks && task.subtasks.length > 0) {
        const completed = task.subtasks.filter(s => s.is_completed).length;
        subtaskCount = `<span>${completed}/${task.subtasks.length} subtasks</span>`;
    }
    return `<div class="task-item" data-task-id="${task.id}">
        <div class="task-check ${statusClass}" data-task-id="${task.id}" role="checkbox" aria-checked="${task.status === 'completed'}">
            ${task.status === 'completed' ? '<i class="bi bi-check"></i>' : ''}
        </div>
        <div class="task-content" onclick="openTaskDetail(${task.id})" style="cursor:pointer;flex:1;min-width:0;">
            <div class="task-title">${escapeHtml(task.title)}</div>
            <div class="task-meta">
                ${dueDate}
                ${listBadge}
                ${subtaskCount}
            </div>
        </div>
        <div class="task-arrow" onclick="openTaskDetail(${task.id})" style="cursor:pointer;">
            <i class="bi bi-chevron-right"></i>
        </div>
    </div>`;
}

function toggleTask(id) {
    axios.post(`/api/tasks/${id}/toggle-complete`)
        .then(response => {
            window.dispatchEvent(new CustomEvent('taskUpdated'));
            refreshCurrentPage();
            if (typeof loadSidebarData === 'function') loadSidebarData();
        })
        .catch(error => {
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update task' });
            }
        });
}

function refreshCurrentPage() {
    const currentPage = window.location.pathname;
    if (currentPage === '/today') {
        if (typeof loadTodayTasks === 'function') loadTodayTasks();
    } else if (currentPage === '/upcoming') {
        if (typeof loadUpcoming === 'function') loadUpcoming();
    } else if (currentPage === '/calendar') {
        if (typeof currentView !== 'undefined') {
            if (currentView === 'day' && typeof renderDayView === 'function') {
                renderDayView(new Date(currentDate));
            } else if (currentView === 'week' && typeof renderWeekView === 'function') {
                renderWeekView(new Date(currentDate));
            } else if (currentView === 'month' && typeof renderMonthView === 'function') {
                renderMonthView(currentDate.getMonth(), currentDate.getFullYear());
            }
        }
    }
}

function openTaskDetail(id) {
    if (window.location.pathname === '/today') {
        axios.get(`/api/tasks/${id}`)
            .then(response => {
                if (typeof showDetailPanel === 'function') {
                    showDetailPanel(response.data);
                }
            })
            .catch(error => {
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load task details' });
                }
            });
        return;
    }

    // For other pages, navigate to today with task_id so the Today page auto-opens the panel
    window.location.href = '/today?task_id=' + id;
}

function showDetailPanel(task) {
    // Overridden by Today page
}

function editTask(id) {
    axios.get(`/api/tasks/${id}`)
        .then(response => {
            const task = response.data;
            document.getElementById('taskModalTitle').textContent = 'Edit Task';
            document.getElementById('taskId').value = task.id;
            document.getElementById('taskTitle').value = task.title;
            document.getElementById('taskDescription').value = task.description || '';
            document.getElementById('taskDueDate').value = task.due_date || '';
            document.getElementById('taskDueTime').value = task.due_time || '';
            document.getElementById('taskPriority').value = task.priority;
            document.getElementById('taskList').value = task.list_id || '';
            document.getElementById('taskReminder').value = task.reminder || 'none';
            document.getElementById('taskRepeat').value = task.repeat || 'none';

            // Refresh options so list/tags show color dots
            if (typeof refreshTaskModalOptions === 'function') {
                refreshTaskModalOptions(task);
            }

            const detailPanel = document.getElementById('detailPanel');
            if (detailPanel) {
                detailPanel.classList.remove('open');
                document.getElementById('detailOverlay').classList.remove('show');
            }

            const modalEl = document.getElementById('taskModal');
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.show();
        })
        .catch(error => {
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load task' });
        });
}

function deleteTask(id) {
    if (!window.Swal) {
        if (confirm('Delete this task?')) {
            axios.delete(`/api/tasks/${id}`).then(() => location.reload());
        }
        return;
    }
    Swal.fire({
        title: 'Delete task?',
        text: 'This action cannot be undone',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Delete',
        reverseButtons: true
    }).then(result => {
        if (result.isConfirmed) {
            axios.delete(`/api/tasks/${id}`)
                .then(() => {
                    Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                    const panel = document.getElementById('detailPanel');
                    if (panel) {
                        panel.classList.remove('open');
                        document.getElementById('detailOverlay').classList.remove('show');
                    }
                    window.dispatchEvent(new CustomEvent('taskUpdated'));
                    refreshCurrentPage();
                    if (typeof loadSidebarData === 'function') loadSidebarData();
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete task' });
                });
        }
    });
}

function toggleSubtask(id) {
    axios.post(`/api/subtasks/${id}/toggle-complete`)
        .then(response => {
            const detailPanel = document.getElementById('detailPanel');
            if (detailPanel && detailPanel.classList.contains('open')) {
                const taskLink = detailPanel.querySelector('[data-task-id]');
                if (taskLink) openTaskDetail(taskLink.dataset.taskId);
            }
            if (typeof loadSidebarData === 'function') loadSidebarData();
        });
}

function deleteSubtask(id) {
    axios.delete(`/api/subtasks/${id}`)
        .then(() => {
            const detailPanel = document.getElementById('detailPanel');
            if (detailPanel && detailPanel.classList.contains('open')) {
                const taskLink = detailPanel.querySelector('[data-task-id]');
                if (taskLink) openTaskDetail(taskLink.dataset.taskId);
            }
        });
}

function loadSidebarData() {
    axios.get('/api/task-lists')
        .then(response => {
            const lists = response.data;
            const container = document.getElementById('sidebarLists');
            if (container) {
                if (!lists || lists.length === 0) {
                    container.innerHTML = '';
                    return;
                }
                container.innerHTML = lists.map(l => `
                    <a href="/today?list_id=${l.id}" class="sidebar-link" data-tooltip="${escapeHtml(l.name)}">
                        <span style="width:10px;height:10px;border-radius:50%;background:${l.color};display:inline-block;flex-shrink:0;"></span>
                        <span>${escapeHtml(l.name)}</span>
                    </a>
                `).join('');
            }
        });

    axios.get('/api/tags')
        .then(response => {
            const tags = response.data;
            const container = document.getElementById('sidebarTags');
            if (container) {
                if (!tags || tags.length === 0) {
                    container.innerHTML = '';
                    return;
                }
                container.innerHTML = tags.map(t => `
                    <a href="/today?tag_id=${t.id}" class="sidebar-link" data-tooltip="${escapeHtml(t.name)}">
                        <span style="width:10px;height:10px;border-radius:50%;background:${t.color};display:inline-block;flex-shrink:0;"></span>
                        <span>${escapeHtml(t.name)}</span>
                    </a>
                `).join('');
            }
        });

    // Update task count in header (for Today page only)
    const path = window.location.pathname;
    if (path === '/today') {
        axios.get('/api/today')
            .then(response => {
                const count = response.data.tasks ? response.data.tasks.length : 0;
                const el = document.getElementById('headerTaskCount');
                if (el) el.textContent = count + ' task' + (count !== 1 ? 's' : '');
            })
            .catch(() => {});
    } else {
        // On other pages hide the count chip to avoid confusion
        const el = document.getElementById('headerTaskCount');
        if (el) el.style.display = 'none';
    }
}

// Build options with color dot for the Add/Edit Task modal
function buildModalListOptions(lists, selectedId) {
    let html = '<option value="">○ No list</option>';
    (lists || []).forEach(l => {
        const sel = (selectedId && parseInt(selectedId) === l.id) ? 'selected' : '';
        const dot = getColorDot(l.color);
        html += `<option value="${l.id}" ${sel}>${dot} ${escapeHtml(l.name)}</option>`;
    });
    return html;
}

function getColorDot(hex) {
    if (!hex) return '\u26AB';
    const c = hex.replace('#', '').toLowerCase();
    const r = parseInt(c.substr(0,2), 16);
    const g = parseInt(c.substr(2,2), 16);
    const b = parseInt(c.substr(4,2), 16);

    const max = Math.max(r, g, b);
    const min = Math.min(r, g, b);
    const range = max - min;

    if (max < 40) return '\u26AB'; // near-black
    if (range < 25) return '\u26AA'; // gray / white

    let h;
    if (max === r) {
        h = ((g - b) / range) % 6;
    } else if (max === g) {
        h = (b - r) / range + 2;
    } else {
        h = (r - g) / range + 4;
    }
    h = ((h * 60) + 360) % 360;

    if (h < 15 || h >= 340) return '\uD83D\uDD34'; // red
    if (h < 40) return '\uD83D\uDFE0'; // orange
    if (h < 65) return '\uD83D\uDFE1'; // yellow
    if (h < 165) return '\uD83D\uDFE2'; // green
    if (h < 220) return '\uD83D\uDD35'; // blue
    if (h < 285) return '\uD83D\uDFE3'; // purple
    return '\uD83D\uDC97'; // pink
}

function buildModalTagOptions(tags, selectedTags) {
    const selectedIds = (selectedTags || []).map(t => String(t.id));
    return (tags || []).map(t => {
        const sel = selectedIds.includes(String(t.id)) ? 'selected' : '';
        const dot = getColorDot(t.color);
        return `<option value="${t.id}" ${sel}>${dot} ${escapeHtml(t.name)}</option>`;
    }).join('');
}

// Build custom multi-select tags dropdown
let _allTags = [];

function buildTagsDropdown(tags, selectedTags) {
    _allTags = tags || [];
    const selectedIds = (selectedTags || []).map(t => String(t.id));
    const menu = document.getElementById('tagsMenu');
    if (!menu) return;

    if (_allTags.length === 0) {
        menu.innerHTML = '<div style="padding:0.5rem 0.65rem;font-size:0.85rem;color:var(--text-secondary);">No tags available</div>';
    } else {
        menu.innerHTML = _allTags.map(t => {
            const isSelected = selectedIds.includes(String(t.id));
            return `<div class="tag-option${isSelected ? ' selected' : ''}" data-tag-id="${t.id}">
                <span class="tag-checkbox">${isSelected ? '<i class="bi bi-check" style="font-size:0.65rem;"></i>' : ''}</span>
                <span class="tag-color" style="background:${escapeHtml(t.color)};"></span>
                <span class="tag-name">${escapeHtml(t.name)}</span>
            </div>`;
        }).join('');
    }

    syncTagsHiddenInput();
    syncTagsSelected();
}

function syncTagsSelected() {
    const trigger = document.getElementById('tagsTrigger');
    if (!trigger) return;
    const selectedContainer = trigger.querySelector('.tags-selected');
    const placeholder = trigger.querySelector('.tags-placeholder');
    const hiddenInput = document.getElementById('taskTags');
    const selectedIds = hiddenInput ? hiddenInput.value.split(',').filter(Boolean) : [];

    if (selectedIds.length === 0) {
        selectedContainer.innerHTML = '';
        if (placeholder) placeholder.style.display = '';
    } else {
        if (placeholder) placeholder.style.display = 'none';
        selectedContainer.innerHTML = selectedIds.map(id => {
            const tag = _allTags.find(t => String(t.id) === id);
            if (!tag) return '';
            return `<span class="tag-pill" data-tag-id="${tag.id}">
                <span class="tag-color" style="width:7px;height:7px;border-radius:50%;background:${escapeHtml(tag.color)};display:inline-block;flex-shrink:0;"></span>
                ${escapeHtml(tag.name)}
                <span class="tag-remove" data-tag-id="${tag.id}">&times;</span>
            </span>`;
        }).join('');
    }
}

function syncTagsHiddenInput() {
    const hiddenInput = document.getElementById('taskTags');
    if (!hiddenInput) return;
    const menu = document.getElementById('tagsMenu');
    if (!menu) return;
    const selected = Array.from(menu.querySelectorAll('.tag-option.selected')).map(el => el.dataset.tagId);
    hiddenInput.value = selected.join(',');
}

function toggleTagOption(el) {
    el.classList.toggle('selected');
    const checkbox = el.querySelector('.tag-checkbox');
    if (el.classList.contains('selected')) {
        checkbox.innerHTML = '<i class="bi bi-check" style="font-size:0.65rem;"></i>';
    } else {
        checkbox.innerHTML = '';
    }
    syncTagsHiddenInput();
    syncTagsSelected();
}

function openTagsDropdown() {
    const dropdown = document.getElementById('tagsDropdown');
    if (dropdown) dropdown.classList.add('open');
}

function closeTagsDropdown() {
    const dropdown = document.getElementById('tagsDropdown');
    if (dropdown) dropdown.classList.remove('open');
}

function resetTagsDropdown() {
    const hiddenInput = document.getElementById('taskTags');
    if (hiddenInput) hiddenInput.value = '';
    syncTagsSelected();
    const menu = document.getElementById('tagsMenu');
    if (menu) {
        menu.querySelectorAll('.tag-option.selected').forEach(el => {
            el.classList.remove('selected');
            el.querySelector('.tag-checkbox').innerHTML = '';
        });
    }
}

/* === List Dropdown === */
let _allLists = [];

function buildListDropdown(lists, selectedId) {
    _allLists = lists || [];
    const menu = document.getElementById('listMenu');
    if (!menu) return;

    if (_allLists.length === 0) {
        menu.innerHTML = '<div style="padding:0.5rem 0.65rem;font-size:0.85rem;color:var(--text-secondary);">No lists available</div>';
    } else {
        menu.innerHTML = _allLists.map(l => {
            const isSelected = selectedId && parseInt(selectedId) === l.id;
            return `<div class="list-option${isSelected ? ' selected' : ''}" data-list-id="${l.id}">
                <span class="list-color-dot" style="background:${escapeHtml(l.color)};"></span>
                <span class="list-name">${escapeHtml(l.name)}</span>
                <i class="bi bi-check list-check"></i>
            </div>`;
        }).join('');
    }

    document.getElementById('taskList').value = selectedId || '';
    syncListSelected();
}

function syncListSelected() {
    const trigger = document.getElementById('listTrigger');
    if (!trigger) return;
    const selectedContainer = trigger.querySelector('.list-selected');
    const placeholder = trigger.querySelector('.list-placeholder');
    const hiddenInput = document.getElementById('taskList');
    const selectedId = hiddenInput ? hiddenInput.value : '';

    if (!selectedId) {
        selectedContainer.innerHTML = '';
        if (placeholder) placeholder.style.display = '';
        trigger.classList.remove('has-value');
    } else {
        if (placeholder) placeholder.style.display = 'none';
        trigger.classList.add('has-value');
        const list = _allLists.find(l => String(l.id) === selectedId);
        if (list) {
            selectedContainer.innerHTML = `<span class="list-pill">
                <span class="list-color-dot" style="background:${escapeHtml(list.color)};display:inline-block;"></span>
                ${escapeHtml(list.name)}
            </span>`;
        } else {
            selectedContainer.innerHTML = `<span class="list-pill" style="font-weight:400;">${escapeHtml(selectedId)}</span>`;
        }
    }
}

function selectListOption(el) {
    const menu = document.getElementById('listMenu');
    if (menu) {
        menu.querySelectorAll('.list-option.selected').forEach(opt => opt.classList.remove('selected'));
    }
    el.classList.add('selected');
    document.getElementById('taskList').value = el.dataset.listId;
    syncListSelected();
    closeListDropdown();
}

function openListDropdown() {
    const dropdown = document.getElementById('listDropdown');
    if (dropdown) dropdown.classList.add('open');
}

function closeListDropdown() {
    const dropdown = document.getElementById('listDropdown');
    if (dropdown) dropdown.classList.remove('open');
}

function refreshTaskModalOptions(task) {
    axios.get('/api/task-lists').then(r => {
        buildListDropdown(r.data, task.list_id);
    });
    axios.get('/api/tags').then(r => {
        buildTagsDropdown(r.data, task.tags || []);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    loadSidebarData();

    // Add task button handler (button with id="addTaskBtn" is provided by pages that want it)
    const addBtn = document.getElementById('addTaskBtn');
    if (addBtn) {
        addBtn.addEventListener('click', function() {
            document.getElementById('taskModalTitle').textContent = 'New Task';
            document.getElementById('taskId').value = '';
            document.getElementById('taskForm').reset();
            document.getElementById('taskPriority').value = 'medium';
            document.getElementById('taskReminder').value = 'none';
            document.getElementById('taskRepeat').value = 'none';
            resetTagsDropdown();

            axios.get('/api/task-lists').then(response => {
                buildListDropdown(response.data, null);
            });

            axios.get('/api/tags').then(response => {
                buildTagsDropdown(response.data, []);
            });

            const modalEl = document.getElementById('taskModal');
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.show();
        });
    }

    // Save task button handler
    const saveBtn = document.getElementById('saveTaskBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', saveTask);
    }

    // Initialize flatpickr for modal fields
    if (typeof flatpickr !== 'undefined') {
        if (document.getElementById('taskDueDate')) {
            flatpickr('#taskDueDate', {
                dateFormat: 'Y-m-d',
                minDate: 'today',
                allowInput: true
            });
        }
        if (document.getElementById('taskDueTime')) {
            flatpickr('#taskDueTime', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                time_24hr: true,
                allowInput: true
            });
        }
    }

    // Custom tags dropdown events
    const tagsTrigger = document.getElementById('tagsTrigger');
    if (tagsTrigger) {
        tagsTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('tagsDropdown');
            if (dropdown.classList.contains('open')) {
                closeTagsDropdown();
            } else {
                openTagsDropdown();
            }
        });
    }

    // Tag option click (delegated on menu)
    const tagsMenu = document.getElementById('tagsMenu');
    if (tagsMenu) {
        tagsMenu.addEventListener('click', function(e) {
            const option = e.target.closest('.tag-option');
            if (!option) return;
            e.stopPropagation();
            toggleTagOption(option);
        });
    }

    // Tag pill remove click (delegated on trigger)
    if (tagsTrigger) {
        tagsTrigger.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.tag-remove');
            if (!removeBtn) return;
            e.stopPropagation();
            const tagId = removeBtn.dataset.tagId;
            const menu = document.getElementById('tagsMenu');
            if (menu) {
                const option = menu.querySelector(`.tag-option[data-tag-id="${tagId}"]`);
                if (option && option.classList.contains('selected')) {
                    toggleTagOption(option);
                }
            }
        });
    }

    // List dropdown events
    const listTrigger = document.getElementById('listTrigger');
    if (listTrigger) {
        listTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('listDropdown');
            if (dropdown.classList.contains('open')) {
                closeListDropdown();
            } else {
                openListDropdown();
            }
        });
    }

    const listMenu = document.getElementById('listMenu');
    if (listMenu) {
        listMenu.addEventListener('click', function(e) {
            const option = e.target.closest('.list-option');
            if (!option) return;
            e.stopPropagation();
            selectListOption(option);
        });
    }

    // Close dropdowns on click outside
    document.addEventListener('click', function(e) {
        const tags = document.getElementById('tagsDropdown');
        if (tags && !tags.contains(e.target)) {
            closeTagsDropdown();
        }
        const list = document.getElementById('listDropdown');
        if (list && !list.contains(e.target)) {
            closeListDropdown();
        }
    });

    // Close dropdowns when modal closes
    const taskModal = document.getElementById('taskModal');
    if (taskModal) {
        taskModal.addEventListener('hidden.bs.modal', function() {
            closeTagsDropdown();
            closeListDropdown();
        });
    }

    // Delegated handler for task-check checkboxes (works for static and dynamic markup)
    document.addEventListener('click', function(e) {
        const check = e.target.closest('.task-check');
        if (!check) return;
        e.stopPropagation();
        e.preventDefault();
        const id = parseInt(check.dataset.taskId);
        if (!id) return;
        toggleTask(id);
    });
});

function saveTask() {
    const id = document.getElementById('taskId').value;
    const title = document.getElementById('taskTitle').value;
    if (!title) {
        if (window.Swal) Swal.fire({ icon: 'error', title: 'Error', text: 'Title is required' });
        return;
    }

    const tagsHiddenInput = document.getElementById('taskTags');
    const selectedTags = tagsHiddenInput ? tagsHiddenInput.value.split(',').filter(Boolean) : [];

    const data = {
        title: title,
        description: document.getElementById('taskDescription').value,
        due_date: document.getElementById('taskDueDate').value || null,
        due_time: document.getElementById('taskDueTime').value || null,
        priority: document.getElementById('taskPriority').value,
        list_id: document.getElementById('taskList').value || null,
        tags: selectedTags,
        reminder: document.getElementById('taskReminder').value,
        repeat: document.getElementById('taskRepeat').value,
        status: 'pending'
    };

    const request = id ? axios.put(`/api/tasks/${id}`, data) : axios.post('/api/tasks', data);

    request.then(response => {
        bootstrap.Modal.getInstance(document.getElementById('taskModal')).hide();
        if (window.Swal) {
            Swal.fire({ icon: 'success', title: id ? 'Updated!' : 'Created!', timer: 1500, showConfirmButton: false });
        }
        window.dispatchEvent(new CustomEvent('taskUpdated'));
        refreshCurrentPage();
        if (typeof loadSidebarData === 'function') loadSidebarData();
    }).catch(error => {
        const msg = error.response?.data?.errors ? Object.values(error.response.data.errors).flat().join(', ') : 'Failed to save task';
        if (window.Swal) Swal.fire({ icon: 'error', title: 'Error', text: msg });
    });
}

function formatTaskDate(task) {
    if (!task.due_date) return '';
    let dateStr = '';
    try {
        const d = new Date(task.due_date);
        if (!isNaN(d.getTime())) {
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const yyyy = d.getFullYear();
            dateStr = dd + '-' + mm + '-' + yyyy;
        }
    } catch (e) { return ''; }
    if (!dateStr) return '';
    if (task.due_time && task.due_time !== '00:00') {
        return dateStr + ' \u2022 ' + task.due_time;
    }
    return dateStr;
}

// Expose functions globally so inline <script> blocks in Blade views can use them
window.formatTaskDate = formatTaskDate;
window.toggleTask = toggleTask;
window.refreshCurrentPage = refreshCurrentPage;
window.openTaskDetail = openTaskDetail;
window.showDetailPanel = showDetailPanel;
window.editTask = editTask;
window.deleteTask = deleteTask;
window.toggleSubtask = toggleSubtask;
window.deleteSubtask = deleteSubtask;
window.loadSidebarData = loadSidebarData;
window.refreshTaskModalOptions = refreshTaskModalOptions;
window.saveTask = saveTask;
window.escapeHtml = escapeHtml;
window.taskItemHtml = taskItemHtml;
window.buildModalListOptions = buildModalListOptions;
window.buildModalTagOptions = buildModalTagOptions;
