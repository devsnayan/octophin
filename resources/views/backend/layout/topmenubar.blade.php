<body class="compact-menu">
    <div class="overlay"></div>
    <main class="page-content content-wrap">
        <div class="navbar">
            <div class="navbar-inner">
                <div class="sidebar-pusher">
                    <a href="javascript:void(0);" class="waves-effect waves-button push-sidebar">
                        <i class="icon-arrow-right"></i>
                    </a>
                </div>

                <div class="logo-box">
                    <a href="{{ url('/') }}" class="logo-text"><span>Octophin</span></a>
                </div><!-- Logo Box -->

                <div class="topmenu-outer">
                    <div class="top-menu">

                        <ul class="nav navbar-nav navbar-left">
                            <li>
                                <a href="javascript:void(0);" class="sidebar-toggle"><i class="icon-arrow-left"></i></a>
                            </li>
                        </ul>

                        <ul class="nav navbar-nav navbar-right">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <span class="user-name">{{ Auth::user()->name }}<i class="fa fa-angle-down"></i></span>
                                    <img class="img-circle avatar" src="backend/assets/images/avatar1.png" width="40" height="40" alt="">
                                </a>
                                <ul class="dropdown-menu dropdown-list" role="menu">
                                    <li role="presentation"><a href="#"><i class="icon-user"></i>Seetings</a></li>
                                    <li role="presentation"><a href="#"><i class="icon-user"></i>Profile</a></li>
                                    <li role="presentation"><a href="#"><i class="icon-lock"></i>Change Password</a></li>
                                    <li role="presentation"><a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i class="icon-key m-r-xs"></i>Log out</a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul><!-- Nav -->
                    </div><!-- Top Menu -->
                </div>
            </div>
        </div><!-- Navbar -->
