<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<website>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Agreculture</title>
    <link rel="stylesheet" href="{{ asset('contents/website') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('contents/website') }}/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('contents/website') }}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('contents/website') }}/css/style.css">
</website>

<body>
    <!-- header start -->
    <header>
        <section class="herader_top_part">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="herader_top_content text-start">
                            <p>Welcome to SMART KRISHI</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="herader_top_content">
                            <ul class="d-flex justify-content-end">
                                <!-- <button class="btn  top_right_btn" type="button"  aria-expanded="false">
                                    <img src="{{ asset('contents/website') }}/images/Photoroom-20241221_213604.png" class="img-fluid">
                                        Aktaruzzaman Nishan
                             </button>
                                <div class="clr"></div> -->
                                <li><a href="#"><i class="fa-solid fa-phone"></i>+880 1955 660 033</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <nav class="navbar navbar-expand-lg menu_part">
            <div class="container">
                <a class="navbar-brand" href="{{ url('dashboards') }}">
                    <img src="{{ asset('contents/website') }}/images/Smart Krishi-logo.png" alt=""
                        class="img-fluid_logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto menu">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ url('dashboards') }}">HOME</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Product
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('dashboards/fertilizer') }}">Fartilizer</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ url('dashboards/machinery') }}">Machinery</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ url('dashboards/seed') }}">Seeds</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('dashboards/bank') }}">Bank Loan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('dashboards/information') }}">Information</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('dashboards/about') }}">About Us</a>
                        </li>
                        <div class=" login_bat">
                            <li class="nav-item dropdown">
                                <a class="nav-link " href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Log in
                                </a>
                                {{-- <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="login.html">Farmer</a></li>
                                    <li><a class="dropdown-item" href="login.html">Vendor</a></li>
                                </ul> --}}
                            </li>
                        </div>
                        <div class=" signup_bat">
                            <li class="nav-item dropdown">
                                <a class="nav-link " href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Sign Up
                                </a>
                                {{-- <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="singup.html">Farmer</a></li>
                                    <li><a class="dropdown-item" href="singup.html">Vendor</a></li>
                                </ul> --}}
                            </li>
                        </div>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- header end -->

    @yield('content')
    <!-- footer start -->
    <footer>


        <!-- main_footer_part start -->
        <section class="main_footer_part" id="main_footer_sec">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="footer_contact mt_30">
                            <h4 class="ft_heading">Contact Details</h4>
                            <div class="footer_contact_item">
                                <div class="row">
                                    <div class="col-2">
                                        <i class="fa-solid fa-map-marker-alt"></i>
                                    </div>
                                    <div class="col-10">
                                        <p>Dhanmondhi ,shonkor</p>
                                    </div>
                                </div>
                            </div>
                            <div class="footer_contact_item">
                                <div class="row">
                                    <div class="col-2">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <div class="col-10">
                                        <p class="pl_40">+880 1955 660 033</p>
                                    </div>
                                </div>
                            </div>
                            <div class="footer_contact_item">
                                <div class="row">
                                    <div class="col-2">
                                        <i class="fa-solid fa-globe-asia"></i>
                                    </div>
                                    <div class="col-10">
                                        <p class="pl_40">info@studyworkpr.com</p>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="footer_contact_sicon">
                            <ul class="d-flex justify-content-start">
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-whatsapp"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-phone-flip"></i></a></li>
                            </ul>
                        </div> -->

                            <div class="footer-logo">
                                <img src="{{ asset('contents/website') }}/images/Smart Krishi-logo.png"
                                    alt="">
                            </div>

                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-12 col-lg-8">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="ft_link mt_30">
                                    <h4 class="ft_heading">Development Team Members</h4>
                                    <ul>
                                        <li><a href="#">Aktaruzzaman Nishan</a></li>
                                        <li><a href="#">Kanrun Nahar Priyanka</a></li>
                                        <li><a href="#">Nabil Morshed</a></li>
                                    </ul>
                                </div>

                                <div class="footer_contact_sicon">
                                    <ul class="d-flex justify-content-start">
                                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fa-brands fa-whatsapp"></i></a></li>
                                        <li><a href="#"><i class="fa-solid fa-phone-flip"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="ft_link mt_30">
                                    <h4 class="ft_heading">Our Services</h4>
                                    <ul>
                                        <li><a href="#">Farming Plan</a></li>
                                        <li><a href="#">Farming Road Mape</a></li>
                                        <li><a href="#">Problem solving</a></li>
                                        <li><a href="#">Selling Product</a></li>
                                        <li><a href="#">Education</a></li>
                                        <li><a href="#">Blog Video</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                            <div class="ft_link mt_30">
                                <h4 class="ft_heading">Quick Links</h4>
                                <ul>
                                    <li><a href="#">Study in Canada</a></li>
                                    <li><a href="#">Study in Canada</a></li>
                                    <li><a href="#">Study in Canada</a></li>
                                    <li><a href="#">Study in Canada</a></li>
                                    <li><a href="#">Study in Canada</a></li>
                                </ul>
                            </div>
                        </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- main_footer_part start -->

        <section class="copy_right_part">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="copy_right_con text-center">
                            <p>© Copyright Smart Krishi. Aktaruzaman,Kamrun Nahar Priyanka & Nabil Morshed</p>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ url('dashboards/information') }}" class="whatsapp-fab" target="_blank"
                aria-label="Chat with us on WhatsApp">
                <i class="fa-brands fa-pied-piper-hat"></i>
            </a>
        </section>
    </footer>
    <!-- footer end-->
    <!-- java_script link start -->
    <script src="{{ asset('contents/website') }}/js/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('contents/website') }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('contents/website') }}/js/owl.carousel.min.js"></script>
    <script src="{{ asset('contents/website') }}/js/custom.js"></script>
    <!-- java_script link End -->
</body>

</html>
