<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>

    <nav class="vertnav navbar navbar-light">

        <!-- Logo -->
        <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('dashboard') }}">
                <img src="{{ asset('backend/dark/assets/images/logo.png') }}" alt="Logo"
                    style="width: 140px; height: auto;">
            </a>
        </div>


        <!-- ===== Admin Section ===== -->
        <p class="text-muted nav-heading mt-4 mb-1"><span>Admin</span></p>

        <ul class="navbar-nav flex-fill w-100 mb-2">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="fe fe-home fe-16"></i>
                    <span class="ml-3 item-text">Dashboard</span>
                </a>
            </li>

            <!-- Manage Users -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="fe fe-user fe-16"></i>
                    <span class="ml-3 item-text">Manage Users</span>
                </a>
            </li>

            <!-- Manage Patients -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}"
                    href="{{ route('admin.patients.index') }}">
                    <i class="fe fe-users fe-16"></i>
                    <span class="ml-3 item-text">Manage Patients</span>
                </a>
            </li>

            <!-- Manage Visits -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('visits.*') ? 'active' : '' }}"
                    href="{{ route('admin.visits.index') }}">
                    <i class="fe fe-clipboard fe-16"></i>
                    <span class="ml-3 item-text">Manage Visits</span>
                </a>
            </li>
        </ul>

    </nav>
</aside>
