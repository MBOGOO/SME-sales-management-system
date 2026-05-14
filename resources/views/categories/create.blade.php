@extends('layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Create Category')

@section('content')

<div class="stat-card">

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button class="btn btn-primary">
                Save Category
            </button>

        </div>

    </form>

</div>

@endsection