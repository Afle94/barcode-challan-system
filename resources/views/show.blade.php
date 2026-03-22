<!DOCTYPE html>
<html>
<head>
    <title>View Challan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            background:#111;
            color:white;
            font-family:Segoe UI;
            margin:0;
            padding:20px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:#000;
            padding:30px;
            border-radius:10px;
        }

        h2{
            text-align:center;
            color:#4da6ff;
            margin-bottom:30px;
        }

        .info-row{
            display:flex;
            margin-bottom:15px;
        }

        .info-label{
            width:150px;
            color:#4da6ff;
            font-weight:600;
        }

        .info-value{
            flex:1;
        }

        .section-title{
            margin-top:30px;
            margin-bottom:15px;
            font-size:18px;
            color:#4da6ff;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #333;
            padding:8px;
            text-align:center;
        }

        th{
            background:#222;
        }

        tr:nth-child(even){
            background:#1a1a1a;
        }

        .btn{
            margin-top:15px;
            width:100%;
            padding:12px;
            border:none;
            color:white;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
            text-align:center;
            display:block;
            text-decoration:none;
        }

        .btn-print{
            background:#28a745;
        }

        .btn-pdf{
            background:#dc3545;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#4da6ff;
            text-decoration:none;
        }

        .table-wrapper{
            overflow-x:auto;
        }

        /* 📱 Mobile */
        @media(max-width:768px){
            .info-row{
                flex-direction:column;
            }

            .info-label{
                width:100%;
                margin-bottom:5px;
            }

            th, td{
                font-size:12px;
                padding:6px;
            }
        }

        /* 🖨 Print Styling */
        @media print {
            body{
                background:white;
                color:black;
            }

            .container{
                background:white;
                color:black;
                box-shadow:none;
            }

            .btn,
            .back{
                display:none;
            }

            th{
                background:#eee;
            }
        }

    </style>
</head>
<body>

<div class="container">

<h2>VIEW CHALLAN</h2>

<div class="info-row">
    <div class="info-label">Challan No :</div>
    <div class="info-value">{{ $challan->challan_no }}</div>
</div>

<div class="info-row">
    <div class="info-label">Party :</div>
    <div class="info-value">{{ $challan->party }}</div>
</div>

<div class="info-row">
    <div class="info-label">Agent :</div>
    <div class="info-value">{{ $challan->agent }}</div>
</div>

<div class="info-row">
    <div class="info-label">GST NO :</div>
    @php
$gst = \App\Models\Party::where('name',$challan->party)->value('gst_no');
@endphp

<div class="info-value">{{ $gst }}</div>
</div>

<div class="section-title">Product Details</div>

<div class="table-wrapper">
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
        </tr>
    </thead>

    <tbody>
        @foreach($challan->items as $item)
        <tr>
            <td>{{ $item->batch_no }}</td>
            <td>{{ $item->quality_no }}</td>
            <td>{{ $item->mrp }}</td>
            <td>{{ $item->gross_qty }}</td>
            <td>{{ $item->w_flg_q }}</td>
            <td>{{ $item->r_flg_q }}</td>
            <td>{{ $item->meter }}</td>
            <td>{{ $item->rate }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<!-- Buttons -->
<a href="{{ route('print', $challan->id) }}" target="_blank" class="btn btn-print">
    Print
</a>

<a href="{{ route('challanpdf', $challan->id) }}" class="btn btn-pdf">
    Download PDF
</a>

<a href="/challans" class="back">
    ← Back to Challan List
</a>

</div>

</body>
</html>