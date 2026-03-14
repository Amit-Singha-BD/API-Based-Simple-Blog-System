@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="mb-0">Manage Users</h4>
                <p class="text-secondary small">
                    View, edit, and manage all users according to their roles.
                    Admins and Super Admins can update or delete users, while Editors have view-only access.
                </p>
            </div>
        </div>

        <div class="table-section shadow">
            <div class="table-responsive">
                <table class="table responsive-table">
                    <thead>
                        <tr class="text-center">
                            <th>SR</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="text-center">
                                <td data-label="SR" class="fw-bold">{{ $loop->iteration }}</td>
                                <td data-label="Image" class="fw-bold"><img src="{{ $user->image ? asset('storage/users/' . $user->image) : asset('storage/users/default.jpg') }}" alt="" class="user-img"></td>
                                <td data-label="Name" class="fw-bold">{{ $user->name }}</td>
                                <td data-label="Role"><span class="status-badge">{{ $user->role }}</span></td>
                                <td data-label="Phone">{{ $user->phone }}</td>
                                <td data-label="Actions">
                                    <div class="action-btn-container justify-content-lg-center">
                                        @can('view', $user)
                                            <a href="{{ route('admin.users.show', $user->id) }}" class="action-btn btn-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan
                                        @can('update', $user)
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="action-btn btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $user)
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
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
        </div>
    </div>
@endsection
