@extends('Backend.Layout.MasterLayout')

@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp

    <div class="dashboard-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">All Posts List</h4>
                <p class="text-secondary small">Manage and overview all your published content.</p>
            </div>
        </div>

        <section class="pb-4">
            <form id="filterForm" action="{{ route('admin.posts.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" id="searchInput" class="form-control blogapp-search"
                            placeholder="Search posts title..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select blogapp-filter" name="category" id="categorySelect">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select blogapp-filter" name="status" id="statusSelect">
                            <option value="">All Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published
                            </option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>
            </form>
            <div class="search-result-container mt-3">
                @if(request('search') || request('category') || request('status'))
                    <div class="result-motion-wrapper">
                        @if($totalPosts > 0)
                            <div class="search-success-box d-flex align-items-center">
                                <div class="status-pulse-wrapper me-3">
                                    <div class="pulse-core"></div>
                                    <div class="pulse-ring"></div>
                                </div>
                                
                                <div class="result-content">
                                    <p class="mb-0 text-white opacity-75 small text-uppercase fw-bold tracking-wider">Search Results</p>
                                    <h6 class="mb-0 text-white">
                                        Showing <span class="highlight-info">{{ $totalPosts }}</span> post{{ $totalPosts > 1 ? 's' : '' }}
                                        in <span class="highlight-warning">{{ $categoryCount }}</span> categor{{ $categoryCount > 1 ? 'ies' : 'y' }}
                                        and <span class="highlight-success">{{ $statusCount }}</span> statu{{ $statusCount > 1 ? 'ses' : 's' }}.
                                    </h6>
                                </div>

                                <a href="{{ url()->current() }}" class="ms-auto clear-result-btn" title="Clear Filters">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                        @else
                            <div class="search-empty-box d-flex align-items-center">
                                <div class="empty-icon-wrapper me-3">
                                    <i class="fas fa-search-minus bounce-animation"></i>
                                </div>
                                <div>
                                    <p class="mb-0 text-white fw-bold">No Matches Found</p>
                                    <p class="mb-0 text-secondary small">Try adjusting your search or filters.</p>
                                </div>
                                <a href="{{ url()->current() }}" class="ms-auto clear-result-btn" title="Clear Filters">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        <div class="table-section shadow">
            <div class="table-responsive">
                <table class="table responsive-table">
                    <thead>
                        <tr class="text-center">
                            <th>SR</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr class="text-center">
                                <td data-label="SR" class="fw-bold">{{ $loop->iteration }}</td>
                                <td data-label="Title" class="fw-bold">{{ Str::limit($post->title, 30) }}</td>
                                <td data-label="Category">{{ $post->category->category_name }}</td>
                                <td data-label="Status"><span class="text-uppercase {{ $post->status == 'published' ? 'status-badge-success' : ($post->status == 'pending' ? 'status-badge-primary' : 'status-badge-warning') }}">{{ $post->status }}</span></td>
                                <td data-label="Date">{{ $post->created_at->format('d M Y') }}</td>
                                <td data-label="Actions">
                                    <div class="action-btn-container justify-content-lg-center">
                                        @can('view', $post)
                                            <a href="{{ route('admin.posts.show', $post->id) }}" class="action-btn btn-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan
                                        @can('update', $post)
                                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="action-btn btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $post)
                                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-btn btn-delete" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <nav class="custom-pagination">
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($posts->onFirstPage())
                        <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $posts->previousPageUrl() }}"><i
                                    class="fas fa-chevron-left"></i></a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                        <li class="page-item {{ $posts->currentPage() == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($posts->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $posts->nextPageUrl() }}"><i
                                    class="fas fa-chevron-right"></i></a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchInput');
            const categorySelect = document.getElementById('categorySelect');
            const statusSelect = document.getElementById('statusSelect');

            // Debounce function to prevent too many submits while typing
            function debounce(func, wait = 300) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            // Submit form when Enter is pressed in search input
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault(); // prevent default form submit
                    form.submit();
                }
            });

            // Submit form when category or status changes
            categorySelect.addEventListener('change', () => form.submit());
            statusSelect.addEventListener('change', () => form.submit());

        });
    </script>
@endsection
