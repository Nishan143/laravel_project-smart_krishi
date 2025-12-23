@extends('website.layouts.website')
@section('content')
    <!-- conform-massage start -->
    <div class="container text-center py-5">
        @foreach ($all_fertilizer as $data)
            <h2 class="text-success">🎉 Order Confirmed!</h2>
            <p class="mt-3">Thank you! We've received your order. You'll get a confirmation SMS soon.</p>
            <a href="{{ url('dashboards') }}" class="btn btn-primary mt-4">Back to Home</a>
        @endforeach
    </div>


    <!--conform-massage end -->
@endsection
