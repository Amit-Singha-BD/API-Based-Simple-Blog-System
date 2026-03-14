@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="mb-4">
            <h4 class="mb-1">Admin Dashboard Overview</h4>
            <p class="text-secondary small">Welcome! Here is the latest performance of your platform.</p>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 mb-4">
                <div class="blogapp-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="opacity-75 small mb-1 text-uppercase">Total Posts</p>
                            <h2 class="fw-bold mb-0">{{ $totalPosts }}</h2>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="blogapp-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="opacity-75 small mb-1 text-uppercase">Total Users</p>
                            <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                        </div>
                        <div class="card-icon" style="color: #ffc107; background: rgba(255, 193, 7, 0.1);">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="blogapp-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="opacity-75 small mb-1 text-uppercase">Total Categories</p>
                            <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                        </div>
                        <div class="card-icon" style="color: #00ff88; background: rgba(0, 255, 136, 0.1);">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="table-section h-100">
                    <div class="d-flex justify-content-center align-items-center mb-4">
                        <h5><i class="fas fa-paper-plane me-2 text-info"></i> Recent Posts</h5>
                    </div>
                    <table class="table responsive-table">
                        <thead>
                            <tr class="text-center">
                                <th>Post Title</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recantPosts as $post)
                                <tr class="text-center">
                                    <td data-label="Post Title">{{ $post->title }}</td>
                                    <td data-label="Category">{{ $post->category->category_name }}</td>
                                    <td data-label="Status"><span class="text-uppercase {{ $post->status == 'published' ? 'status-badge-success' : ($post->status == 'pending' ? 'status-badge-primary' : 'status-badge-warning') }}">{{ $post->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="table-section h-100">
                    <div class="d-flex justify-content-center align-items-center mb-4">
                        <h5><i class="fas fa-tags me-2 text-warning"></i> Categories</h5>
                    </div>
                    <table class="table responsive-table">
                        <thead>
                            <tr class="text-center">
                                <th>Category Name</th>
                                <th class="text-end">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="text-center">
                                    <td data-label="Category Name">{{ $category->category_name }}</td>
                                    <td data-label="Count" class="fw-bold mobile-left"><span class="count-badge">{{ $category->posts_count }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
