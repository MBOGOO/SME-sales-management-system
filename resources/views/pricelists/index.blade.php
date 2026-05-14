@extends('layouts.app')

@section('title', 'Price Lists')

@section('page-title', 'Price Lists')

@section('content')

<div class="row">

    <!-- Main Section -->
    <div class="col-md-8">

        <div class="card stat-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h6 class="mb-1 fw-semibold">
                        <i class="bi bi-cash-coin me-2"></i>Price Lists
                    </h6>

                    <small class="text-muted">
                        Manage customer pricing, special rates and group pricing structures.
                    </small>
                </div>

                <a href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> New Price List
                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Customer Group</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="fw-semibold">Retail Standard</td>
                            <td>Retail</td>
                            <td>Default</td>
                            <td>0%</td>
                            <td>Open</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">Wholesale Bulk</td>
                            <td>Wholesale</td>
                            <td>Discount</td>
                            <td>10%</td>
                            <td>31 Dec 2026</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">VIP Gold Pricing</td>
                            <td>VIP</td>
                            <td>Special</td>
                            <td>15%</td>
                            <td>30 Jun 2026</td>
                            <td>
                                <span class="badge bg-warning text-dark">Expiring</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Side Panel -->
    <div class="col-md-4">

        <div class="card stat-card mb-3">

            <h6 class="fw-semibold mb-3">
                <i class="bi bi-bar-chart me-2"></i>Summary
            </h6>

            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Total Price Lists</span>
                <strong>3</strong>
            </div>

            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Active</span>
                <strong>2</strong>
            </div>

            <div class="d-flex justify-content-between py-2">
                <span>Expiring Soon</span>
                <strong>1</strong>
            </div>

        </div>

        <div class="card stat-card">

            <h6 class="fw-semibold mb-3">
                <i class="bi bi-lightbulb me-2"></i>Tips
            </h6>

            <ul class="small text-muted ps-3 mb-0">
                <li>Create separate pricing for Retail & Wholesale.</li>
                <li>Use expiry dates for temporary promotions.</li>
                <li>Combine with offers for campaigns.</li>
                <li>Link lists to customer groups.</li>
            </ul>

        </div>

    </div>

</div>

@endsection