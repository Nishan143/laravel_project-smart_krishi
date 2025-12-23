@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-8 card_title_part">
                            <i class="fab fa-gg-circle"></i>View User Information
                        </div>
                        <div class="col-md-4 card_button_part">
                            <a href="{{ url('dashboard/farmer') }}" class="btn btn-sm btn-dark"><i class="fas fa-th"></i>All
                                User</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <table class="table table-bordered table-striped table-hover custom_view_table">
                                <tr>
                                    <td>Photo</td>
                                    <td>:</td>
                                    <td>
                                        <img class="img200" src="images/avatar.jpg" alt="" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Product Name</td>
                                    <td>:</td>
                                    <td>Apple</td>
                                </tr>
                                <tr>
                                    <td>Product Details</td>
                                    <td>:</td>
                                    <td>With this, you can avoid if it's null and you're going to put in that field the
                                        string None when that value is null.
                                    </td>
                                </tr>
                                <tr>
                                    <td>Price</td>
                                    <td>:</td>
                                    <td>200 taka</td>
                                </tr>
                                <tr>
                                    <td>Phone Number</td>
                                    <td>:</td>
                                    <td>0165433578</td>
                                </tr>
                                <tr>
                                    <td>Date & Time</td>
                                    <td>:</td>
                                    <td>16-11-2025 11.38Pm</td>
                                </tr>

                            </table>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="btn-group" role="group" aria-label="Button group">
                        <button type="button" class="btn btn-sm btn-dark">Print</button>
                        <button type="button" class="btn btn-sm btn-secondary">PDF</button>
                        <button type="button" class="btn btn-sm btn-dark">Excel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
