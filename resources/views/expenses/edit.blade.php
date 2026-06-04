@extends('layouts.app')

@section('title', 'Expenses')
@section('page-title', 'Expenses List')

@section('content')

<!-- SUMMARY CARD -->
<div class="row mb-3">

    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total This Month</h6>
            <h3 class="text-danger">
                KES {{ number_format($totalMonth ?? 0, 2) }}
            </h3>
        </div>
    </div>

</div>

<!-- FILTERS -->
<div class="stat-card mb-3">

    <form method="GET" class="row g-2">

        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="month" name="month" class="form-control"
                   value="{{ request('month') }}">
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>

    </form>

</div>

<!-- TABLE -->
<div class="stat-card">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Expense Records</h5>

        <a href="{{ route('expenses.create') }}" class="btn btn-success btn-sm">
            + Add Expense
        </a>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($expenses as $expense)

                <tr>
                    <td>{{ $expense->id }}</td>

                    <td>
                        <strong>{{ $expense->title }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ Str::limit($expense->description, 40) }}
                        </small>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $expense->category->name ?? 'N/A' }}
                        </span>
                    </td>

                    <td class="text-danger fw-bold">
                        KES {{ number_format($expense->amount, 2) }}
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($expense->payment_method) }}
                        </span>
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                    </td>

                    <td class="d-flex gap-2">

                        <a href="{{ route('expenses.edit', $expense->id) }}"
                           class="btn btn-sm btn-primary">
                            Edit
                        </a>

                        <form action="{{ route('expenses.destroy', $expense->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this expense?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No expenses recorded yet
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $expenses->links() }}
    </div>

</div>

@endsection