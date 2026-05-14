@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Supplier</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Supplier Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $supplier->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $supplier->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $supplier->phone) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $supplier->location) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $supplier->description) }}</textarea>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button class="btn btn-success">
                        Update Supplier
                    </button>

                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection