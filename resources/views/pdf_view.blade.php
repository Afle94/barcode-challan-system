<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Challan PDF</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:13px;
            color:#000;
        }

        .container{
            width:100%;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        .info-row{
            margin-bottom:8px;
        }

        .label{
            font-weight:bold;
            display:inline-block;
            width:120px;
        }

        .section-title{
            margin-top:20px;
            margin-bottom:10px;
            font-weight:bold;
            font-size:15px;
            border-bottom:1px solid #000;
            padding-bottom:5px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th, td{
            border:1px solid #000;
            padding:6px;
            text-align:center;
            font-size:12px;
        }

        th{
            background:#f2f2f2;
        }

        .footer{
            margin-top:30px;
            text-align:right;
            font-size:12px;
        }

    </style>
</head>
<body>

<div class="container">

<h2>M/S GANGIL SALES</h2>

<div class="info-row">
    <span class="label">Challan No :</span>
    {{ $challan->challan_no }}
</div>

<div class="info-row">
    <span class="label">Party :</span>
    {{ $challan->party }}
</div>

<div class="info-row">
    <span class="label">Agent :</span>
    {{ $challan->agent }}
</div>

<div class="info-row">
    <span class="label">GST NO :</span>
     @php
$gst = \App\Models\Party::where('name',$challan->party)->value('gst_no');
@endphp
<div class="label">{{ $gst }}</div>
</div>

<div class="section-title">Product Details</div>

<table>
    <thead>
        <tr>
            <th>Batch</th>
            <th>Quality</th>
            <th>MRP</th>
            <th>Gross</th>
            <th>W</th>
            <th>R</th>
            <th>Meter</th>
            <th>Rate</th>
             <th>Remark</th>
        </tr>
    </thead>

    <tbody>
        @foreach($challan->items as $item)
        <tr>
            <td>{{ $item->batch_no }}</td>
            <td>{{ $item->quality_no }}</td>
            <td>{{ $item->mrp > 0 ? $item->mrp : '' }}</td>
            <td>{{ $item->gross_qty }}</td>
            <td>{{ $item->w_flg_q }}</td>
            <td>{{ $item->r_flg_q }}</td>
            <td>{{ $item->meter }}</td>
            <td>{{ $item->remark }}</td>
            <td>{{ $item->rate > 0 ? $item->rate : '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div style="margin-top:15px;font-size:16px;font-weight:bold;">
Total No. of Pieces : {{ $challan->items->count() }}
</div>

<div class="footer">
    Generated on: {{ date('d-m-Y') }}
</div>

</div>

<script>
    window.onload = function() {
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    };
</script>

</body>
</html>