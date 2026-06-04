@extends('layouts.app')

@section('title', 'Edit Customer Group')

@section('page-title', 'Edit Customer Group')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="stat-card">

            <div class="mb-4">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    Edit Customer Group
                </h5>

                <small class="text-muted">
                    Update customer group information and discounts.
                </small>

            </div>

            <form method="POST"
                  action="{{ route('customer-groups.update', $customerGroup->id) }}">

                @csrf
                @method('PUT')

                <!-- GROUP NAME -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Group Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $customerGroup->name }}"
                           required>

                </div>

                <!-- DESCRIPTION -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea name="description"
                              rows="4"
                              class="form-control">{{ $customerGroup->description }}</textarea>

                </div>

                <!-- DISCOUNT -->
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Default Discount %
                    </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="default_discount"
                           class="form-control"
                           value="{{ $customerGroup->default_discount }}">

                </div>

                <!-- STATUS -->
                <div class="form-check form-switch mb-4">

                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           {{ $customerGroup->is_active ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Active Group
                    </label>

                </div>

                <!-- BUTTONS -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('customer-groups.index') }}"
                       class="btn btn-light">

                        Cancel
                    </a>

                    <button class="btn btn-primary">

                        <i class="bi bi-check-circle me-1"></i>
                        Update Group

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection