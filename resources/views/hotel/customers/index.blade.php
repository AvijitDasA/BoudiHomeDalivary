@extends('hotel.layouts.app')

@section('title', 'Hotel Meals')

@section('content')
<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            🍽 Hotel Meals
        </h2>

        <a href="{{ route('customer.meals.add') }}" class="btn btn-success">
            <i class="fa fa-plus"></i> Add New Customer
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
                        <th>Email</th>
                        <th>Meal name</th>
                        <!-- <th>Food Type</th>
                        <th>Status</th>
                        <th width="150px">Actions</th> -->
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="align-middle">{{ $customer->name ?? ''}}</td>
                        <td class="align-middle text-success fw-bold"> {{$customer->email ?? ''}} </td>
                        <td class="align-middle">

                        {{ $customer->customerMeals?->name ?? '' }}


                        </td>

                            <td class="align-middle">
                            <!-- route('meals.destroy', [$hotel, $meal->id])  -->
                            <!-- Delete Button -->
                            <form action="{{route('customer.destroy', $customer->id) }}"
                                  method="GET"
                                  style="display:inline-block;">
                                @csrf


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
                            <i>No customers added yet.</i>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
