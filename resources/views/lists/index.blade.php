@extends('layouts.app')

@section('title', 'Lists')

@push('styles')
<style>
    .list-actions {
        display: flex;
        gap: 0.25rem;
        opacity: 0;
        transition: all 0.2s ease;
    }
    .list-item:hover .list-actions {
        opacity: 1;
    }
</style>
@endpush

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div style="color:var(--text-secondary);font-size:0.88rem;" id="listsCount">0 lists</div>
        <button class="btn-add-task" onclick="addList()">
            <i class="bi bi-plus-lg"></i> Add List
        </button>
    </div>
    <div class="card">
        <div id="listsContainer">
            <div class="text-center py-5">
                <div class="loading-spinner mx-auto mb-2"></div>
                <div style="color:var(--text-secondary);font-size:0.88rem;">Loading lists...</div>
            </div>
        </div>
    </div>
</div>

<!-- List Modal -->
<div class="modal fade" id="listModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="listModalTitle">New List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="listForm">
                    <input type="hidden" id="listId">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="listName" required placeholder="e.g. Personal, Work...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <div class="d-flex gap-2 flex-wrap" id="listColorPicker">
                            <div class="color-option selected" style="background:#7DD3FC;" data-color="#7DD3FC" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#22C55E;" data-color="#22C55E" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#FACC15;" data-color="#FACC15" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#EF4444;" data-color="#EF4444" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#C4B5FD;" data-color="#C4B5FD" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#F9A8D4;" data-color="#F9A8D4" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#FDBA74;" data-color="#FDBA74" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#1E293B;" data-color="#1E293B" onclick="selectListColor(this)"></div>
                            <div class="color-option" style="background:#64748B;" data-color="#64748B" onclick="selectListColor(this)"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                <button type="button" class="btn" onclick="saveList()" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;">
                    <i class="bi bi-check-lg"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedListColor = '#7DD3FC';

    document.addEventListener('DOMContentLoaded', loadLists);

    function loadLists() {
        const container = document.getElementById('listsContainer');
        container.innerHTML = `<div class="text-center py-5">
            <div class="loading-spinner mx-auto mb-2"></div>
            <div style="color:var(--text-secondary);font-size:0.88rem;">Loading lists...</div>
        </div>`;

        axios.get('/api/task-lists')
            .then(response => {
                const lists = response.data;
                const count = lists.length;
                document.getElementById('listsCount').textContent = count + ' lists';

                if (count === 0) {
                    container.innerHTML = `<div class="empty-state py-5">
                        <i class="bi bi-list-ul" style="font-size:3rem;color:var(--border-color);"></i>
                        <h6 style="color:var(--text-secondary);font-weight:600;">No lists yet</h6>
                        <p style="color:var(--text-secondary);font-size:0.88rem;">Create your first list to organize tasks</p>
                    </div>`;
                    return;
                }

                container.innerHTML = lists.map(l => `
                    <div class="list-item">
                        <span class="list-color" style="background:${l.color};"></span>
                        <div style="flex:1;font-weight:500;">${escapeHtml(l.name)}</div>
                        <span style="font-size:0.85rem;color:var(--text-secondary);">${l.tasks_count || 0} tasks</span>
                        <div class="list-actions">
                            <button class="btn-icon edit" onclick="editList(${l.id})" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="btn-icon delete" onclick="deleteList(${l.id})" title="Delete"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                `).join('');
            })
            .catch(error => {
                container.innerHTML = `<div class="empty-state py-5">
                    <i class="bi bi-exclamation-triangle" style="font-size:3rem;color:var(--danger);"></i>
                    <h6 style="color:var(--text-secondary);font-weight:600;">Failed to load lists</h6>
                    <button class="btn btn-sm mt-2" onclick="loadLists()" style="background:var(--accent);color:white;border-radius:8px;">Retry</button>
                </div>`;
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load lists' });
            });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function addList() {
        document.getElementById('listModalTitle').textContent = 'New List';
        document.getElementById('listId').value = '';
        document.getElementById('listName').value = '';
        selectedListColor = '#7DD3FC';
        document.querySelectorAll('#listColorPicker .color-option').forEach(c => c.classList.remove('selected'));
        const defaultColor = document.querySelector('#listColorPicker .color-option[data-color="#7DD3FC"]');
        if (defaultColor) defaultColor.classList.add('selected');
        new bootstrap.Modal(document.getElementById('listModal')).show();
    }

    function editList(id) {
        axios.get(`/api/task-lists/${id}`).then(response => {
            const list = response.data;
            document.getElementById('listModalTitle').textContent = 'Edit List';
            document.getElementById('listId').value = list.id;
            document.getElementById('listName').value = list.name;
            selectedListColor = list.color;
            document.querySelectorAll('#listColorPicker .color-option').forEach(c => {
                c.classList.toggle('selected', c.dataset.color === list.color);
            });
            new bootstrap.Modal(document.getElementById('listModal')).show();
        }).catch(error => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load list details' });
        });
    }

    function selectListColor(el) {
        document.querySelectorAll('#listColorPicker .color-option').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        selectedListColor = el.dataset.color;
    }

    function saveList() {
        const id = document.getElementById('listId').value;
        const name = document.getElementById('listName').value.trim();
        if (!name) {
            Swal.fire({ icon: 'error', title: 'Validation Error', text: 'List name is required' });
            return;
        }
        const data = { name, color: selectedListColor };
        const request = id ? axios.put(`/api/task-lists/${id}`, data) : axios.post('/api/task-lists', data);
        request.then(() => {
            bootstrap.Modal.getInstance(document.getElementById('listModal')).hide();
            Swal.fire({ icon: 'success', title: 'Saved!', timer: 1500, showConfirmButton: false });
            loadLists();
            if (typeof loadSidebarData === 'function') loadSidebarData();
        }).catch(error => {
            const msg = error.response?.data?.message || error.response?.data?.errors?.name?.[0] || 'Failed to save list';
            Swal.fire({ icon: 'error', title: 'Error', text: msg });
        });
    }

    function deleteList(id) {
        Swal.fire({
            title: 'Delete list?',
            text: 'Tasks in this list will be unassigned',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Delete',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                axios.delete(`/api/task-lists/${id}`)
                    .then(() => {
                        Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                        loadLists();
                        if (typeof loadSidebarData === 'function') loadSidebarData();
                    })
                    .catch(error => {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete list' });
                    });
            }
        });
    }
</script>
@endpush
