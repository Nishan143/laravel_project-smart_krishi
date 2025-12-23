@extends('website.layouts.website')
@section('content')
    <!-- blog_part start -->
    <section class="blog_part py_90" id="blog_sec">
        <div class="container">
            <!-- common_heading start -->
            <div class="row">
                <div class="col-12 col-sm-12 col-md-8 col-lg-6 offset-lg-3 offset-md-2">
                    <div class="common_heading text-center">
                        <h3>Bank Loans</h3>
                        <p>The loan is for Bangladeshi farmers for crops, fisheries, and livestock</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 scarch">
                <div class="container">
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>
            </div>
            <!-- common_heading end -->

            <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/bank asia.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Bank Asia </h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/asia') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/prime bank 22.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Prime Bank</h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/prime') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/trust bank.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Trust Bank</h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/trust') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/brack bank.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Brac Bank </h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/brac') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/agrani bank 22.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Agrani Bank </h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/agrani') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/janata bank.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Janata Bank</h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/janata') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/rupali bank.png" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Rupali Bank</h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/rupali') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/sonali bank.jpeg" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Sonali Bank </h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/sonali') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="blog_item mt_30">
                        <div class="blog_item_img">
                            <img src="{{ asset('contents/website') }}/images/grameen bank.jpeg" alt="Bank asia"
                                class="img-fluid-bank">
                        </div>
                        <div class="video_item_cont">
                            <small>March 18, 2025</small>
                            <h4>Grameen Bank</h4>
                            <p>Demo description. Here will be the description of the blog. It will be small in font..</p>
                            <a href="{{ url('dashboards/bank/grameen') }}">READ MORE</a>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-12 col-sm-12">
                    <div class="blog_extra_btn text-center">
                        <a href="#" class="btn_com btn">VIEW ALL Blog</a>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <!-- blog_part end -->
@endsection
