@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="cat-edit-wrapper admin-reveal">
        <div class="d-flex align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h4 class="mb-1 text-white fw-bold">Edit Category</h4>
                <p class="text-secondary small">Update category details and hierarchy.</p>
            </div>
        </div>

        <div class="cat-edit-form-card shadow">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-12">
                        <div class="form-floating cat-edit-floating mb-3">
                            <input type="text" class="form-control cat-edit-input @error('category_name') is-invalid @enderror" id="catName" name="category_name" value="{{ old('category_name', $category->category_name) }}" placeholder="Category Name">
                            <label for="catName">Category Name</label>

                            @error('category_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating cat-edit-floating mb-3">
                            <input type="text" class="form-control cat-edit-input @error('slug') is-invalid @enderror" id="catSlug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="Slug (e.g. web-development)">
                            <label for="catSlug">Slug</label>

                            @error('slug')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating cat-edit-floating mb-3">
                            <textarea class="form-control cat-edit-input @error('category_description') is-invalid @enderror" id="catDesc" name="category_description" placeholder="Category Description" style="height: 150px">{{ old('category_description', $category->category_description) }}</textarea>
                            <label for="catDesc">Category Description</label>

                            @error('category_description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 btn-group-mobile">
                    <button type="submit" class="cat-edit-btn-save">
                        Update Category
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
