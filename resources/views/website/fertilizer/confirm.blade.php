@extends('website.layouts.website')
@section('content')
    <!-- Order-details start -->

    <div class="container py-5">

        <h2 class="mb-4">✅ Review Your Order</h2>
        @foreach ($all_fertilizer as $data)
            <div class="card p-4">
                <div class="row">

                    <div class="col-md-2">
                        @if ($data->fertilizer_product_image != '')
                            <img
                                src="{{ asset('uploads/fertilizers/' . $data->fertilizer_product_image) }}"class="img-order rounded" />
                        @else
                            <img src="{{ asset('contents/admin/images/Smart Krishi-logo.png') }}" class="img-order rounded" />
                        @endif

                    </div>
                    <div class="col-md-10">
                        <h5>{{ $data->fertilizer_product_name }}</h5>
                        <p><strong>Quantity:</strong> 1</p>
                        <p><strong>Total:</strong> {{ $data->fertilizer_product_price }}</p>
                        <p><strong>Shipping To:</strong> John Doe, 123 Street, Dhaka</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ url('dashboards/fertilizer/details') }}" class="btn btn-secondary">Back</a>
        <a href="{{ url('dashboards/fertilizer/payment') }}" class="btn btn-success">Go to Payment</a>
    </div>
    </div>
    <!--Order-details end -->
@endsection
