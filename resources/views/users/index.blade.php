@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add User
    </a>
</div>

<div class="stat-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($users as $i => $user)

                <tr>

                    <td>{{ $i + 1 }}</td>

                    <td class="fw-semibold">
                        {{ $user->name }}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td>
                        <span class="badge bg-primary">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        {{ $user->created_at->format('Y-m-d') }}
                    </td>

                    <td>
                        <div class="d-flex gap-1">

                            <a href="{{ route('users.show', $user) }}"
                               class="btn btn-sm btn-outline-info"
                               title="View">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('users.destroy', $user) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this user?')">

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
                        No users found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection