@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="mb-4">
            <h4 class="mb-1 text-white">Contact Messages</h4>
            <p class="text-secondary small">Filter messages and reply to users promptly.</p>
        </div>

        <div class="nav-tabs-custom">
            <a href="{{ route('admin.contacts.unread') }}" class="nav-link-custom {{ request()->routeIs('admin.contacts.unread') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Unread
            </a>
            <a href="{{ route('admin.contacts.read') }}" class="nav-link-custom {{ request()->routeIs('admin.contacts.read') ? 'active' : '' }}">
                <i class="fas fa-envelope-open"></i> Read
            </a>
        </div>

        <div class="table-section">
            <div class="table-responsive">
                <table class="table responsive-table">
                    <thead>
                        <tr class="text-center">
                            <th>SR</th>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr class="text-center">
                                <td data-label="SR">{{ $loop->iteration }}</td>
                                <td data-label="User">
                                    <div class="fw-bold text-white">{{ $contact->user_name }}</div>
                                    <div class="small opacity-50">{{ $contact->email }}</div>
                                </td>
                                <td data-label="Subject">{{ $contact->subject }}</td>
                                <td data-label="Date">{{ $contact->created_at->format('d M Y') }}</td>
                                <td data-label="Actions">
                                    <div class="d-flex justify-content-lg-end">
                                        @if (Route::is('admin.contacts.unread'))
                                            <a class="btn-action btn-reply" href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $contact->email }}&su={{ $contact->subject }}&body=Type your message here" target="_blank">
                                                <i class="fas fa-reply"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.contacts.show', $contact->id) }}" title="View" class="btn-action btn-view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($contact->status === 'unread')
                                            <form action="{{ route('admin.message.read', $contact->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="View" class="btn-action btn-edit"><i class="fas fa-envelope-open"></i></button>
                                            </form>
                                        @endif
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
                    @if ($contacts->onFirstPage())
                        <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $contacts->previousPageUrl() }}"><i
                                    class="fas fa-chevron-left"></i></a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($contacts->getUrlRange(1, $contacts->lastPage()) as $page => $url)
                        <li class="page-item {{ $contacts->currentPage() == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($contacts->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $contacts->nextPageUrl() }}"><i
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
