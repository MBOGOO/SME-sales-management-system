@extends('layouts.app')

@section('title', 'Offers / Promotions')

@section('page-title', 'Offers / Promotions')

@section('content')

<div class="row">

    <!-- LEFT: OFFERS LIST -->
    <div class="col-md-8">

        <div class="card stat-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-megaphone me-2"></i> Active Offers
                </h6>

                <a href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> New Offer
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Offer Name</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Example static row (replace with DB data later) --}}
                        <tr>
                            <td>Weekend Promo</td>
                            <td>Percentage</td>
                            <td>10%</td>
                            <td>2026-05-01</td>
                            <td>2026-05-31</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- RIGHT: INFO PANEL -->
    <div class="col-md-4">

        <div class="card stat-card">

            <h6 class="fw-semibold">
                <i class="bi bi-lightbulb me-2"></i> Offer Rules
            </h6>

            <hr>

            <ul class="small text-muted ps-3">
                <li>Offers override standard product price rules</li>
                <li>Can be time-based (start/end date)</li>
                <li>Can apply to products or categories</li>
                <li>Only one active offer per product is recommended</li>
            </ul>

        </div>

        <div class="card stat-card mt-3">

            <h6 class="fw-semibold">
                <i class="bi bi-info-circle me-2"></i> System Logic
            </h6>

            <hr>

            <p class="small text-muted">
                Pricing priority:
            </p>

            <ol class="small text-muted">
                <li>Offers (highest priority)</li>
                <li>Product discounts</li>
                <li>Customer group pricing</li>
                <li>Base product price</li>
            </ol>

        </div>

    </div>

</div>

@endsection