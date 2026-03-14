@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="mb-4">
            <h4 class="mb-1 text-white">Create New Post</h4>
            <p class="text-secondary small">Fill in the details below to publish a new article.</p>
        </div>

        <div class="form-section">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-8">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="postTitle" name="title" value="{{ old('title') }}" placeholder="Title">
                            <label for="postTitle">Post Title</label>
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('author') is-invalid @enderror" id="postAuthor" name="author" value="{{ old('author') }}" placeholder="Author">
                            <label for="postAuthor">Author Name</label>
                            @error('author')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control @error('description') is-invalid @enderror" id="postDesc" name="description" placeholder="Description" style="height: 250px">{{ old('description') }}</textarea>
                            <label for="postDesc">Post Content Description</label>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-floating mb-3">
                            <select class="form-select @error('category_id') is-invalid @enderror" id="categorySelect"
                                name="category_id">
                                <option value="" disabled selected>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                            <label for="categorySelect">Category</label>
                            @error('category_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select @error('status') is-invalid @enderror" id="statusSelect" name="status">
                                <option value="" disabled selected>Select Status</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="pending">Pending</option>
                            </select>
                            <label for="statusSelect">Status</label>
                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="upload-label-text">Featured Image</label>
                            <div class="image-upload-box" onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-cloud-upload-alt mb-2" style="font-size: 2rem; color: var(--primary-accent);"></i>
                                <span class="small opacity-75">Click to upload image</span>
                                <input type="file" id="fileInput" name="image" hidden accept="image/*">
                            </div>
                            @error('image')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end btn-group-mobile">
                    <button type="button" class="btn btn-cancel">Discard</button>
                    <button type="submit" class="btn btn-submit">Publish Post</button>
                </div>
            </form>

        </div>
    </div>
@endsection
