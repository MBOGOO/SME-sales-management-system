@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-title', 'User Audit Logs')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Audit Logs</h5>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" class="row g-2 mb-3">

                <div class="col-md-4">
                    <select name="user_id" class="form-select">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="text"
                           name="action"
                           class="form-control"
                           placeholder="Search action..."
                           value="{{ request('action') }}">
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>

            </form>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->id }}</td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No audit logs found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>

        </div>
    </div>

</div>
@endsection