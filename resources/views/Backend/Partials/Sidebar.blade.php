<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="fw-bold mb-0">My<span style="color:var(--primary-accent)">Admin</span></h4>
        <div class="close-sidebar" id="closeSidebar"><i class="fas fa-times"></i></div>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <span><i class="fas fa-chart-line me-2"></i> Dashboard</span>
            </a>
        </li>

        <li class="has-submenu">
            <a href="javascript:void(0)" class="nav-link-admin {{ Route::is('admin.posts.index') || Route::is('admin.posts.create') || Route::is('admin.posts.edit') || Route::is('admin.posts.show') ? 'active' : '' }}" onclick="toggleSub(this)">
                <span><i class="fas fa-edit me-2"></i> Posts Manage</span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{ route('admin.posts.index') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.posts.index') ? 'active' : '' }}"><i class="fas fa-list me-2"></i> All Posts</a>
                </li>
                <li>
                    <a href="{{ route('admin.posts.create') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.posts.create') ? 'active' : '' }}"><i class="fas fa-plus me-2"></i> Create Post</a>
                </li>
            </ul>
        </li>

        <li class="has-submenu">
            <a href="javascript:void(0)" class="nav-link-admin {{ Route::is('admin.categories.index') || Route::is('admin.categories.create') || Route::is('admin.categories.edit') ? 'active' : '' }}" onclick="toggleSub(this)">
                <span><i class="fas fa-folder me-2"></i> Category Manage</span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.categories.index') ? 'active' : '' }}"><i class="fas fa-tags me-2"></i> All Category</a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.create') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.categories.create') ? 'active' : '' }}"><i class="fas fa-plus me-2"></i> Create Category</a>
                </li>
            </ul>
        </li>

        @if (Auth::user()->role === 'admin')
            <li class="has-submenu">
                <a href="javascript:void(0)" class="nav-link-admin {{ Route::is('admin.users.index') || Route::is('admin.users.create') || Route::is('admin.users.edit') || Route::is('admin.users.show') ? 'active' : '' }}" onclick="toggleSub(this)">
                    <span><i class="fas fa-users me-2"></i> Users Manage</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.users.index') ? 'active' : '' }}"><i class="fa-solid fa-users-line me-2"></i> All Users</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.create') }}" class="nav-link-admin small opacity-75 {{ Route::is('admin.users.create') ? 'active' : '' }}"><i class="fas fa-plus me-2"></i> Create Users</a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="{{ route('admin.contacts.unread') }}" class="nav-link-admin {{ Route::is('admin.contacts.unread') || Route::is('admin.contacts.read') || Route::is('admin.contacts.show') ? 'active' : '' }}"><span><i class="fas fa-comments me-2"></i> Contacts</span></a>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" class="nav-link-admin {{ Route::is('admin.settings.index') ? 'active' : '' }}"><span><i class="fas fa-sliders me-2"></i> Settings</span></a>
            </li>
        @endif
    </ul>
</nav>