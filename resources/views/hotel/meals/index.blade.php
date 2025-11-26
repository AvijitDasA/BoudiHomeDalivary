@extends('hotel.layouts.app')

@section('title', 'Hotel Meals')

@section('content')
<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            🍽 Hotel Meals
        </h2>

        <a href="{{ route('meals.create', $hotel) }}" class="btn btn-success">
            <i class="fa fa-plus"></i> Add New Meal
        </a>
    </div>

    <!-- Meals Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Meal List</strong>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Name</th>
                        <th>Price/Meal</th>
                        <th>Meal Time</th>
                        <th>Food Type</th>
                        <th>Status</th>
                        <th width="150px">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($meals as $meal)
                    <tr>
                        <td class="align-middle">{{ $meal->name }}</td>
                        <td class="align-middle text-success fw-bold"> ₹{{ number_format($meal->price_per_meal, 2) }} </td>
                        <td class="align-middle">

                                {{ ucfirst($meal->meal_time) }}

                        </td>

                        <td class="align-middle">

                                {{ ucfirst($meal->food_type) }}

                        </td>

                        <td class="align-middle">
                            @if($meal->active)
                                Active
                            @else
                                Inactive
                            @endif
                        </td>

                        <td class="align-middle">

                            <!-- Edit Button -->
                            <a href="{{ route('meals.edit', [$hotel, $meal->id]) }}"
                               class="btn btn-sm btn-warning me-1">
                                <i class="fa fa-edit"></i>
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('meals.destroy', [$hotel, $meal->id]) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this meal?')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i>No meals added yet.</i>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
