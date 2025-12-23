@extends('admin.layouts.admin')
@section('content')
    <div class="container-fluid p-4" style="background-color: #f8f9fa;">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Vendor Product</h2>
        </header>

        <div class="row g-4 mb-5">


            <div class="col-md-4">
                <div class="card p-3 custom-progress-card custom-card-1 ">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <a href="{{ url('dashboard/machinery') }}" class="btn fw-bold">
                                <h3> Machinery </h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 custom-progress-card custom-card-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <a href="{{ url('dashboard/fertilizer') }}" class="btn fw-bold">
                                <h3> Fertilizer </h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 custom-progress-card custom-card-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <a href="{{ url('dashboard/seed') }}" class="btn fw-bold">
                                <h3> Seed </h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
