@extends('layouts.app')

@section('title', 'Add Expense')
@section('page-title', 'Create Expense')

@section('content')

<div class="stat-card">

    <form action="{{ route('expenses.store') }}" method="POST">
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
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Amount -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Amount (KES)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>

            <!-- Date -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Expense Date</label>
                <input type="date" name="expense_date" class="form-control">
            </div>

            <!-- Notes -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Expense
            </button>

        </div>

    </form>

</div>

@endsection