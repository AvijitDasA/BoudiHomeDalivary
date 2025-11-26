@extends('hotel.layouts.app')

@section('title', 'Add New Customer')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            🍽 Add New Customer In A Hotel
        </h2>

        <a href="{{ route('customer.index', auth()->user()->id) }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <strong>Assign Meal to Customer</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('customer.meals.store') }}" method="POST">
                @csrf

                <!-- Select Meal -->
                <div class="form-group mb-3">
                    <label class="fw-bold mb-1">Select Meal</label>
                    <select name="meal_id" class="form-control form-select">
                        <option value="">-- choose meal --</option>

                        @forelse($meals as $meal)
                            <option value="{{ $meal->id }}">{{ ucfirst($meal->name) }}</option>
                        @empty
                            <option disabled>No meals available</option>
                        @endforelse
                    </select>
                </div>

                <!-- Select Customer -->
                <div class="form-group mb-4">
                    <label class="fw-bold mb-1">Select Customer</label>
                    <select name="customer_id" class="form-control form-select">
                        <option value="">-- choose user --</option>

                        @forelse($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} {{ $customer->email }}</option>
                        @empty
                            <option disabled>No customers available</option>
                        @endforelse
                    </select>
                </div>

                <!-- Submit Button -->
                <button class="btn btn-success px-4">
                    <i class="fa fa-check"></i> Assign
                </button>

            </form>
        </div>
    </div>
</div>
@endsection
