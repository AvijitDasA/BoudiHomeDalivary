@extends('hotel.layouts.app')

@section('content')

<div class="shadow p-6 rounded max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-5">
        Dashboard
    </h1>

    <div class="calendar-grid">

    </div>

    <div class="mt-4">
        <p>Your role: <strong>{{ Auth::user()->role }}</strong></p>
    </div>
</div>



@endsection
