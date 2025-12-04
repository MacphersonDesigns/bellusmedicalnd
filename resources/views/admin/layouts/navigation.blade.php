<?php use App\Models\User; ?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="" class="brand-link">
        <img src="{{ asset('front/images/logo.webp') }}" alt="AdminLTE Logo" class="brand-image" style="opacity: .8">
        {{-- <span class="brand-text font-weight-light">Studio La Portal</span> --}}
    </a>

    <div style="padding-bottom:10px; height:100vh">
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a href="{{ route('admin.users') }}"
                            class="nav-link {{ Route::currentRouteName() === 'admin.users' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users</p>
                        </a>
                    </li> --}}
                    <li
                        class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['cms.home.edit', 'cms.about.edit', 'cms.contact.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['cms.home.edit', 'cms.about.edit', 'cms.contact.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                CMS
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('cms.home.edit') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'cms.home.edit' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Home</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('cms.about.edit') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'cms.about.edit' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>About Us</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('cms.contact.edit') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'cms.contact.edit' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Contact Us</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['services.index', 'services.create', 'services.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['services.index', 'services.create', 'services.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-concierge-bell"></i>
                            <p>
                                Services
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('services.index') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'services.index' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Services</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('services.create') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'services.create' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Service</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['team-members.index', 'team-members.create', 'team-members.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['team-members.index', 'team-members.create', 'team-members.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Team Members
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('team-members.index') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'team-members.index' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Team Members</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('team-members.create') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'team-members.create' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Team Member</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['blogs.index', 'blogs.create', 'blogs.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['blogs.index', 'blogs.create', 'blogs.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-blog"></i>
                            <p>
                                Blogs
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('blogs.index') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'blogs.index' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Blogs</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blogs.create') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'blogs.create' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Blog</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                   <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['productservice.index', 'productservice.create', 'productservice.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['productservice.index', 'productservice.create', 'productservice.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box"></i>
                            <p>
                                Products System
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('productservice.index') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'productservice.index' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Product & Services</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="{{ route('productservice.create') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'productservice.create' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Product/Service</p>
                                </a>
                            </li> --}}
                        </ul>
                    </li>

                    <li
                        class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['admin.profile.index', 'admin.profile.update']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.profile.index', 'admin.profile.update']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>
                                Account Settings
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.profile.index') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'admin.profile.index' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Profile Settings</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Logout</p>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    <li
                        class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['cms.website-settings.edit']) ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['cms.website-settings.edit']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>
                                Website Settings
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('cms.website-settings.edit') }}"
                                    class="nav-link {{ Route::currentRouteName() === 'cms.website-settings.edit' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Settings</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</aside>
