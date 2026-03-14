@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="mb-0">All Categories</h4>
                <p class="text-secondary small">Organize and manage your blog categories.</p>
            </div>
        </div>

        <div class="table-section shadow">
            <div class="table-responsive">
                <table class="table responsive-table">
                    <thead>
                        <tr class="text-center">
                            <th>SR</th>
                            <th>Category Name</th>
                            <th>Post Count</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr class="text-center">
                                <td data-label="SR" class="fw-bold">{{ $loop->iteration }}</td>
                                <td data-label="Category Name" class="fw-bold">{{ $category->category_name }}</td>
                                <td data-label="Post Count"><span class="count-badge">{{ $category->posts_count }}</span></td>
                                <td data-label="Created Date">{{ $category->created_at->format('d M Y') }}</td>
                                <td data-label="Actions">
                                    <div class="action-btn-container justify-content-lg-center">
                                        @can('update', $category)
                                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="action-btn btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $category)
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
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
                    @if ($categories->onFirstPage())
                        <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $categories->previousPageUrl() }}"><i
                                    class="fas fa-chevron-left"></i></a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                        <li class="page-item {{ $categories->currentPage() == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($categories->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $categories->nextPageUrl() }}"><i
                                    class="fas fa-chevron-right"></i></a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@endsection
