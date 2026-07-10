@extends('layouts.app')

@section('title', 'Tags')

@push('styles')
<style>
    .tag-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
    }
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
        <div style="color:var(--text-secondary);font-size:0.88rem;" id="tagsCount">0 tags</div>
        <button class="btn-add-task" onclick="addTag()">
            <i class="bi bi-plus-lg"></i> Add Tag
        </button>
    </div>
    <div class="card">
        <div id="tagsContainer">
            <div class="text-center py-5">
                <div class="loading-spinner mx-auto mb-2"></div>
<div style="color:var(--text-secondary);font-size:0.88rem;">Loading tags...</div>
            </div>
        </div>
    </div>
</div>

<!-- Tag Modal -->
<div class="modal fade" id="tagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="tagModalTitle">New Tag</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="tagForm">
                    <input type="hidden" id="tagId">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="tagName" required placeholder="e.g. important, urgent...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <div class="d-flex gap-2 flex-wrap" id="tagColorPicker">
                            <div class="color-option selected" style="background:#7DD3FC;" data-color="#7DD3FC" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#22C55E;" data-color="#22C55E" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#FACC15;" data-color="#FACC15" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#EF4444;" data-color="#EF4444" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#C4B5FD;" data-color="#C4B5FD" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#F9A8D4;" data-color="#F9A8D4" onclick="selectTagColor(this)"></div>
                            <div class="color-option" style="background:#FDBA74;" data-color="#FDBA74" onclick="selectTagColor(this)"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                <button type="button" class="btn" onclick="saveTag()" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;">
                    <i class="bi bi-check-lg"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedTagColor = '#7DD3FC';

    document.addEventListener('DOMContentLoaded', loadTags);

    function loadTags() {
        const container = document.getElementById('tagsContainer');
        container.innerHTML = `<div class="text-center py-5">
            <div class="loading-spinner mx-auto mb-2"></div>
            <div style="color:var(--text-secondary);font-size:0.88rem;">Loading tags...</div>
        </div>`;

        axios.get('/api/tags')
            .then(response => {
                const tags = response.data;
                const count = tags.length;
                document.getElementById('tagsCount').textContent = count + ' tags';

                if (count === 0) {
                    container.innerHTML = `<div class="empty-state py-5">
                        <i class="bi bi-tags" style="font-size:3rem;color:var(--border-color);"></i>
                        <h6 style="color:var(--text-secondary);font-weight:600;">No tags yet</h6>
                        <p style="color:var(--text-secondary);font-size:0.88rem;">Create tags to categorize your tasks</p>
                    </div>`;
                    return;
                }

                container.innerHTML = tags.map(t => `
                    <div class="list-item">
                        <span class="tag-item" style="background:${t.color}20;color:${t.color};border:1px solid ${t.color}40;">
                            <span style="width:8px;height:8px;border-radius:50%;background:${t.color};display:inline-block;"></span>
                            ${escapeHtml(t.name)}
                        </span>
                        <div style="flex:1;"></div>
                        <span style="font-size:0.85rem;color:var(--text-secondary);">${t.tasks_count || 0} tasks</span>
                        <div class="list-actions">
                            <button class="btn-icon edit" onclick="editTag(${t.id})" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="btn-icon delete" onclick="deleteTag(${t.id})" title="Delete"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                `).join('');
            })
            .catch(error => {
                container.innerHTML = `<div class="empty-state py-5">
                    <i class="bi bi-exclamation-triangle" style="font-size:3rem;color:var(--danger);"></i>
                    <h6 style="color:var(--text-secondary);font-weight:600;">Failed to load tags</h6>
                    <button class="btn btn-sm mt-2" onclick="loadTags()" style="background:var(--accent);color:white;border-radius:8px;">Retry</button>
                </div>`;
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load tags' });
            });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function addTag() {
        document.getElementById('tagModalTitle').textContent = 'New Tag';
        document.getElementById('tagId').value = '';
        document.getElementById('tagName').value = '';
        selectedTagColor = '#7DD3FC';
        document.querySelectorAll('#tagColorPicker .color-option').forEach(c => c.classList.remove('selected'));
        const defaultColor = document.querySelector('#tagColorPicker .color-option[data-color="#7DD3FC"]');
        if (defaultColor) defaultColor.classList.add('selected');
        new bootstrap.Modal(document.getElementById('tagModal')).show();
    }

    function editTag(id) {
        axios.get(`/api/tags/${id}`).then(response => {
            const tag = response.data;
            document.getElementById('tagModalTitle').textContent = 'Edit Tag';
            document.getElementById('tagId').value = tag.id;
            document.getElementById('tagName').value = tag.name;
            selectedTagColor = tag.color;
            document.querySelectorAll('#tagColorPicker .color-option').forEach(c => {
                c.classList.toggle('selected', c.dataset.color === tag.color);
            });
            new bootstrap.Modal(document.getElementById('tagModal')).show();
        }).catch(error => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load tag details' });
        });
    }

    function selectTagColor(el) {
        document.querySelectorAll('#tagColorPicker .color-option').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        selectedTagColor = el.dataset.color;
    }

    function saveTag() {
        const id = document.getElementById('tagId').value;
        const name = document.getElementById('tagName').value.trim();
        if (!name) {
            Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Tag name is required' });
            return;
        }
        const data = { name, color: selectedTagColor };
        const request = id ? axios.put(`/api/tags/${id}`, data) : axios.post('/api/tags', data);
        request.then(() => {
            bootstrap.Modal.getInstance(document.getElementById('tagModal')).hide();
            Swal.fire({ icon: 'success', title: 'Saved!', timer: 1500, showConfirmButton: false });
            loadTags();
            if (typeof loadSidebarData === 'function') loadSidebarData();
        }).catch(error => {
            const msg = error.response?.data?.message || error.response?.data?.errors?.name?.[0] || 'Failed to save tag';
            Swal.fire({ icon: 'error', title: 'Error', text: msg });
        });
    }

    function deleteTag(id) {
        Swal.fire({
            title: 'Delete tag?',
            text: 'This will remove the tag from all tasks',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Delete',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                axios.delete(`/api/tags/${id}`)
                    .then(() => {
                        Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                        loadTags();
                        if (typeof loadSidebarData === 'function') loadSidebarData();
                    })
                    .catch(error => {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete tag' });
                    });
            }
        });
    }
</script>
@endpush
