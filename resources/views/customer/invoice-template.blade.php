<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->id ?? '' }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
        }

        .invoice-box {
            width: 100%;
            padding: 20px;
        }

        h2 {
            margin: 0;
            padding-bottom: 8px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        h3 {
            font-size: 16px;
            margin-top: 25px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            margin-bottom: 10px;
        }

        table tr th {
            background: #e8e8e8;
            padding: 8px;
            font-weight: bold;
            border: 1px solid #000;
            font-size: 13px;
        }

        table tr td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 13px;
        }

        .no-border td {
            border: none;
            padding: 4px 0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .mt-3 {
            margin-top: 18px;
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            text-align: center;
            color: #555;
        }
</style>


</head>
<body>

<div class="invoice-box">

    <!-- Header -->
    <h2>INVOICE</h2>

    <!-- Hotel Details -->
    <table>
        <tr>
            <td width="50%">
                <strong>Hotel:</strong> {{$hotel->name ?? ''}} <br>
                <strong>Address:</strong> hotel->address
            </td>
            <td width="50%">
                <strong>Invoice No:</strong> invoice->id <br>
                <strong>Date:</strong> {{ date('d-m-Y') }}
            </td>
        </tr>
    </table>

    <!-- Customer Details -->
    <table class="mt-3">
        <tr>
            <td width="50%">
                <strong>Customer Name:</strong> {{auth()->user()->name}} <br>
                <strong>Address:</strong> customer->address
            </td>
        </tr>
    </table>

    <!-- Meal Details -->
    <h3 class="mt-3">Meal Details</h3>
    <table>
        <tr>
            <th>Date</th>
            <th>Day Meal</th>
            <th>Day Meal Amount (₹)</th>
            <th>Night Meal</th>
            <th>Day Meal Amount (₹)</th>
            <th>Amount (₹)</th>
        </tr>
        @php
        $total=0;
        @endphp

        @foreach($datas as $date=> $data)

            <tr>
                <td>{{$date ?? ''}}</td>
                <td>
                     {{$data['day_meal_name'] ?? 'N/A'}}
                </td>
                <td>
                     {{$data['day_meal_prise'] ?? 'N/A'}}
                </td>
                <td>
                    {{ $data['night_meal_name'] ?? 'N/A'}}
                </td>
                <td>
                    {{$data['night_meal_prise']}}
                </td>
                <td class="text-right">
                        @php
                            $subtotal=(float)($data['day_meal_prise'] ?? 0) + (float)($data['night_meal_prise'] ?? 0);
                            $total+=$subtotal;

                        @endphp
                      {{ $subtotal }}

                </td>
            </tr>

@endforeach
        <tr>
            <th colspan="5" class="text-right">TOTAL</th>
            <th class="text-right">₹  {{$total}}</th>
        </tr>
    </table>

    <!-- Footer -->
    <p style="margin-top: 40px;">Thank you for choosing us.</p>

</div>

</body>
</html>
