@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper admin-reveal">
        <div class="mb-4 d-flex align-items-center">
            <div>
                <h4 class="mb-1 text-white">Edit Post</h4>
                <p class="text-secondary small">Modify the details of your article below.</p>
            </div>
        </div>

        <div class="form-section">
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-8">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="postTitle"
                                name="title" value="{{ old('title', $post->title) }}" placeholder="Title">
                            <label for="postTitle">Post Title</label>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('author') is-invalid @enderror" id="postAuthor"
                                name="author" value="{{ old('author', $post->author) }}" placeholder="Author">
                            <label for="postAuthor">Author Name</label>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control @error('description') is-invalid @enderror" id="postDesc" name="description"
                                placeholder="Description" style="height: 300px">{{ old('description', $post->description) }}</textarea>
                            <label for="postDesc">Post Content Description</label>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-floating mb-3">
                            <select class="form-select @error('category_id') is-invalid @enderror" id="categorySelect"
                                name="category_id">
                                <option value="" disabled>Select Category</option>
                                <option value="1" {{ old('category_id', $post->category_id) == 1 ? 'selected' : '' }}>
                                    Web Development</option>
                                <option value="2" {{ old('category_id', $post->category_id) == 2 ? 'selected' : '' }}>
                                    UI/UX Design</option>
                                <option value="3" {{ old('category_id', $post->category_id) == 3 ? 'selected' : '' }}>
                                    Mobile Apps</option>
                            </select>
                            <label for="categorySelect">Category</label>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select @error('status') is-invalid @enderror" id="statusSelect"
                                name="status">
                                <option value="published"
                                    {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>
                                    Draft</option>
                                <option value="pending" {{ old('status', $post->status) == 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                            </select>
                            <label for="statusSelect">Status</label>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="upload-label-text mb-2 d-block">Featured Image</label>

                            @if ($post->image)
                                <div class="current-image-preview mb-2">
                                    <img src="{{ asset('storage/posts/' . $post->image) }}"
                                        class="img-thumbnail bg-dark border-secondary" style="max-height: 150px;">
                                    <p class="small text-secondary mt-1">Current Image</p>
                                </div>
                            @endif

                            <div class="image-upload-box" onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-cloud-upload-alt mb-2"
                                    style="font-size: 1.5rem; color: var(--primary-accent);"></i>
                                <span class="small opacity-75">Click to change image</span>
                                <input type="file" id="fileInput" name="image" hidden accept="image/*">
                            </div>
                            @error('image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end btn-group-mobile mt-4">
                    <button type="button" class="btn btn-cancel me-2" onclick="window.history.back()">Cancel</button>
                    <button type="submit" class="btn btn-submit">Update Post</button>
                </div>
            </form>
        </div>
    </div>
@endsection
