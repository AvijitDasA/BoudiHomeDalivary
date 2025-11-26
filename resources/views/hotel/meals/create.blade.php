@extends('hotel.layouts.app')

@section('title', 'Add New Meal')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            🍽 Add New Meal
        </h2>

        <a href="{{ route('meals.index', $hotel) }}" class="btn btn-secondary">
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
            <strong>Meal Details</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('meals.store', $hotel) }}" method="POST">
                @csrf

                <!-- Meal Name -->
                <div class="form-group mb-3">
                    <label class="fw-bold">Meal Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                 {{-- Price Per Meal --}}
                <div class="form-group mb-3">
                    <label class="form-label">Price Per Meal</label>
                    <input
                        type="number"
                        step="0.01"
                        name="price_per_meal"
                        value="{{ old('price_per_meal') }}"
                        class="form-control"
                        placeholder="Enter daily price"
                        required
                    >
                </div>
                <!-- Meal Time -->
                <div class="form-group mb-3">
                    <label class="fw-bold">Meal Time</label>
                    <select name="meal_time" class="form-control" required>
                        <option value="breakfast">Breakfast</option>
                        <option value="lunch">Lunch</option>
                        <option value="dinner">Dinner</option>
                    </select>
                </div>

                <!-- Food Type -->
                <div class="form-group mb-3">
                    <label class="fw-bold">Food Type</label>
                    <select name="food_type" class="form-control" required>
                        <option value="veg">Veg</option>
                        <option value="non-veg">Non-Veg</option>
                        <option value="meat">Meat</option>
                        <option value="fish">Fish</option>
                        <option value="egg">Egg</option>
                    </select>
                </div>

                <!-- Active -->
                <div class="form-group mb-4">
                    <label class="fw-bold">Status</label>
                    <select name="active" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <!-- Submit -->
                <button class="btn btn-success px-4">
                    <i class="fa fa-check"></i> Save Meal
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
