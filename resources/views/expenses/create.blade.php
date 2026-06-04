@extends('layouts.app')

@section('title', 'Add Expense')
@section('page-title', 'Create Expense')

@section('content')

<div class="stat-card">

   <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">

        <!-- Title -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Expense Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <!-- Category -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Category</label>
            <select name="expense_category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Amount -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <!-- Date -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="expense_date" class="form-control" required>
        </div>

        <!-- Payment Method (MISSING BEFORE - THIS WAS BREAKING EVERYTHING) -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="mpesa">M-Pesa</option>
                <option value="card">Card</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
        </div>

        <!-- Description -->
        <div class="col-md-12 mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <!-- Receipt -->
        {{-- <div class="col-md-6 mb-3">
            <label class="form-label">Receipt</label>
            <input type="file" name="receipt_image" class="form-control">
        </div> --}}

    </div>

    <button type="submit" class="btn btn-primary">
        Save Expense
    </button>
</form>

</div>

@endsection