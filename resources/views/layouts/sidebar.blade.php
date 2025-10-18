<div id="left-sidebar" class="sidebar">
    <div class="sidebar-scroll">
        <!-- User Account -->
        <div class="user-account text-center">
    <div class="user-photo rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:80px; height:80px; margin:auto;">
        <i class="fa fa-user fa-3x text-secondary"></i>
    </div>
    <div class="dropdown mt-2">
        <span>Welcome,</span>
        <a href="javascript:void(0);" class="dropdown-toggle user-name" data-toggle="dropdown">
            <strong>{{ auth()->user()->name }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-right account">
            <li class="divider"></li>
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Logout">
                    <i class="icon-power"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
    <hr>
</div>


        <!-- Sidebar Menu -->
        <nav id="left-sidebar-nav" class="sidebar-nav">
            <ul id="main-menu" class="metismenu">

                <!-- Dashboard -->
                <li class="{{ Request::segment(1) === 'dashboard' ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="icon-home"></i> <span>Dashboard</span>
                    </a>
                </li>

                <!-- Posts -->
                <li class="{{ Request::segment(2) === 'posts' ? 'active' : '' }}">
                    <a href="#postsMenu" class="has-arrow">
                        <i class="icon-note"></i> <span>Posts</span>
                    </a>
                    <ul>
                        <li class="{{ Request::segment(2) === 'posts' && Request::segment(3) === null ? 'active' : '' }}">
                            <a href="{{ route('posts.index') }}">View Posts</a>
                        </li>
                        <li class="{{ Request::segment(3) === 'create' ? 'active' : '' }}">
                            <a href="{{ route('posts.create') }}">Add Post</a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</div>
