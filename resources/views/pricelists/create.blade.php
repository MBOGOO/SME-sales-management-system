@extends('layouts.app')

@section('title', 'Add Pricelist')
@section('page-title', 'Add Pricelist')

@section('content')

<div class="stat-card">

<form method="POST" action="{{ route('pricelists.store') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control">
            <option value="customer">Customer</option>
            <option value="group">Group</option>
            <option value="foc">FOC</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Discount %</label>
        <input type="number" name="discount" class="form-control">
    </div>

    <button class="btn btn-primary">Save</button>
</form>

</div>

@endsection