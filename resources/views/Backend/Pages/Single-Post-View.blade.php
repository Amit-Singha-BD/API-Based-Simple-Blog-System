@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4 admin-reveal">
            <div class="col-12 d-flex align-items-center">
                <div>
                    <h3 class="fw-bold text-white mb-1">Post Details</h3>
                    <p class="text-secondary small mb-0">Reviewing post information</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 admin-reveal">
                <div class="blogapp-card h-100">
                    <div class="featured-image-container mb-4 text-center">
                        <div class="bg-dark bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 350px;">
                            <img src="{{ asset('storage/posts/' . $post->image) }}" alt="">
                        </div>
                    </div>

                    <h2 class="fw-bold text-white mb-3">{{ $post->title }}</h2>

                    <div class="post-content-area mt-4">
                        <h5 class="text-info mb-3">Description</h5>
                        <div class="text-secondary" style="line-height: 1.8;">
                            {{ $post->description }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 admin-reveal">
                <div class="blogapp-card mb-4">
                    <h5 class="fw-bold text-white mb-4 border-bottom border-white border-opacity-10 pb-2">Post Information
                    </h5>

                    <div class="d-flex flex-column gap-4">
                        <div class="info-item">
                            <label class="text-secondary small d-block mb-1">Author Name</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle text-info me-2"></i>
                                <span class="text-white fw-bold">{{ $post->author }}</span>
                            </div>
                        </div>

                        <div class="info-item">
                            <label class="text-secondary small d-block mb-1">Category Reference</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-tag text-warning me-2"></i>
                                <span class="text-white fw-bold">{{ $post->category->category_name }}</span>
                            </div>
                        </div>

                        <div class="info-item">
                            <label class="text-secondary small d-block mb-1">Current Status</label>
                            <div class="d-flex align-items-center">
                                <span
                                    class="badge bg-success bg-opacity-10 text-light border border-success border-opacity-25 px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i> {{ $post->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
