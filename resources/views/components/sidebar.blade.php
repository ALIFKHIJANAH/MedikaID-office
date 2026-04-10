<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="#">Bahri Klinik</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">BK</a>
        </div>

        <ul class="sidebar-menu">

            <li class="menu-header">Dashboard</li>

            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-fire"></i>
                    <span>Dashboard</span>
                </a>

                <ul class="dropdown-menu">

                    <li>
                        <a class="nav-link" href="{{ route('home') }}">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a class="nav-link" href="{{ route('users.index') }}">
                            Users
                        </a>
                    </li>

                    <li>
                        <a class="nav-link" href="{{ route('doctors.index') }}">
                            Doctors
                        </a>
                    </li>

                    <li>
                        <a class="nav-link" href="{{ route('ai.index') }}">
                            AI Assistant
                        </a>
                    </li>

                </ul>
            </li>

        </ul>

    </aside>
</div>