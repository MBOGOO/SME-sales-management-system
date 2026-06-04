@extends('layouts.app')

@section('title', 'Edit Pricelist')
@section('page-title', 'Edit Pricelist')

@section('content')

<div class="stat-card">

    <form method="POST" action="{{ route('pricelists.update', $pricelist->id) }}">
        @csrf
        @method('PUT')

        <div class="row">

            <!-- Pricelist Name -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Pricelist Name</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control"
                    value="{{ old('name', $pricelist->name) }}"
                    required
                >
            </div>

            <!-- Type -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>

                <select name="type" class="form-select">
                    <option value="customer" 
                        {{ $pricelist->type == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>

                    <option value="group" 
                        {{ $pricelist->type == 'group' ? 'selected' : '' }}>
                        Group
                    </option>

                    <option value="foc" 
                        {{ $pricelist->type == 'foc' ? 'selected' : '' }}>
                        FOC
                    </option>
                </select>
            </div>

            <!-- Discount -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Discount %</label>

                <input 
                    type="number"
                    step="0.01"
                    name="discount"
                    class="form-control"
                    value="{{ old('discount', $pricelist->discount) }}"
                >
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>

                <textarea 
                    name="description"
                    rows="4"
                    class="form-control"
                >{{ old('description', $pricelist->description) }}</textarea>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('pricelists.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Update Pricelist
            </button>

        </div>

    </form>

</div>

@endsection