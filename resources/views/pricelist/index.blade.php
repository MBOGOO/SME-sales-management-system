@extends('layouts.app')

@section('title', 'Pricelists')
@section('page-title', 'Pricelists')

@section('content')

<div class="stat-card">

    <div class="d-flex justify-content-between mb-3">
        <h5>Pricelists</h5>

        <a href="{{ route('pricelists.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Add Pricelist
        </a>
    </div>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Discount</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pricelists as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ $p->discount }}%</td>
                <td>
                    <a href="{{ route('pricelists.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('pricelists.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection