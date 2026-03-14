@extends('Frontend.Layout.MasterLayout')
@section('content')

    @php
        use Illuminate\Support\Str;
    @endphp

    <section class="blogapp-hero blogapp-animate">
        <div class="container">
            <h1>Modern Blog Platform</h1>
            <p class="text-light">API powered • Clean UI • Portfolio ready</p>
        </div>
    </section>

    <section class="pb-4 blogapp-animate">
        <div class="container">
            <form id="filterForm" action="{{ route('home.view') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-8">
                        <input type="text" id="searchInput" name="search" class="form-control blogapp-search" placeholder="Search posts..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select blogapp-filter" id="categorySelect">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
            <div class="search-result-container mt-3">
                @if(request('search') || request('category'))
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
                                        Showing <span class="highlight-info">{{ $totalPosts }}</span> {{ Str::plural('post', $totalPosts) }} 
                                        in <span class="highlight-warning">{{ $categoryCount }}</span> {{ Str::plural('category', $categoryCount) }}.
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
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($posts as $post)
                    <div class="col-md-4 blogapp-animate">
                        <div class="blogapp-card">
                            <img src="{{ $post->image ? asset('storage/posts/' . $post->image ) : asset('storage/posts/normal.jpg') }}">
                            <div class="blogapp-card-body">
                                <h5>{{ Str::limit($post->title, 30, '...') }}</h5>
                                <p class="text-light small">{{ Str::limit($post->description, 50, '...') }}</p>
                                <a href="{{ route('post.view', $post->id) }}" class="blogapp-view-btn">View Post</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <nav class="mt-5 blogapp-animate">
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
    </section>

    <script>
        window.addEventListener("load", () => {
            document.querySelectorAll(".blogapp-animate").forEach((el, index) => {
                setTimeout(() => el.classList.add("show"), index * 200);
            });
        });

        const navbar = document.getElementById("blogappNavbar");
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("blogapp-shrink", window.scrollY > 80);
        });

        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchInput');
            const categorySelect = document.getElementById('categorySelect');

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
