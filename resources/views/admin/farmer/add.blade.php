@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-md-12 ">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form method="post" action="{{ url('dashboard/farmer/submit') }}" enctype="multipart/form-data">

                @csrf
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8 card_title_part">
                                <i class="fab fa-gg-circle"></i>Fermar Post
                            </div>
                            <div class="col-md-4 card_button_part">
                                <a href="{{ url('dashboard/farmer') }}" class="btn btn-sm btn-dark"><i
                                        class="fas fa-th"></i>All Post</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Product Photo:</label>
                            <div class="col-sm-4">
                                <input type="file" class="form-control form_control" id="" name="pic">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Product Name<span
                                    class="req_star">*</span>:</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form_control" id="" name="name">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Product Details:</label>
                            <div class="col-sm-7">
                                <input type="textarea" class="form-control form_control" id="" name="details">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Price<span
                                    class="req_star">*</span>:</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form_control" id="" name="price">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Phone Number<span
                                    class="req_star">*</span>:</label>
                            <div class="col-sm-7">
                                <input type="phone" class="form-control form_control" id="" name="phone">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label col_form_label">Date & Time<span
                                    class="req_star">*</span>:</label>
                            <div class="col-sm-7">
                                <input type="date" class="form-control form_control" id="" name="datetime">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-sm btn-dark">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
