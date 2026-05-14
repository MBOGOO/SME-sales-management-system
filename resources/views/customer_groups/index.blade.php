@extends('layouts.app')

@section('title', 'Customer Groups')

@section('page-title', 'Customer Groups')

@section('content')

<div class="row">

    <!-- LEFT SECTION -->
    <div class="col-lg-8">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-1 fw-bold">
                        <i class="bi bi-diagram-3 me-2 text-primary"></i>
                        Customer Groups
                    </h5>
                    <small class="text-muted">
                        Manage pricing groups, customer segments and discount tiers.
                    </small>
                </div>

                <a href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    New Group
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Group Name</th>
                            <th>Description</th>
                            <th>Customers</th>
                            <th>Default Discount</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="fw-semibold">Retail</td>
                            <td>Walk-in and normal retail customers</td>
                            <td>124</td>
                            <td>0%</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">Wholesale</td>
                            <td>Bulk buyers and distributors</td>
                            <td>38</td>
                            <td>10%</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">VIP</td>
                            <td>Priority customers with loyalty benefits</td>
                            <td>12</td>
                            <td>15%</td>
                            <td>
                                <span class="badge bg-warning text-dark">Paused</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil-square"></i>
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

    <!-- RIGHT SECTION -->
    <div class="col-lg-4">

        <div class="stat-card mb-4">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                Summary
            </h6>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>Total Groups</span>
                <strong>3</strong>
            </div>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>Active Groups</span>
                <strong>2</strong>
            </div>

            <div class="d-flex justify-content-between py-2">
                <span>Total Customers</span>
                <strong>174</strong>
            </div>

        </div>

        <div class="stat-card">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-lightbulb me-2 text-warning"></i>
                Pricing Strategy Tips
            </h6>

            <ul class="small text-muted ps-3 mb-0">
                <li>Create Wholesale groups for bulk discounts.</li>
                <li>Use VIP groups for loyalty pricing.</li>
                <li>Assign group-based price lists automatically.</li>
                <li>Combine with offers for promotions.</li>
            </ul>

        </div>

    </div>

</div>

@endsection