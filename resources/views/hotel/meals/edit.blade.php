@extends('hotel.layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Meal</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('meals.update', [$hotel, $meal->id]) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Meal Name --}}
                <div class="form-group mb-3">
                    <label class="form-label fw-bold">Meal Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $meal->name) }}"
                        class="form-control"
                        placeholder="Enter meal name"
                        required
                    >
                </div>
                {{-- Price Per Meal --}}
                <div class="form-group mb-3">
                    <label class="form-label">Price Per Meal</label>
                    <input
                        type="number"
                        step="0.01"
                        name="price_per_meal"
                        value="{{ old('price_per_meal', $meal->price_per_meal) }}"
                        class="form-control"
                        placeholder="Enter daily price"
                        required
                    >
                </div>

                {{-- Meal Time --}}
                <div class="form-group mb-3">
                    <label class="form-label fw-bold">Meal Time</label>
                    <select name="meal_time" class="form-control">
                        <option value="breakfast" {{ $meal->meal_time == 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                        <option value="lunch" {{ $meal->meal_time == 'lunch' ? 'selected' : '' }}>Lunch</option>
                        <option value="dinner" {{ $meal->meal_time == 'dinner' ? 'selected' : '' }}>Dinner</option>
                    </select>
                </div>

                {{-- Food Type --}}
                <div class="form-group mb-3">
                    <label class="form-label fw-bold">Food Type</label>
                    <select name="food_type" class="form-control">
                        <option value="veg" {{ $meal->food_type == 'veg' ? 'selected' : '' }}>Veg</option>
                        <option value="non-veg" {{ $meal->food_type == 'non-veg' ? 'selected' : '' }}>Non-Veg</option>
                    </select>
                </div>

                {{-- Active Status --}}
                <div class="form-group mb-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="active" class="form-control">
                        <option value="1" {{ $meal->active == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $meal->active == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="text-end">
                    <button class="btn btn-success px-4">Update Meal</button>
                    <a href="{{ route('meals.index', $hotel) }}" class="btn btn-secondary px-4">Back</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
