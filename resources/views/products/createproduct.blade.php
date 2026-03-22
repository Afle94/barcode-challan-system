<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{
background:#111;
color:white;
font-family:Segoe UI;
padding:20px;
}

.container{
max-width:800px;
margin:auto;
background:#000;
padding:20px;
border-radius:10px;
}

input{
width:100%;
padding:10px;
margin:5px 0;
background:#222;
border:none;
color:white;
border-radius:6px;
}

button{
width:100%;
padding:12px;
background:#1e90ff;
border:none;
color:white;
border-radius:6px;
margin-top:10px;
}

.back{
text-align:center;
margin-top:20px;
}
</style>
</head>

<body>

<div class="container">

<h2>Add Product</h2>

@if(session('success'))
<p style="color:lightgreen">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('products.store') }}">
@csrf

<input type="text" name="batch_no" placeholder="Batch No" required>
<input type="text" name="quality_no" placeholder="Quality">
<input type="number" name="mrp" placeholder="MRP">
<input type="text" name="buyer_no" placeholder="Buyer No">
<input type="number" step="0.01" name="gross_qty" placeholder="Gross Qty">
<input type="number" step="0.01" name="meter" placeholder="Meter">
<input type="number" step="0.01" name="w_flg_q" placeholder="W Flag Q">
<input type="number" step="0.01" name="r_flg_q" placeholder="R Flag Q">
<input type="number" step="0.01" name="rate" placeholder="Rate">
<input type="text" name="mat_desc" placeholder="Material Description">
<input type="text" name="bale_no" placeholder="Bale No">

<button type="submit">Save Product</button>

</form>

</div>

<div class="back">
<a href="/dashboard" style="color:#4da6ff;">
Back to Dashboard
</a>
</div>

</body>
</html>