@extends('layouts.app')

@section('content')
<div class="container">

    <h3>User Details</h3>

    <div class="card p-3">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role }}</p>

        <p>
            <strong>Status:</strong>
            @if($user->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </p>
    </div>

</div>
@endsection