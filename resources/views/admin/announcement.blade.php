@extends('admin.layout')

@section('title', 'Manage Announcements')

@section('content')
    <section class="announcement-admin-page-header">
        <h1 class="announcement-admin-page-title">Manage Announcements</h1>
        <p class="announcement-admin-page-subtitle">Create and manage alerts that appear on the user dashboard.</p>
    </section>

    <div class="announcement-admin-toolbar-action">
        @auth
            @if (Auth::user()->role === 'admin')
                <button class="announcement-admin-btn announcement-admin-btn-primary" onclick="openCreateModal()">
                    <i class="fas fa-plus"></i> Create Announcement
                </button>
            @endif
        @endauth
    </div>

    <div class="announcement-admin-list-container">
       @forelse ($posts as $post)
            <div class="announcement-admin-list-item">
                <div class="announcement-admin-item-content">
                    <div class="announcement-admin-item-header">
                        <h3 class="announcement-admin-item-title">{{ $post->title }}</h3>
                        <span class="announcement-admin-item-date">{{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                    <p class="announcement-admin-item-body">{{ $post->body }}</p>
                </div>

                @auth
                    @if (Auth::user()->role === 'admin')
                        <div class="announcement-admin-item-actions">
                            <button
                                type="button"
                                class="announcement-admin-icon-action-btn"
                                onclick='openEditModal(@json($post->id), @json($post->title), @json($post->body))'
                                title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </button>

                            <form action="{{ route('post.delete', $post->id) }}" method="POST" class="announcement-admin-inline-form delete-announcement-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="announcement-admin-icon-action-btn" title="Delete">
                                    <i class="far fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        @empty
            <div class="announcement-admin-empty-state">
                <i class="fas fa-bullhorn"></i>
                <p>No announcements published yet.</p>
            </div>
        @endforelse
    </div>

    @if ($posts->hasPages())
        <div class="admin-announcement-pagination-wrapper">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @endif

    @auth
        @if (Auth::user()->role === 'admin')
            <div id="createModal" class="announcement-admin-modal">
                <div class="announcement-admin-modal-content announcement-admin-modal-content-panel">
                    <div class="announcement-admin-modal-header-flex">
                        <h2 class="announcement-admin-modal-title">New Announcement</h2>
                        <button type="button" class="announcement-admin-modal-close" onclick="closeCreateModal()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('post.create') }}" method="POST" class="announcement-admin-form">
                        @csrf
                        <div class="announcement-admin-form-group">
                            <label for="create-title">Title</label>
                            <input type="text" name="title" id="create-title" class="announcement-admin-modal-input" placeholder="e.g. Campus Map Updated" required>
                        </div>

                        <div class="announcement-admin-form-group">
                            <label for="create-body">Content</label>
                            <textarea name="body" id="create-body" class="announcement-admin-modal-textarea" placeholder="Announcement details..." rows="5" required></textarea>
                        </div>

                        <div class="announcement-admin-modal-footer announcement-admin-form-actions-right">
                            <button type="button" class="announcement-admin-modal-btn announcement-admin-modal-btn-outline" onclick="closeCreateModal()">Cancel</button>
                            <button type="submit" class="announcement-admin-modal-btn announcement-admin-modal-btn-primary">
                                <i class="fas fa-save"></i> Publish
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="editModal" class="announcement-admin-modal">
                <div class="announcement-admin-modal-content announcement-admin-modal-content-panel">
                    <div class="announcement-admin-modal-header-flex">
                        <h2 class="announcement-admin-modal-title">Edit Announcement</h2>
                        <button type="button" class="announcement-admin-modal-close" onclick="closeEditModal()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form id="editForm" method="POST" class="announcement-admin-form">
                        @csrf
                        @method('PUT')

                        <div class="announcement-admin-form-group">
                            <label for="edit-title">Title</label>
                            <input type="text" name="title" id="edit-title" class="announcement-admin-modal-input" placeholder="e.g. Campus Map Updated" required>
                        </div>

                        <div class="announcement-admin-form-group">
                            <label for="edit-body">Content</label>
                            <textarea name="body" id="edit-body" class="announcement-admin-modal-textarea" placeholder="Announcement details..." rows="5" required></textarea>
                        </div>

                        <div class="announcement-admin-modal-footer announcement-admin-form-actions-right">
                            <button type="button" class="announcement-admin-modal-btn announcement-admin-modal-btn-outline" onclick="closeEditModal()">Cancel</button>
                            <button type="submit" class="announcement-admin-modal-btn announcement-admin-modal-btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth
@endsection

@section('scripts')
<script>
    function openCreateModal() {
        const createModal = document.getElementById('createModal');
        if (createModal) {
            createModal.classList.add('show');
        }
    }

    function closeCreateModal() {
        const createModal = document.getElementById('createModal');
        if (createModal) {
            createModal.classList.remove('show');
        }
    }

    function openEditModal(id, title, body) {
        const editTitle = document.getElementById('edit-title');
        const editBody = document.getElementById('edit-body');
        const editForm = document.getElementById('editForm');
        const editModal = document.getElementById('editModal');

        if (editTitle) editTitle.value = title;
        if (editBody) editBody.value = body;
        if (editForm) editForm.action = "/edit-post/" + id;
        if (editModal) editModal.classList.add('show');
    }

    function closeEditModal() {
        const editModal = document.getElementById('editModal');
        if (editModal) {
            editModal.classList.remove('show');
        }
    }

    window.addEventListener('click', function (event) {
        const createModal = document.getElementById('createModal');
        const editModal = document.getElementById('editModal');

        if (event.target === createModal) {
            closeCreateModal();
        }

        if (event.target === editModal) {
            closeEditModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteForms = document.querySelectorAll('.delete-announcement-form');

        deleteForms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection