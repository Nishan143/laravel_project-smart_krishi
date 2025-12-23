@extends('website.layouts.website')
@section('content')
    <!-- conform-massage start -->
    <div class="container py-5">
        @foreach ($all_fertilizer as $data)
            <h2 class="mb-4">💳 Payment</h2>
            <form>
                <div class="mb-3">
                    <label>Card Number</label>
                    <input type="text" class="form-control" placeholder="XXXX XXXX XXXX XXXX" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Expiry Date</label>
                        <input type="text" class="form-control" placeholder="MM/YY" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>CVV</label>
                        <input type="text" class="form-control" placeholder="123" required>
                    </div>
                </div>
            </form>

            <div class="d-flex justify-content-between">
                <a href="{{ url('dashboards/fertilizer/confirm') }}" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-success"> <a href="{{ url('dashboards/fertilizer/message') }}">Pay
                        Now</a></button>
            </div>
        @endforeach
    </div>
    <!--conform-massage end -->
@endsection
