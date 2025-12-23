@extends('admin.layouts.admin')
@section('content')
    <div class="container-fluid p-4" style="background-color: #f8f9fa;">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4">Welcome, {{ Auth::User()->name ?? 'Guest' }}</h2>
            </div>
            <div class="d-flex align-items-center">
                <select class="form-select form-select-sm me-2">
                    <option selected>Previous Year</option>
                </select>
            </div>
        </header>

        <div class="row g-4 mb-4">
            <div class="col-6 col-lg-3 col-xl">
                <div class="card p-3 custom-card-1">
                    <p class="text-muted small">Ecommerce Revenue</p>
                    <h3 class="mb-2">245,450BDT</h3>
                    <div class="d-flex align-items-center small">
                        <span class="text-success me-2"><i class="bi bi-arrow-up"></i> 16.9 %</span>
                        <span class="text-muted">(+43.21 %)</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-xl">
                <div class="card p-3 custom-card-2">
                    <p class="text-muted small">New Customers</p>
                    <h3 class="mb-2">684</h3>
                    <div class="d-flex align-items-center small">
                        <span class="text-danger me-2"><i class="bi bi-arrow-down"></i> -8.6 %</span>
                        <span class="text-muted">(-8.6 %)</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-xl">
                <div class="card p-3 custom-card-3">
                    <p class="text-muted small">Repeat Purchase Rate</p>
                    <h3 class="mb-2">75.12 %</h3>
                    <div class="d-flex align-items-center small">
                        <span class="text-success me-2"><i class="bi bi-arrow-up"></i> 26.4 %</span>
                        <span class="text-muted">(-20.11 %)</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-xl">
                <div class="card p-3 custom-card-4">
                    <p class="text-muted small">Average Order Value</p>
                    <h3 class="mb-2">2,412.23</h3>
                    <div class="d-flex align-items-center small">
                        <span class="text-success me-2"><i class="bi bi-arrow-up"></i> 35.2 %</span>
                        <span class="text-muted">(+75%)</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6 col-xl">
                <div class="card p-3 custom-card-5">
                    <p class="text-muted small">Conversion rate</p>
                    <h3 class="mb-2">32.65 %</h3>
                    <div class="d-flex align-items-center small">
                        <span class="text-danger me-2"><i class="bi bi-arrow-down"></i> -12.42 %</span>
                        <span class="text-muted">(-12.42 %)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                {{-- <div class="card p-4 mb-4">
                    <h5 class="card-title mb-3">Summary</h5>
                    <div class="d-flex justify-content-between align-items-center mb-3 small">
                        <div>
                            <span class="me-3"><span class="legend-dot" style="background-color: #007bff;"></span>
                                Order</span>
                            <span class="me-3"><span class="legend-dot" style="background-color: #28a745;"></span> Income
                                Growth</span>
                        </div>
                        <span class="text-muted">Lost 7 days</span>
                    </div>
                    <div class="chart-placeholder" style="height: 300px;">
                    </div>
                </div> --}}

                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Recent Orders</h5>
                        <a href="{{ url('dashboard/order') }}" class="small">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="small text-muted">
                                    <th>Product Image</th>
                                    <th>Product Name</th>
                                    <th>Customer</th>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <img src="{{ asset('contents/admin') }}/images/beefsteak.jpg"
                                            alt="tometo"class="img-fluid me-2"
                                            style="width: 30px; height: 30px; border-radius: 5px;">
                                    </td>
                                    <td>Tometo</td>
                                    <td><a href="#">Mostafiz</a></td>
                                    <td>#8441673</td>
                                    <td>27 Jun 2025</td>
                                    <td><span class="badge text-warning bg-opacity-10"
                                            style="color: orange; background-color: #fff3cd;">Pending</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <img src="{{ asset('contents/admin') }}/images/capsicum .jpg"
                                            alt="tometo"class="img-fluid me-2"
                                            style="width: 30px; height: 30px; border-radius: 5px;">
                                    </td>
                                    <td>Capsicum</td>
                                    <td><a href="#">Rakib</a></td>
                                    <td>#2457841</td>
                                    <td>26 Jun 2025</td>
                                    <td><span class="badge text-danger bg-opacity-10"
                                            style="color: red; background-color: #f8d7da;">Canceled</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <img src="{{ asset('contents/admin') }}/images/power tiller.jpg"
                                            alt="tometo"class="img-fluid me-2"
                                            style="width: 30px; height: 30px; border-radius: 5px;">
                                    </td>
                                    <td>Tracter</td>
                                    <td><a href="#">Porosh</a></td>
                                    <td>#1024784</td>
                                    <td>20 Jun 2025</td>
                                    <td><span class="badge text-success bg-opacity-10"
                                            style="color: green; background-color: #d4edda;">Shipped</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 mb-4">
                    <h5 class="card-title mb-3">Most Selling Products</h5>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('contents/admin') }}/images/power tiller.jpg"
                                alt="tometo"class="img-fluid me-2" style="width: 30px; height: 30px; border-radius: 5px;">
                            <div>
                                <p class="mb-0 fw-bold small">Tracter</p>
                                <span class="text-muted small">2641310</span>
                            </div>
                        </div>
                        <span class="small text-muted">128 Sales</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('contents/admin') }}/images/beefsteak.jpg"
                                alt="tometo"class="img-fluid me-2" style="width: 30px; height: 30px; border-radius: 5px;">
                            <div>
                                <p class="mb-0 fw-bold small">Tometo</p>
                                <span class="text-muted small">1243318</span>
                            </div>
                        </div>
                        <span class="small text-muted">401 Sales</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('contents/admin') }}/images/capsicum .jpg"
                                alt="tometo"class="img-fluid me-2" style="width: 30px; height: 30px; border-radius: 5px;">
                            <div>
                                <p class="mb-0 fw-bold small">Casicum</p>
                                <span class="text-muted small">8641573</span>
                            </div>
                        </div>
                        <span class="small text-muted">1K+ Sales</span>
                    </div>
                </div>

                <div class="card p-4">
                    <h5 class="card-title mb-3">Weekly Top Customers</h5>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center">
                            {{-- <img src="placeholder-avatar1.png" alt="Marks Hoverson" class="rounded-circle me-3"
                                style="width: 40px; height: 40px;"> --}}
                            <div>
                                <p class="mb-0 fw-bold small">Rakib</p>
                                <span class="text-muted small">25 Orders</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center">
                            {{-- <img src="placeholder-avatar2.png" alt="Marks Hoverson" class="rounded-circle me-3"
                                style="width: 40px; height: 40px;"> --}}
                            <div>
                                <p class="mb-0 fw-bold small">Mostafiz</p>
                                <span class="text-muted small">15 Orders</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            {{-- <img src="placeholder-avatar3.png" alt="Jhony Peters" class="rounded-circle me-3"
                                style="width: 40px; height: 40px;"> --}}
                            <div>
                                <p class="mb-0 fw-bold small">Porosh</p>
                                <span class="text-muted small">23 Orders</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
