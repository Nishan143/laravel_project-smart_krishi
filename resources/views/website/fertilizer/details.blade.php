@extends('website.layouts.website')
@section('content')
    <!-- Order-details start -->

    <div class="container py-5">
        @foreach ($all_fertilizer as $data)
            <h2 class="mb-4">📦 Order Details</h2>
            <form>
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Address</label>
                    <input type="text" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Phone</label>
                    <input type="tel" class="form-control" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ url('dashboards/fertilizer/order') }}" class="btn btn-secondary">Back to Cart</a>
                    <a href="{{ url('dashboards/fertilizer/confirm') }}" class="btn btn-primary">Confirm Order</a>
                </div>
            </form>
        @endforeach
    </div>>
    <!--Order-details end -->
@endsection
