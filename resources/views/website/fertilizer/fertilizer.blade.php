@extends('website.layouts.website')
@section('content')
    <!-- blog_part start -->
    <section class="blog_part py_90" id="blog_sec">
        <div class="container">
            <!-- common_heading start -->
            <div class="row">
                <div class="col-12 col-sm-12 col-md-8 col-lg-6 offset-lg-3 offset-md-2">
                    <div class="common_heading text-center">
                        <h6>Agriculture</h6>
                        <h3>Fertilizer</h3>
                    </div>
                </div>
            </div>
            <!-- common_heading end -->

            <div class="row">
                @foreach ($all_fertilizer as $data)
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="blog_item mt_30">
                            <div class="blog_item_img">
                                @if ($data->fertilizer_product_image != '')
                                    <img src="{{ asset('uploads/fertilizers/' . $data->fertilizer_product_image) }}"
                                        class="img-fluid" />
                                @else
                                    <img src="{{ asset('contents/admin/images/Smart Krishi-logo.png') }}"
                                        class="img-fluid" />
                                @endif

                            </div>
                            <div class="blog_item_cont">
                                <small>{{ $data->fertilizer_post_date }}</small>
                                <h4>{{ $data->fertilizer_product_name }}</h4>
                                <p>Product Details:- {{ $data->fertilizer_product_Details }}</p>
                                <h6>Price :- {{ $data->fertilizer_product_price }}Taka</h6>
                                <a href="{{ url('dashboards/fertilizer/order') }}">Order Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="col-12 col-sm-12">
                <div class="blog_extra_btn text-center">
                    <a href="#" class="btn_com btn">VIEW ALL Product</a>
                </div>
            </div>
        </div>
        </div>
    </section>
    <!-- blog_part end -->
@endsection
