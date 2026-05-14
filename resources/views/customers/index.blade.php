@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customer Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add Customer
    </a>

</div>

<div class="stat-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($customers as $i => $customer)

                <tr>

                    <td>{{ $customers->firstItem() + $i }}</td>

                    <td class="fw-semibold">
                        {{ $customer->name }}
                    </td>

                    <td>
                        {{ $customer->phone ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $customer->email ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $customer->location ?? 'N/A' }}
                    </td>

                    <td>
                        <span class="badge bg-{{ $customer->is_active ? 'success' : 'secondary' }}">
                            {{ $customer->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex gap-1">

                            <a href="{{ route('customers.show', $customer) }}"
                               class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('customers.edit', $customer) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('customers.destroy', $customer) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this customer?')">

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
                        No customers found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $customers->links() }}
    </div>

</div>

@endsection