@extends('layouts.app')

@section('title', 'Expenses')
@section('page-title', 'Expense Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add Expense
    </a>

</div>

<div class="stat-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($expenses as $i => $expense)

                <tr>

                    <td>{{ $expenses->firstItem() + $i }}</td>

                    <td class="fw-semibold">
                        {{ $expense->title }}
                    </td>

                    <td>
                        {{ $expense->category->name ?? 'N/A' }}
                    </td>

                    <td class="text-danger fw-semibold">
                        KES {{ number_format($expense->amount, 2) }}
                    </td>

                    <td>
                        {{ $expense->expense_date ?? $expense->created_at->format('d M Y') }}
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($expense->status ?? 'recorded') }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex gap-1">

                            <a href="{{ route('expenses.edit', $expense) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('expenses.destroy', $expense) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this expense?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        No expenses found.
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