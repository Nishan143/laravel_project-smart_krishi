@extends('admin.layouts.admin')
@section('content')
    <div class="container-fluid p-4" style="background-color: #f8f9fa;">

        <div class="container-fluid p-4" style="background-color: #f8f9fa;">

            <header class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark">Payment List <span class="text-muted small ms-2"></span></h4>
            </header>

            <div class="card p-4">

                <ul class="nav nav-tabs border-0 mb-4 custom-tabs" role="tablist">
                    <li class="nav-item me-2" role="presentation">
                        <a class="nav-link active fw-bold" id="all-orders-tab" data-bs-toggle="tab" href="#all-orders"
                            role="tab" style="color: #007bff; border-bottom: 2px solid #007bff;">
                            All orders
                        </a>
                    </li>
                    <li class="nav-item me-2" role="presentation">
                        <a class="nav-link text-muted fw-bold" id="completed-tab" data-bs-toggle="tab" href="#completed"
                            role="tab">
                            Completed
                        </a>
                    </li>
                    <li class="nav-item me-2" role="presentation">
                        <a class="nav-link text-muted fw-bold" id="pending-tab" data-bs-toggle="tab" href="#pending"
                            role="tab">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link text-muted fw-bold" id="cancel-tab" data-bs-toggle="tab" href="#cancel"
                            role="tab">
                            Cancel
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="all-orders" role="tabpanel" aria-labelledby="all-orders-tab">

                        <div class="table-responsive">
                            <table class="table align-middle table-hover custom-order-table">
                                <thead class="text-muted small">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Order ID <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Product Image <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Product Name <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Address <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Card Number<i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Delivery Date <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Date <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Price <i class="bi bi-chevron-down ms-1"></i></th>
                                        <th scope="col">Status <i class="bi bi-chevron-down ms-1"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="text-primary fw-bold">#79522135</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('contents/admin') }}/images/beefsteak.jpg"
                                                    alt="tometo"class="img-fluid me-2"
                                                    style="width: 30px; height: 30px; border-radius: 5px;">
                                            </div>
                                        <td>Tometo</td>
                                        </td>
                                        <td class="text-muted small">351 Sherwood Forest Drive</td>
                                        <td class="text-muted small">4536 4467 6546 7654</td>
                                        <td class="text-muted small">20/03/2021</td>
                                        <td class="text-muted small">20/03/2021</td>
                                        <td>375.00</td>
                                        <td><span class="badge custom-badge bg-success-light text-success">Complete</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="text-primary fw-bold">#79522135</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('contents/admin') }}/images/capsicum .jpg"
                                                    alt="tometo"class="img-fluid me-2"
                                                    style="width: 30px; height: 30px; border-radius: 5px;">
                                            </div>
                                        <td>Capsicum</td>
                                        </td>
                                        <td class="text-muted small">6391 Elgin St. Celina</td>
                                        <td class="text-muted small">4536 4467 6546 7654</td>
                                        <td class="text-muted small">20/03/2021</td>
                                        <td class="text-muted small">21/03/2021</td>
                                        <td>275.00</td>
                                        <td><span class="badge custom-badge bg-warning-light text-warning">Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="text-primary fw-bold">#79522135</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('contents/admin') }}/images/power tiller.jpg"
                                                    alt="tometo"class="img-fluid me-2"
                                                    style="width: 30px; height: 30px; border-radius: 5px;">
                                            </div>
                                        </td>
                                        <td>Tracter</td>
                                        <td class="text-muted small">6900 Preston Rd. Inglewood</td>
                                        <td class="text-muted small">4536 4467 6546 7654</td>
                                        <td class="text-muted small">20/03/2021</td>
                                        <td class="text-muted small">01/04/2021</td>
                                        <td>300.00</td>
                                        <td><span class="badge custom-badge bg-danger-light text-danger">Canceled</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td class="text-primary fw-bold">#79522135</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('contents/admin') }}/images/beefsteak.jpg"
                                                    alt="tometo"class="img-fluid me-2"
                                                    style="width: 30px; height: 30px; border-radius: 5px;">
                                            </div>
                                        <td>Tometo</td>
                                        </td>
                                        <td class="text-muted small">3917 W. Gray St. Utica</td>
                                        <td class="text-muted small">4536 4467 6546 7654</td>
                                        <td class="text-muted small">20/03/2021</td>
                                        <td class="text-muted small">10/04/2021</td>
                                        <td>600.00</td>
                                        <td><span class="badge custom-badge bg-danger-light text-danger">Canceled</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-muted small">Showing Top 10 of 100 entries</span>

                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item"><a class="page-link" href="#">6</a></li>
                            <li class="page-item"><a class="page-link" href="#">7</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </section>
@endsection
