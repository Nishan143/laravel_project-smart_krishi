<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('contents/admin') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('contents/admin') }}/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('contents/admin') }}/css/style.css">
</head>

<body>
    <header>
        <div class="container-fluid header_part">
            <div class="row">
                <div class="col-md-2">
                    <img class="img-fluid logo-img" src="{{ asset('contents/admin') }}/images/Smart Krishi-logo.png"
                        alt="">
                </div>
                <div class="col-md-7"></div>
                <div class="col-md-3 top_right_menu text-end">
                    <div class="dropdown">
                        <button class="btn dropdown-toggle top_right_btn" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('contents/admin') }}/images/avatar.png" class="img-fluid">
                            {{ Auth::User()->name ?? 'Guest' }}

                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-tie"></i> My Profile</a>
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Manage Account</a>
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="clr"></div>
            </div>
        </div>
    </header>
    <section>
        <div class="container-fluid content_part">
            <div class="row">
                <div class="col-md-2 sidebar_part">
                    <div class="user_part">
                        <img class="" src="{{ asset('contents/admin') }}/images/avatar.png" alt="avatar" />

                        <h4> {{ Auth::User()->name ?? 'Guest' }}</h4>
                        <p><i class="fas fa-circle"></i> Online</p>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                            <li><a href="{{ url('dashboard/user') }}"><i class="fas fa-user-circle"></i> Users</a></li>
                            <li><a href="{{ url('dashboard/banner') }}"><i class="fas fa-images"></i> Banner</a></li>
                            <li><a href="#"><i class="fas fa-comments"></i> Contact Message</a></li>
                            <li><a href="#"><i class="fas fa-globe"></i> Live Site</a></li>
                            <li><a href="{{ url('dashboard/farmer') }}"><i class="fa-brands fa-slack"></i> Farmer
                                    Post</a>
                            </li>
                            <li><a href="{{ url('dashboard/machinery') }}"><i class="fa-brands fa-discord"></i>
                                    Machinery</a>
                            </li>
                            <li><a href="{{ url('dashboard/vendor') }}"><i class="fa-brands fa-discord"></i>
                                    Vendor</a>
                            </li>
                            <li><a href="{{ url('dashboard/fertilizer') }}"><i class="fa-brands fa-docker"></i>
                                    Fertilizer</a>
                            </li>
                            <li><a href="{{ url('dashboard/seed') }}"><i class="fa-solid fa-feather"></i> Seed</a></li>
                            <li><a href="{{ url('dashboard/order') }}"><i class="fa-solid fa-truck"></i>Order
                                    Detailes</a>
                            </li>
                            <li><a href="{{ url('dashboard/payment') }}"><i
                                        class="fa-solid fa-money-bill"></i>Payment</a>
                            </li>
                            <li><a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('frm-logout').submit();"><i
                                        class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                        <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
                <div class="col-md-10 content">
                    <div class="row">
                        <div class="col-md-12 breadcumb_part">
                            <div class="bread">
                                <ul>
                                    <li><a href=""><i class="fas fa-home"></i>Home</a></li>
                                    <li><a href=""><i class="fas fa-angle-double-right"></i>Dashboard</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    @yield('content')
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="container-fluid footer_part text-center">
            <div class="row">
                <div class="col-md-2"><img class="img-fluid logo-img"
                        src="{{ asset('contents/admin') }}/images/Smart Krishi-logo.png" alt=""></div>
                <div class="col-md-10 copyright ">
                    <p>Copyright &copy; 2025 | All rights reserved by Dashboard | Development By <a href="#">Smart
                            Krishi Limited.</a></p>
                </div>
                <div class="clr"></div>
            </div>
        </div>
    </footer>
    <script src="{{ asset('contents/admin') }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('contents/admin') }}/js/custom.js"></script>
</body>

</html>
