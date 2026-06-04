@extends('layouts.app')

@section('title', 'Customer Groups')

@section('page-title', 'Customer Groups')

@section('content')

<div class="row">

    <!-- LEFT SECTION -->
    <div class="col-lg-8">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-1 fw-bold">
                        <i class="bi bi-diagram-3 me-2 text-primary"></i>
                        Customer Groups
                    </h5>

                    <small class="text-muted">
                        Manage pricing groups, customer segments and discount tiers.
                    </small>
                </div>

                <a href="{{ route('customer-groups.create') }}"
                   class="btn btn-primary btn-sm">

                    <i class="bi bi-plus-circle me-1"></i>
                    New Group
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Group Name</th>
                            <th>Description</th>
                            <th>Discount</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($groups as $group)

                        <tr>

                            <td class="fw-semibold">
                                {{ $group->name }}
                            </td>

                            <td>
                                {{ $group->description ?? '-' }}
                            </td>

                            <td>
                                {{ number_format($group->default_discount, 2) }}%
                            </td>

                            <td>
                                @if($group->is_active)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">

                                <a href="{{ route('customer-groups.edit', $group->id) }}"
                                   class="btn btn-sm btn-light">

                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('customer-groups.destroy', $group->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-light text-danger"
                                            onclick="return confirm('Delete this group?')">

                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                No customer groups found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- RIGHT SECTION -->
    <div class="col-lg-4">

        <div class="stat-card mb-4">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                Summary
            </h6>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>Total Groups</span>
                <strong>{{ $groups->count() }}</strong>
            </div>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>Active Groups</span>
                <strong>
                    {{ $groups->where('is_active', true)->count() }}
                </strong>
            </div>

            <div class="d-flex justify-content-between py-2">
                <span>Inactive Groups</span>
                <strong>
                    {{ $groups->where('is_active', false)->count() }}
                </strong>
            </div>

        </div>

        <div class="stat-card">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-lightbulb me-2 text-warning"></i>
                Pricing Strategy Tips
            </h6>

            <ul class="small text-muted ps-3 mb-0">
                <li>Create Wholesale groups for bulk discounts.</li>
                <li>Use VIP groups for loyalty pricing.</li>
                <li>Assign group-based price lists automatically.</li>
                <li>Combine with offers for promotions.</li>
            </ul>

        </div>

    </div>

</div>

@endsection