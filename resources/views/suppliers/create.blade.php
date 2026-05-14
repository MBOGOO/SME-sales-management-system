@extends('layouts.app')

@section('title', 'Add Supplier')
@section('page-title', 'Create Supplier')

@section('content')

<div class="stat-card">

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div class="row">

            <!-- Supplier Name -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Supplier Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Phone -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <!-- Email -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <!-- Location -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control">
            </div>

            <!-- Status -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Supplier
            </button>

        </div>

    </form>

</div>

@endsection