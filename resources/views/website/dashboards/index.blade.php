@extends('website.layouts.website')
@section('content')
    <!-- banner_part start -->
    <!-- add-to-card start -->
    <style>
        .carousel-item {
            height: 100vh;
            /* Full screen height */
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .carousel-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* dark overlay */
            z-index: 1;
        }

        .carousel-caption {
            bottom: 50%;
            transform: translateY(50%);
            z-index: 2;
        }

        .carousel-caption h1,
        .carousel-caption p {
            color: #fff;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
        }

        .carousel-caption .btn {
            margin-top: 20px;
        }
    </style>
    <!-- Banner Slider Start -->
    <div id="bannerSlider" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#bannerSlider" data-bs-slide-to="0" class="active"
                aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#bannerSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#bannerSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <div class="carousel-item active"
                style="background-image: url('{{ asset('contents/website') }}/images/gari.jpg');">
                <div class="carousel-caption text-center">
                    <h1>Welcome to Our Smart Krishi</h1>
                    <p>Make your dream country for Farming</p>
                    <!-- <a href="#" class="btn btn-primary">Learn More</a> -->
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('{{ asset('contents/website') }}/images/cara2.jpg');">
                <div class="carousel-caption text-center">
                    <h1>Smart Krishi</h1>
                    <p>Make your dream country for Farming.</p>
                    <!-- <a href="#" class="btn btn-light">View Portfolio</a> -->
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('{{ asset('contents/website') }}/images/bennar.jpg');">
                <div class="carousel-caption text-center">
                    <h1>Smart Krishi</h1>
                    <p>Make your dream country for Farming</p>
                    <!-- <a href="#" class="btn btn-success">Contact Us</a> -->
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Banner Slider End -->
    <!-- blog_part start -->
    <section class="blog_part py_90" id="blog_sec">
        <div class="container">
            <!-- common_heading start -->
            <div class="row">
                <div class="col-12 col-sm-12 col-md-8 col-lg-6 offset-lg-3 offset-md-2">
                    <div class="common_heading text-center">
                        <h6>Farmer</h6>
                        <h3>Recent Blog</h3>
                    </div>
                </div>
            </div>
            <!-- common_heading end -->

            <div class="row">
                @foreach ($all_farmer as $data)
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="blog_item mt_30">
                            <div class="blog_item_img">
                                @if ($data->farmer_product_image != '')
                                    <img src="{{ asset('uploads/farmers/' . $data->farmer_product_image) }}"
                                        class="img-fluid" />
                                @else
                                    <img src="{{ asset('contents/admin/images/Smart Krishi-logo.png') }}"
                                        class="img-fluid" />
                                @endif

                            </div>
                            <div class="blog_item_cont">
                                <small>{{ $data->farmer_post_date }}</small>
                                <h4>Aktaruzzaman Nishan</h4>
                                <h5>Product Name :-{{ $data->farmer_product_name }}</h5>
                                <p>Product Details:-{{ $data->farmer_product_Details }}</p>
                                <h6>Price :-{{ $data->farmer_product_price }} Taka</h6>
                                <p>Contact :-{{ $data->farmer_phone_number }}</p>
                                <a href="{{ url('dashboards/farmer/order') }}">Order Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="col-12 col-sm-12">
                <div class="blog_extra_btn text-center">
                    <a href="#" class="btn_com btn">VIEW ALL POSTS</a>
                </div>
            </div>
        </div>
        </div>
    </section>
    <!-- blog_part end -->

    <!-- student_say_part start -->
    <section class="student_say_part py_90" id="student_say_sec">
        <div class="container">
            <!-- common_heading start -->
            <div class="row">
                <div class="col-12 col-sm-12 col-md-8 col-lg-6 offset-lg-3 offset-md-2">
                    <div class="common_heading text-center">
                        <h6>WHAT OUR</h6>
                        <h3>Farmer Say’s</h3>
                    </div>
                </div>
            </div>
            <!-- common_heading end -->

            <div class="row">
                <div class="col-12">
                    <div class="student_say_slide owl-carousel">
                        <div class="student_say_slide_item mt_30">
                            <div class="row">
                                <div class="col-3">
                                    <img src="{{ asset('contents/website') }}/images/feedback_img1.png" alt=""
                                        class="img-star w-100">
                                </div>
                                <div class="col-9">
                                    <h4>Aktaruzzaman Nishan</h4>
                                    <h6>Farmer</h6>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star-half"></i></span>
                                </div>
                                <div class="col-12">
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum.</p>
                                </div>
                            </div>
                        </div>
                        <div class="student_say_slide_item mt_30">
                            <div class="row">
                                <div class="col-3">
                                    <img src="{{ asset('contents/website') }}/images/feedback_img1.png" alt=""
                                        class="img-star w-100">
                                </div>
                                <div class="col-9">
                                    <h4>Nabil Morshed</h4>
                                    <h6>Farmer</h6>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star-half"></i></span>
                                </div>
                                <div class="col-12">
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum.</p>
                                </div>
                            </div>
                        </div>
                        <div class="student_say_slide_item mt_30">
                            <div class="row">
                                <div class="col-3">
                                    <img src="{{ asset('contents/website') }}/images/feedback_img1.png" alt=""
                                        class="img-star w-100">
                                </div>
                                <div class="col-9">
                                    <h4>Kamrun Nahar Priyanka</h4>
                                    <h6>Farmer</h6>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star-half"></i></span>
                                </div>
                                <div class="col-12">
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum.</p>
                                </div>
                            </div>
                        </div>
                        <div class="student_say_slide_item mt_30">
                            <div class="row">
                                <div class="col-3">
                                    <img src="{{ asset('contents/website') }}/images/feedback_img1.png" alt=""
                                        class="img-star w-100">
                                </div>
                                <div class="col-9">
                                    <h4>Mostofa</h4>
                                    <h6>Farmer</h6>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star-half"></i></span>
                                </div>
                                <div class="col-12">
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- student_say_part end -->
@endsection
