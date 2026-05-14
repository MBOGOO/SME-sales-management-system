@extends('layouts.app')

@section('title', 'Product Discounts')

@section('page-title', 'Product Discounts')

@section('content')

<div class="row">

    <!-- Main -->
    <div class="col-md-8">

        <div class="card stat-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h6 class="fw-semibold mb-1">
                        <i class="bi bi-percent me-2"></i>Product Discounts
                    </h6>
                    <small class="text-muted">
                        Manage product-specific discounts and pricing overrides.
                    </small>
                </div>

                <a href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> New Discount
                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="fw-semibold">Sugar 1kg</td>
                            <td>Percentage</td>
                            <td>5%</td>
                            <td>01 May 2026</td>
                            <td>31 May 2026</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">Cooking Oil 2L</td>
                            <td>Fixed</td>
                            <td>KES 100</td>
                            <td>01 May 2026</td>
                            <td>15 May 2026</td>
                            <td><span class="badge bg-warning text-dark">Expiring</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Side -->
    <div class="col-md-4">

        <div class="card stat-card mb-3">

            <h6 class="fw-semibold mb-3">
                <i class="bi bi-bar-chart me-2"></i>Summary
            </h6>

            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Total Discounts</span>
                <strong>2</strong>
            </div>

            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Active</span>
                <strong>1</strong>
            </div>

            <div class="d-flex justify-content-between py-2">
                <span>Expiring</span>
                <strong>1</strong>
            </div>

        </div>

        <div class="card stat-card">

            <h6 class="fw-semibold mb-3">
                <i class="bi bi-lightbulb me-2"></i>Tips
            </h6>

            <ul class="small text-muted ps-3 mb-0">
                <li>Use % discounts for general pricing.</li>
                <li>Use fixed discounts for promotions.</li>
                <li>Set expiry dates to avoid manual cleanup.</li>
                <li>Combine with offers for campaigns.</li>
            </ul>

        </div>

    </div>

</div>

@endsection