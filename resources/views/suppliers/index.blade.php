@extends('layouts.app')

@section('title', 'Suppliers')
@section('page-title', 'Supplier Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add Supplier
    </a>

</div>

<div class="stat-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Supplier</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($suppliers as $i => $supplier)

                <tr>

                    <td>
                        {{ $suppliers->firstItem() + $i }}
                    </td>

                    <td class="fw-semibold">
                        {{ $supplier->name }}
                    </td>

                    <td>
                        {{ $supplier->phone ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $supplier->email ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $supplier->location ?? 'N/A' }}
                    </td>

                    <td>
                        <span class="badge bg-{{ $supplier->is_active ? 'success' : 'secondary' }}">
                            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>

                        <div class="d-flex gap-1">

                            {{-- EDIT --}}
                            <a href="{{ route('suppliers.edit', $supplier) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- DELETE --}}
                            <form action="{{ route('suppliers.destroy', $supplier) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this supplier?')">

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
                        No suppliers found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $suppliers->links() }}
    </div>

</div>

@endsection