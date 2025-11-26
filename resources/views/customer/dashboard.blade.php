@extends('layouts.app')

@section('content')
<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        grid-gap: 10px;
    }

    .calendar-box {
        background: #e6f2ff; /* Light Blue */
        border: 2px solid #4CAF50; /* Green border */
        border-radius: 10px;
        padding: 10px;
        min-height: 120px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
      .future-meal {
        background: #fff7d6 !important;
        border-color: #ff9800 !important;
    }

    .day-number {
        font-weight: bold;
        border-bottom: 1px solid #4CAF50;
        margin-bottom: 6px;
        padding-bottom: 3px;
        color: #004085;
    }

    .label {
        font-weight: bold;
        color: #007bff;
    }

    .value {
        margin-left: 4px;
        display: inline-block;
    }

    /* Rounded sliders */
    .slider.round {
    border-radius: 34px;
    }

    .slider.round:before {
    border-radius: 50%;
    }

    input:checked + .slider {
    background-color: #2196F3;
    }

    input:focus + .slider {
    box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
    }
    .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}
/* Modal Box Shadow and Border */
.meal-modal .modal-content {
    border-radius: 12px;
    border: 1px solid #dddddd;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
}

/* Header Styling */
.meal-modal .modal-header {
    border-bottom: none;
    padding-top: 20px;
    padding-bottom: 20px;
}

/* Footer Styling */
.meal-modal .modal-footer {
    border-top: none;
    padding-top: 15px;
    padding-bottom: 15px;
}

/* Form Label */
.meal-modal .label {
    font-weight: 600;
    font-size: 15px;
}

/* Toggle Switch Styling */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}
.switch input { display: none; }
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 24px;
}
.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: #007bff;
}
input:checked + .slider:before {
  transform: translateX(26px);
}

/* Select Dropdown */
.meal-modal select {
    width: 100%;
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #dddddd;
}

</style>

<div class="shadow p-6 rounded max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-5">
        Dashboard
    </h1>
    <h3>Hotel Name - {{ optional($hotel)->name }}</h3>
    <div>
        <a href="{{ route('invoice',['start'=>$start,'end'=>$end]) }}">Download Invoice</a>
     </div>
    <div class="calendar-grid">
        @foreach($days as $day=>$meals )

             @if($nowday >= $day)
                <div class="calendar-box">
                    <div class="day-number">
                        {{ $day }}
                    </div>
                     @php
                        $dayMeals='ON';

                        $nightMealsName=$dayMealsName = optional(Auth()->user()->customerMeals)->name;


                        if(isset($meals->day_off)){
                            $dayMeals=$meals->day_off ?'ON':'OFF';
                            $dayMealsName = $meals->day_off
                                ? ($meals->dayMeal?->name ?? 'N/A')
                                : 'OFF';

                        }
                        $nightMeals='ON';
                        if(isset($meals->night_off)){
                            $nightMeals=$meals->night_off ?'ON':'OFF';
                            $nightMealsName= $meals->night_off
                            ? ($meals->nightMeal?->name ?? 'N/A')
                            : 'OFF';

                        }
                    @endphp
                    <div style="margin-bottom: 8px;">
                        <span class="label">Day:</span>
                        <span class="value">{{ $dayMealsName }}</span>
                    </div>

                    <div>
                        <span class="label">Night:</span>
                        <span class="value">{{ $nightMealsName}}</span>
                    </div>
                    <div class="text-center">
                        <button onclick="openMealModal('{{ $day }}', '{{ $dayMeals }}', '{{ $nightMeals }}',{{ json_encode($hotel->meals ?? []) }})" class="btn btn-primary">
                            Edit
                        </button>

                    </div>
                </div>

            @else
                <div class="calendar-box future-meal">
                    <div class="day-number">
                        {{ $day }}
                    </div>

                    <div style="margin-bottom: 8px;">
                        <span class="label">Day:</span>
                        <span class="value">{{ $meals['day'] ?? '---' }}</span>
                        <label class="switch">
                            <!-- <input name="mealsOffOn"  type="checkbox" checked> -->
                             @php
                                $checked='checked';
                                if(isset($meals->day_off)){
                                    $checked=$meals->day_off ?'checked':'';
                                }
                             @endphp
                            <input
                                type="checkbox"
                                class="meal-toggle"
                                data-date="{{ $day }}"
                                data-type="day"
                                {{ $checked }}
                            >
                            <span class="slider round"></span>
                        </label>
                    </div>

                    <div>
                        <span class="label">Night:</span>
                        <span class="value">{{ $meals['night'] ?? '---' }}</span>
                        @php


                            $checkednight='checked';
                            if(isset($meals->night_off)){
                                $checkednight=$meals->night_off ?'checked':'';
                            }
                        @endphp
                        <label class="switch">
                            <input
                                type="checkbox"
                                class="meal-toggle"
                                data-date="{{ $day }}"
                                data-type="night"
                                {{$checkednight}}
                            >
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <div class="mt-4">
        <p>Your role: <strong>{{ Auth::user()->role }}</strong></p>
    </div>
</div>

<script>
$(document).on('change', '.meal-toggle', function() {

    let status = $(this).is(':checked') ? 1 : 0;
    let date   = $(this).data('date');
    let type   = $(this).data('type');
    //   alert(date);
    $.ajax({
        url: "{{ route('meal.toggle') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            meal_date: date,
            meal_type: type,
            status: status
        },
        success: function(response) {
            console.log("Meal updated", response);
        }
    });


});
function openMealModal(day, dayMeals, nightMeals,meals) {
    $('#modalDay').val(day);

    // Update Day checkbox
    if (dayMeals == "ON") {
        $('input[name="daymeal"]').prop('checked', true);
    } else {
        $('input[name="daymeal"]').prop('checked', false);
    }

    // Update Night checkbox
    if (nightMeals == "ON") {
        $('input[name="nightmeal"]').prop('checked', true);
    } else {
        $('input[name="nightmeal"]').prop('checked', false);
    }
  $('.modal-title').text('Meal Edit – ' + day);
    // Show modal
    $('#mealModal').modal('show');
}

</script>

@endsection
@section('modals_title', 'Meal Edit')
@section('modals_action', route('meal.change'))
@section('modals_body')

<input type="hidden" name="meal_date" id="modalDay">

<div style="margin-bottom: 12px;">
    <span class="label">Day:</span>
    <label class="switch">
      <input name="daymeal" type="checkbox" checked>
      <span class="slider round"></span>
    </label>
</div>

<div class="form-group">
    <span class="label">Day Meal Type:</span>
    <select name="day_meal_id">
        @forelse(optional($hotel)->meals ?? [] as $meal)
            <option value="{{ $meal->id }}">{{ $meal->name }}</option>
        @empty
            <option value="">No meals available</option>
        @endforelse
    </select>
</div>

<div style="margin-top: 20px; margin-bottom: 12px;">
    <span class="label">Night:</span>
    <label class="switch">
      <input name="nightmeal" type="checkbox" checked>
      <span class="slider round"></span>
    </label>
</div>

<div class="form-group">
    <span class="label">Night Meal Type:</span>
    <select name="night_meal_id">
        @forelse(optional($hotel)->meals ?? [] as $meal)
            <option value="{{ $meal->id }}">{{ $meal->name }}</option>
        @empty
            <option value="">No meals available</option>
        @endforelse
    </select>
</div>

@endsection

