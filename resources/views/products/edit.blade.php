<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - Barcode Scanner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: url("{{ asset('images/barcode-bg.png') }}") no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: flex-start;   /* 🔥 Center ki jagah flex-start */
            padding: 40px 20px; 
        }

        .form-container {
            background: rgba(0,0,0,0.9);
            width: 600px;
            padding: 40px;
            border-radius: 10px;
            color: white;
        }

        .heading {
            text-align: center;
            font-size: 24px;
            margin-bottom: 30px;
            color: #4da6ff;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #ccc;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: none;
            background: #222;
            color: white;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #1e90ff, #0072ff);
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn:hover {
            transform: scale(1.02);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #4da6ff;
            text-decoration: none;
        }

    </style>
</head>
<body>

<div class="form-container">

    <div class="heading">
        EDIT PRODUCT
    </div>

    <form method="POST" action="{{ route('products.update',$product->id) }}">
        @csrf

        <div class="form-group">
            <label>Batch No</label>
            <input type="text" name="batch_no" value="{{ $product->batch_no }}">
        </div>

        <div class="form-group">
            <label>Quality No</label>
            <input type="text" name="quality_no" value="{{ $product->quality_no }}">
        </div>

        

        <div class="form-group">
            <label>MRP</label>
            <input type="text" name="mrp" value="{{ $product->mrp }}">
        </div>

        <div class="form-group">
            <label>Buyer No</label>
            <input type="text" name="buyer_no" value="{{ $product->buyer_no }}">
        </div>

        <div class="form-group">
            <label>Gross Qty</label>
            <input type="text" name="gross_qty" value="{{ $product->gross_qty }}">
        </div>

        <div class="form-group">
            <label>W_Flag_Q</label>
            <input type="text" name="w_flg_q" value="{{ $product->w_flg_q }}">
        </div>

        <div class="form-group">
             <label>R_Flag_Q</label>
             <input type="text" name="r_flg_q" value="{{ $product->r_flg_q }}">
        </div>

        <div class="form-group">
            <label>Net_qty</label>
            <input type="text" name="meter" value="{{ $product->meter }}">
        </div>

        

        <div class="form-group">
            <label>Rate</label>
            <input type="text" name="rate" value="{{ $product->rate }}">
        </div>

        <div class="form-group">
            <label>Mat_desc</label>
            <input type="text" name="mat_desc" value="{{ $product->mat_desc }}">
        </div>

        <div class="form-group">
            <label>Bale_no</label>
            <input type="text" name="bale_no" value="{{ $product->bale_no }}">
        </div>


        <div class="form-group">
            <label>Remarks</label>
            <input type="text" name="remarks" value="{{ $product->remarks }}">
        </div>

        <button type="submit" class="btn">
            Update Product
        </button>
    </form>

    <div class="back-link">
        <a href="{{ route('products.index') }}">← Back to Product List</a>
    </div>

</div>

</body>
</html>
