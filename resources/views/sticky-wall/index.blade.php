@extends('layouts.app')

@section('title', 'Sticky Wall')

@section('content')
<div class="animate-fade-in">
    <style>
        .sticky-wall-header { display: flex; justify-content: flex-end; align-items: center; margin-bottom: 1.25rem; }
        .sticky-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
        .sticky-note-card { border-radius: 12px; padding: 1.25rem; min-height: 180px; position: relative; transition: all 0.25s ease; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.06); word-wrap: break-word; overflow-wrap: break-word; }
        .sticky-note-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .sticky-note-card .note-title { font-weight: 700; font-size: 0.95rem; color: var(--text-primary); margin-bottom: 0.5rem; padding-right: 2rem; }
        .sticky-note-card .note-content { font-size: 0.85rem; color: #64748B; line-height: 1.55; }
        .sticky-note-card .note-actions { position: absolute; top: 0.65rem; right: 0.65rem; display: flex; gap: 0.25rem; opacity: 0; transition: opacity 0.2s ease; }
        .sticky-note-card:hover .note-actions { opacity: 1; }
        .sticky-note-card .note-action-btn { width: 28px; height: 28px; border: none; border-radius: 6px; background: rgba(255,255,255,0.85); color: var(--text-secondary); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease; font-size: 0.75rem; backdrop-filter: blur(4px); }
        .sticky-note-card .note-action-btn:hover { background: #FFFFFF; }
        .sticky-note-card .note-action-btn.edit:hover { color: #2563EB; }
        .sticky-note-card .note-action-btn.delete:hover { color: var(--danger); }
        .sticky-note-card .note-date { font-size: 0.68rem; color: var(--text-secondary); margin-top: 0.75rem; }
        .btn-add-note { background: var(--accent); color: white; border: none; border-radius: 10px; padding: 0.5rem 1.15rem; font-weight: 600; font-size: 0.88rem; font-family: 'Inter', sans-serif; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease; cursor: pointer; }
        .btn-add-note:hover { background: #2D3A4F; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30,41,59,0.25); color: white; }

        @media (max-width: 1200px) { .sticky-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { .sticky-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } }
        @media (max-width: 480px) { .sticky-grid { grid-template-columns: 1fr; } }

        .color-option { width: 28px; height: 28px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: all 0.2s ease; }
        .color-option:hover { transform: scale(1.15); }
        .color-option.selected { border-color: var(--accent); transform: scale(1.1); }
    </style>

    <div class="sticky-wall-header">
        <button class="btn-add-note" onclick="addStickyNote()">
                            <i class="bi bi-plus-lg"></i> Add Sticky Note
        </button>
    </div>

    <div class="sticky-grid" id="stickyNotesGrid">
        <div class="text-center py-5" style="grid-column:1/-1;">
            <div class="loading-spinner mx-auto mb-2"></div>
            <div style="color:var(--text-secondary);font-size:0.9rem;">Loading notes...</div>
        </div>
    </div>
</div>

<div class="modal fade" id="stickyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:1px solid var(--border-color);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="stickyModalTitle">New Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="stickyForm">
                    <input type="hidden" id="stickyId">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="stickyTitle" required placeholder="Note title...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" id="stickyContent" rows="4" placeholder="Write a note..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <div class="d-flex gap-2">
                            <div class="color-option selected" style="background:#FEF3C7;" data-color="#FEF3C7" onclick="selectColor(this)"></div>
                            <div class="color-option" style="background:#D1FAE5;" data-color="#D1FAE5" onclick="selectColor(this)"></div>
                            <div class="color-option" style="background:#DBEAFE;" data-color="#DBEAFE" onclick="selectColor(this)"></div>
                            <div class="color-option" style="background:#F3E8FF;" data-color="#F3E8FF" onclick="selectColor(this)"></div>
                            <div class="color-option" style="background:#FCE7F3;" data-color="#FCE7F3" onclick="selectColor(this)"></div>
                            <div class="color-option" style="background:#FFEDD5;" data-color="#FFEDD5" onclick="selectColor(this)"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                <button type="button" class="btn" onclick="saveStickyNote()" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;">
                    <i class="bi bi-check-lg"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedColor = '#FEF3C7';

    document.addEventListener('DOMContentLoaded', loadStickyNotes);

    function loadStickyNotes() {
        const grid = document.getElementById('stickyNotesGrid');
        axios.get('/api/sticky-notes')
            .then(response => {
                const notes = response.data;
                if (!notes || notes.length === 0) {
                    grid.innerHTML = `<div class="text-center py-5" style="grid-column:1/-1;">
                        <i class="bi bi-sticky" style="font-size:3rem;color:var(--border-color);"></i>
                        <h6 style="color:var(--text-secondary);font-weight:600;margin-top:0.5rem;">No notes yet</h6>
                        <button class="btn btn-sm mt-2" style="background:var(--accent);color:white;border-radius:10px;" onclick="addStickyNote()">
            <i class="bi bi-plus-lg"></i> Add Sticky Note
                        </button>
                    </div>`;
                    return;
                }
                grid.innerHTML = notes.map(note => {
                    const rotation = (Math.random() * 2 - 1).toFixed(1);
                    const createdAt = note.created_at ? new Date(note.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '';
                    return `<div class="sticky-note-card" style="background:${note.color || '#FEF3C7'};transform:rotate(${rotation}deg);">
                        <div class="note-actions">
                            <button class="note-action-btn edit" onclick="event.stopPropagation();editStickyNote(${note.id})"><i class="bi bi-pencil"></i></button>
                            <button class="note-action-btn delete" onclick="event.stopPropagation();deleteStickyNote(${note.id})"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="note-title">${note.title}</div>
                        <div class="note-content">${note.content || 'No content'}</div>
                        ${createdAt ? `<div class="note-date">${createdAt}</div>` : ''}
                    </div>`;
                }).join('');
            })
            .catch(error => {
                console.error('Error loading sticky notes:', error);
                grid.innerHTML = `<div class="text-center py-5" style="grid-column:1/-1;color:var(--text-secondary);">
                    <i class="bi bi-exclamation-circle" style="font-size:2rem;"></i>
                    <p class="mt-2">Failed to load notes</p>
                </div>`;
            });
    }

    function addStickyNote() {
        document.getElementById('stickyModalTitle').textContent = 'New Note';
        document.getElementById('stickyId').value = '';
        document.getElementById('stickyTitle').value = '';
        document.getElementById('stickyContent').value = '';
        selectedColor = '#FEF3C7';
        document.querySelectorAll('#stickyModal .color-option').forEach(c => c.classList.remove('selected'));
        document.querySelector('#stickyModal .color-option').classList.add('selected');
        new bootstrap.Modal(document.getElementById('stickyModal')).show();
    }

    function editStickyNote(id) {
        axios.get(`/api/sticky-notes/${id}`)
            .then(response => {
                const note = response.data;
                document.getElementById('stickyModalTitle').textContent = 'Edit Note';
                document.getElementById('stickyId').value = note.id;
                document.getElementById('stickyTitle').value = note.title;
                document.getElementById('stickyContent').value = note.content || '';
                selectedColor = note.color || '#FEF3C7';
                document.querySelectorAll('#stickyModal .color-option').forEach(c => {
                    c.classList.toggle('selected', c.dataset.color === selectedColor);
                });
                new bootstrap.Modal(document.getElementById('stickyModal')).show();
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load note' });
            });
    }

    function selectColor(el) {
        document.querySelectorAll('#stickyModal .color-option').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        selectedColor = el.dataset.color;
    }

    function saveStickyNote() {
        const id = document.getElementById('stickyId').value;
        const title = document.getElementById('stickyTitle').value.trim();
        const content = document.getElementById('stickyContent').value.trim();
        if (!title) { Swal.fire({ icon: 'error', title: 'Error', text: 'Title is required' }); return; }

        const data = { title, content, color: selectedColor };
        const request = id ? axios.put(`/api/sticky-notes/${id}`, data) : axios.post('/api/sticky-notes', data);

        request.then(() => {
            bootstrap.Modal.getInstance(document.getElementById('stickyModal')).hide();
            Swal.fire({ icon: 'success', title: 'Saved!', timer: 1500, showConfirmButton: false });
            loadStickyNotes();
        }).catch(error => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to save note' });
        });
    }

    function deleteStickyNote(id) {
        Swal.fire({
            title: 'Delete note?',
            text: 'This action cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Delete',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                axios.delete(`/api/sticky-notes/${id}`).then(() => {
                    Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                    loadStickyNotes();
                }).catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to delete note' });
                });
            }
        });
    }
</script>
@endpush
