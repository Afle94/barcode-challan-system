<!DOCTYPE html>
<html>
<head>
    <title>Edit Challan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            background:#111;
            color:white;
            font-family:Segoe UI;
            display:flex;
            justify-content:center;
        }

        .overlay{
            width:900px;
            padding:30px;
            margin-top:30px;
            background:#000;
            border-radius:10px;
        }

        h2{
            text-align:center;
            color:#4da6ff;
            margin-bottom:25px;
        }

        .input-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:5px;
            font-size:14px;
        }

        input{
            width:100%;
            padding:10px;
            background:#222;
            border:none;
            color:white;
            border-radius:6px;
        }

        .section-title{
            margin-top:30px;
            margin-bottom:15px;
            font-size:18px;
            color:#4da6ff;
        }

        .btn{
            margin-top:25px;
            width:100%;
            padding:12px;
            background:#1e90ff;
            border:none;
            color:white;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#4da6ff;
            text-decoration:none;
        }
    </style>
</head>
<body>
    @section('page-title', 'Challanstore Edit.Blade')
    @section('page-subtitle', 'Barcode Scanner')
    @include('partials.app-menu')


<div class="overlay">

<h2>EDIT CHALLAN</h2>

<form method="POST" action="{{ route('challanstoreupdate', $challan->id) }}">
@csrf

{{-- ❌ Challan No Removed --}}

<div class="input-group">
    <label>Party</label>
    <input type="text" name="party" value="{{ $challan->party }}">
</div>

<div class="input-group">
    <label>Agent</label>
    <input type="text" name="agent" value="{{ $challan->agent }}">
</div>


<div class="section-title">Product Details</div>

@foreach($challan->items as $item)

<div class="input-group">
    <label>Batch No</label>
    <input type="text" name="items[{{ $item->id }}][batch_no]" value="{{ $item->batch_no }}">
</div>

<div class="input-group">
    <label>Quality</label>
    <input type="text" name="items[{{ $item->id }}][quality_no]" value="{{ $item->quality_no }}">
</div>

<div class="input-group">
    <label>MRP</label>
    <input type="text" name="items[{{ $item->id }}][mrp]" value="{{ $item->mrp }}">
</div>

<div class="input-group">
    <label>Gross Qty</label>
    <input type="text" name="items[{{ $item->id }}][gross_qty]" value="{{ $item->gross_qty }}">
</div>

<div class="input-group">
    <label>W Flag Q</label>
    <input type="text" name="items[{{ $item->id }}][w_flg_q]" value="{{ $item->w_flg_q }}">
</div>

<div class="input-group">
    <label>R Flag Q</label>
    <input type="text" name="items[{{ $item->id }}][r_flg_q]" value="{{ $item->r_flg_q }}">
</div>

<div class="input-group">
    <label>Meter</label>
    <input type="text" name="items[{{ $item->id }}][meter]" value="{{ $item->meter }}">
</div>

<div class="input-group">
    <label>Rate</label>
    <input type="text" name="items[{{ $item->id }}][rate]" value="{{ $item->rate }}">
</div>

<hr style="border:1px solid #333; margin:25px 0;">

@endforeach

<button type="submit" class="btn">Update Challan</button>

<a href="/challan-list" class="back">← Back to Challan List</a>

</form>

</div>

</body>
</html>
