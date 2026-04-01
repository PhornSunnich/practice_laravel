<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                <span class="icon-menu"></span>
            </button>
        </div>
        <div>
            <a class="navbar-brand brand-logo" href="{{ route('products') }}">
                <img src="{{ asset('assets/images/logo.svg') }}" alt="logo" />
            </a>
            <a class="navbar-brand brand-logo-mini" href="{{ route('products') }}">
                <img src="{{ asset('assets/images/logo-mini.svg') }}" alt="logo" />
            </a>
        </div>
    </div>

    <div class="navbar-menu-wrapper d-flex align-items-top">
        <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
                <h1 class="welcome-text">
                    Good Morning, 
                    <span class="text-black fw-bold">
                        {{ auth()->check() ? auth()->user()->name : 'Guest' }}
                    </span>
                </h1>
                <h3 class="welcome-sub-text">Your performance summary this week</h3>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <!-- Existing items (Search, Notifications, Messages) can stay here -->

            <li class="nav-item d-none d-lg-block">
                <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                    <span class="input-group-addon input-group-prepend border-right">
                        <span class="icon-calendar input-group-text calendar-icon"></span>
                    </span>
                    <input type="text" class="form-control">
                </div>
            </li>

            <li class="nav-item">
                <form class="search-form" action="#">
                    <i class="icon-search"></i>
                    <input type="search" class="form-control" placeholder="Search Here" title="Search here">
                </form>
            </li>

            <!-- Notification Dropdown (you can keep as is) -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                    <i class="icon-bell"></i>
                    <span class="count"></span>
                </a>
                <!-- Your notification dropdown content here -->
            </li>

            <!-- Message Dropdown (you can keep as is) -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="countDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="icon-mail icon-lg"></i>
                </a>
                <!-- Your message dropdown content here -->
            </li>

            <!-- ==================== AUTHENTICATION SECTION ==================== -->
            <li class="nav-item dropdown d-none d-lg-block user-dropdown">
                @if(auth()->check())
                    <!-- === LOGGED IN USER === -->
                    <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <img class="img-xs rounded-circle" 
                             src="{{ asset('assets/images/faces/face8.jpg') }}" 
                             alt="Profile image">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                        <div class="dropdown-header text-center">
                            <img class="img-md rounded-circle" 
                                 src="{{ asset('assets/images/faces/face8.jpg') }}" 
                                 alt="Profile image">
                            <p class="mb-1 mt-3 fw-semibold">{{ auth()->user()->name }}</p>
                            <p class="fw-light text-muted mb-0">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <a class="dropdown-item">
                            <i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i> 
                            My Profile
                        </a>
                        <a class="dropdown-item">
                            <i class="dropdown-item-icon mdi mdi-message-text-outline text-primary me-2"></i> 
                            Messages
                        </a>
                        <a class="dropdown-item">
                            <i class="dropdown-item-icon mdi mdi-calendar-check-outline text-primary me-2"></i> 
                            Activity
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i>
                                Sign Out
                            </button>
                        </form>
                    </div>

                @else
                    <!-- === GUEST USER (Not Logged In) === -->
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="icon-key me-2"></i> Login
                    </a>
                    <a class="nav-link ms-3" href="{{ route('register') }}">
                        <i class="icon-plus me-2"></i> Register
                    </a>
                @endif
            </li>
            <!-- ==================== END AUTH SECTION ==================== -->

            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
                <span class="mdi mdi-menu"></span>
            </button>
        </ul>
    </div>
</nav>