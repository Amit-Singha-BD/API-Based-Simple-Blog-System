@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="d-flex align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h4 class="mb-1 text-white">Create New Category</h4>
                <p class="text-secondary small">Add a new category to organize your posts.</p>
            </div>
        </div>

        <div class="form-section shadow">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="catName" name="category_name" placeholder="Category Name" value="{{ old('category_name') }}">
                            <label for="catName">Category Name</label>

                            @error('category_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="catSlug" name="slug" placeholder="Slug (e.g. web-development)" value="{{ old('slug') }}">
                            <label for="catSlug">Slug (Optional)</label>

                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control @error('category_description') is-invalid @enderror" id="catDesc" name="category_description" placeholder="Description" style="height: 150px">{{ old('category_description') }}</textarea>
                            <label for="catDesc">Category Description</label>

                            @error('category_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 btn-group-mobile">
                    <button type="submit" class="btn btn-save-category">Create Category</button>
                </div>
            </form>

        </div>
    </div>
@endsection
