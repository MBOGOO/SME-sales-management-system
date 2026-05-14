@extends('layouts.app')

@section('title', 'System Settings')

@section('page-title', 'System Settings')

@section('content')

<div class="row">

    <!-- SETTINGS CARD -->
    <div class="col-md-8">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-gear me-2"></i> General Settings
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf

                    <!-- VAT -->
                    <div class="mb-3">
                        <label class="form-label">VAT Percentage (%)</label>
                        <input type="number" name="vat_percent" class="form-control"
                               value="{{ old('vat_percent', $settings->vat_percent ?? 16) }}">
                    </div>

                    <!-- VAT INCLUSIVE -->
                    <div class="mb-3">
                        <label class="form-label">VAT Inclusive Pricing</label>
                        <select name="vat_inclusive" class="form-select">
                            <option value="1" {{ ($settings->vat_inclusive ?? 1) == 1 ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ ($settings->vat_inclusive ?? 1) == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <!-- CURRENCY -->
                    <div class="mb-3">
                        <label class="form-label">Currency</label>
                        <select name="currency" class="form-select">
                            <option value="KES" {{ ($settings->currency ?? 'KES') == 'KES' ? 'selected' : '' }}>KES</option>
                            <option value="USD" {{ ($settings->currency ?? '') == 'USD' ? 'selected' : '' }}>USD</option>
                            <option value="EUR" {{ ($settings->currency ?? '') == 'EUR' ? 'selected' : '' }}>EUR</option>
                        </select>
                    </div>

                    <!-- LOW STOCK ALERT -->
                    <div class="mb-3">
                        <label class="form-label">Default Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" class="form-control"
                               value="{{ old('low_stock_threshold', $settings->low_stock_threshold ?? 10) }}">
                    </div>

                    <button class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Settings
                    </button>

                </form>

            </div>
        </div>

    </div>

    <!-- INFO PANEL -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h6 class="fw-bold">
                    <i class="bi bi-info-circle me-2"></i> System Notes
                </h6>

                <hr>

                <ul class="small text-muted ps-3">
                    <li>VAT settings affect all invoices</li>
                    <li>Changing VAT does not update past sales</li>
                    <li>Price rules are applied during checkout</li>
                    <li>Keep system settings consistent across branches</li>
                </ul>

            </div>
        </div>

    </div>

</div>

@endsection