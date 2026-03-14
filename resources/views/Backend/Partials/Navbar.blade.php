<nav class="navbar admin-navbar">
    <div class="container-fluid">
        <button id="toggleSidebar" class="btn text-white fs-4 border-0 p-0">
            <i class="fas fa-bars"></i>
        </button>
        <div class="dropdown ms-auto">
            <button class="btn dropdown-toggle text-white border-0" type="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                <li><a class="dropdown-item" href="{{ route('admin.users.show', Auth::user()->id) }}">Profile</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>