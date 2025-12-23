@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-8 card_title_part">
                            <i class="fab fa-gg-circle"></i>All Fermar Post Information
                        </div>
                        <div class="col-md-4 card_button_part">
                            <a href="{{ url('dashboard/farmer/add') }}" class="btn btn-sm btn-dark"><i
                                    class="fas fa-plus-circle"></i>Add
                                Post</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover custom_table">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Photo</th>
                                <th>Product Name</th>
                                <th>Product Details</th>
                                <th>price</th>
                                <th>phone Number</th>
                                <th>Date & Time</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($all_farmer as $data)
                                <tr>
                                    <td>
                                        @if ($data->farmer_product_image != '')
                                            <img src="{{ asset('uploads/farmers/' . $data->farmer_product_image) }}"
                                                height="50" />
                                        @else
                                            <img src="{{ asset('contents/admin/images/Smart Krishi-logo.png') }}"
                                                height="50" />
                                        @endif
                                    </td>
                                    <td>{{ $data->farmer_product_name }}</td>
                                    <td>{{ $data->farmer_product_Details }}</td>
                                    <td>{{ $data->farmer_product_price }}</td>
                                    <td>{{ $data->farmer_phone_number }}</td>
                                    <td>{{ $data->farmer_post_date }}</td>
                                    <td>
                                        <div class="btn-group btn_group_manage" role="group">
                                            <button type="button" class="btn btn-sm btn-dark dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">Manage</button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item"
                                                        href="{{ url('dashboard/farmer/view') }}">View</a>
                                                </li>
                                                <li><a class="dropdown-item"
                                                        href="{{ url('dashboard/farmer/edit') }}">Edit</a>
                                                </li>
                                                <li><a class="dropdown-item" href="#">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                            @endforeach
                        </tbody>
                    </table>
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
