@extends('admin.layout')

@section('title', 'Edit Announcement')

@section('content')
    <section class="edit-post-admin-page-header">
        <h1 class="edit-post-admin-page-title">
            <i class="fas fa-edit"></i>
            Edit Announcement
        </h1>
        <p class="edit-post-admin-page-subtitle">Update the announcement details below</p>
    </section>

    <section class="edit-post-admin-card edit-post-admin-edit-card">
        <div class="edit-post-admin-card-header edit-post-admin-card-header-between">
            <h2><i class="fas fa-pen-to-square"></i> Edit Announcement</h2>
            <p class="edit-post-admin-edit-id">ID: {{ $post->id }}</p>
        </div>

        <div class="edit-post-admin-card-body">
            <form method="POST" action="{{ route('post.update', $post->id) }}" class="edit-post-admin-form">
                @csrf
                @method('PUT')

                <div class="edit-post-admin-form-group">
                    <label for="title">Announcement Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ $post->title }}"
                        class="edit-post-admin-input"
                        placeholder="Enter announcement title"
                        required
                    >
                </div>

                <div class="edit-post-admin-form-group">
                    <label for="body">Announcement Content</label>
                    <textarea
                        id="body"
                        name="body"
                        class="edit-post-admin-textarea"
                        rows="8"
                        placeholder="Enter announcement content"
                        required
                    >{{ $post->body }}</textarea>
                </div>

                <div class="edit-post-admin-meta-grid">
                    <div class="edit-post-admin-meta-item">
                        <i class="far fa-calendar-alt"></i>
                        <span>Created: {{ $post->created_at->format('F d, Y \a\t h:i A') }}</span>
                    </div>

                    <div class="edit-post-admin-meta-item">
                        <i class="fas fa-clock"></i>
                        <span>Last Updated: {{ $post->updated_at->format('F d, Y \a\t h:i A') }}</span>
                    </div>
                </div>

                <div class="edit-post-admin-form-actions">
                    <a href="{{ route('admin.announcement') }}" class="edit-post-admin-btn edit-post-admin-btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>

                    <button type="submit" class="edit-post-admin-btn edit-post-admin-btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection