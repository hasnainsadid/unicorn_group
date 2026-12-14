<aside id="layout-menu" class="layout-menu menu-vertical menu"
    style="touch-action: none; user-select: none; -webkit-user-drag: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);">

    <div class="app-brand demo ">
        <a href="/dashboard" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('backend/logo/unicorn_logo.png') }}" alt="Logo" height="40"
                    class="app-brand-logo-default">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-3">Unicorn</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
            <i class="icon-base ti tabler-x d-block d-xl-none"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>



    <ul class="menu-inner py-1 ps ps--active-y">
        <!-- Dashboards -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }} open">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-smart-home"></i>
                <div>Dashboards</div>
            </a>
        </li>

        <!-- pages -->
        <li class="menu-header small">
            <span class="menu-header-text">Main pages</span>
        </li>
        <li class="menu-item {{ request()->routeIs('sliders.*') ? 'active' : '' }}">
            <a href="{{ route('sliders.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-slideshow"></i>
                <div>Hero Slider</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('about-sections.*') ? 'active' : '' }}">
            <a href="{{ route('about-sections.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-layout-list"></i>
                <div>About Sections</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <a href="{{ route('clients.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users-group"></i>
                <div>Clients</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('managements.*') ? 'active' : '' }}">
            <a href="{{ route('managements.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div>Management</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('concerns.*') ? 'active' : '' }}">
            <a href="{{ route('concerns.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-building-skyscraper"></i>
                <div>Concerns</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <a href="{{ route('admin.projects.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-building-community"></i>
                <div>Projects</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
            <a href="{{ route('admin.achievements.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-award"></i>
                <div>Achievements</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.news-events.*') ? 'active' : '' }}">
            <a href="{{ route('admin.news-events.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-news"></i>
                <div>News &amp; Events</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}">
            <a href="{{ route('admin.careers.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-briefcase"></i>
                <div>Career</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('albums.*') ? 'active' : '' }}">
            <a href="{{ route('albums.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-photo"></i>
                <div>Gallery</div>
            </a>
        </li>

        <!-- Forms -->
        <li class="menu-item {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            <a href="{{ route('contacts.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-message"></i>
                <div>Contact Us</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <a href="{{ route('settings.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-settings"></i>
                <div>Settings</div>
            </a>
        </li>
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
        <i class="ti tabler-menu icon-base"></i>
        <i class="ti tabler-chevron-right icon-base"></i>
    </a>
</div>
