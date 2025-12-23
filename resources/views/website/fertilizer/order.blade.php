@extends('website.layouts.website')
@section('content')
    <!-- add-to-card start -->
    <div class="container py-5">
        <div class="row">
            @foreach ($all_fertilizer as $data)
                <div class="col-md-6">
                    @if ($data->fertilizer_product_image != '')
                        <img src="{{ asset('uploads/fertilizers/' . $data->fertilizer_product_image) }}" class="img-fluid" />
                    @else
                        <img src="{{ asset('contents/admin/images/Smart Krishi-logo.png') }}" class="img-fluid" />
                    @endif
                </div>
                <div class="col-md-6">
                    <h2>{{ $data->fertilizer_product_name }}</h2>
                    <p class="text-muted">Price :-{{ $data->fertilizer_product_price }}</p>
                    <p>Product description goes here. It's a great item!</p>

                    <form>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" value="1" min="1">
                        </div>
                        <button type="submit" class="btn btn-primary"><a
                                href="{{ url('dashboards/fertilizer/details') }}">Add to
                                Cart</a></button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    <!-- add-to-card end -->
@endsection
