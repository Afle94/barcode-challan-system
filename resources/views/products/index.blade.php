<!DOCTYPE html>
<html>
<head>
<title>Product List</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
background:#111;
color:white;
font-family:Arial;
padding:20px;
margin:0;
}

h2{
text-align:center;
margin-bottom:5px;
}

.top-bar{
display:flex;
align-items:center;
justify-content:space-between;
margin-bottom:20px;
flex-wrap:wrap;
gap:10px;
}

.title{
text-align:center;
flex:1;
}

.filters{
flex:1;
}

.search{
flex:1;
text-align:right;
}

.search input{
padding:8px;
width:220px;
border-radius:5px;
border:none;
background:#222;
color:white;
}

.filters select,
.filters input{
padding:6px;
background:#222;
color:white;
border:none;
border-radius:4px;
}

.filters button,
.search button{
padding:6px 12px;
background:#1e90ff;
border:none;
color:white;
border-radius:4px;
cursor:pointer;
}

.delete-all{
padding:6px 12px;
background:red;
border:none;
color:white;
border-radius:4px;
margin-top:5px;
cursor:pointer;
}

.table-wrapper{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:900px;
}

th,td{
border:1px solid #444;
padding:8px;
text-align:center;
}

th{
background:#222;
}

.edit{
background:#007bff;
color:white;
padding:6px 10px;
border-radius:4px;
text-decoration:none;
}

.delete{
background:red;
color:white;
padding:6px 10px;
border:none;
border-radius:4px;
cursor:pointer;
}

.pagination-wrapper{
display:flex;
justify-content:center;
margin:20px 0;
}

.custom-pagination{
display:flex;
gap:8px;
padding:0;
}

.custom-pagination li{
list-style:none;
}

.custom-pagination li a{
padding:6px 12px;
background:#222;
color:white;
border:1px solid #444;
border-radius:4px;
text-decoration:none;
}

.custom-pagination li.active a{
background:#1e90ff;
border-color:#1e90ff;
}

.back{
text-align:center;
margin-top:20px;
}

.filters input[type="date"]{
    padding:6px;
    background:#222;
    color:white;
    border:none;
    border-radius:4px;
}


.btn-add{
background: linear-gradient(45deg, #28a745, #34d058);
color: white;
padding: 7px 14px;
border-radius: 6px;
text-decoration: none;
font-size: 13px;
font-weight: 600;
display: inline-block;
box-shadow: 0 2px 6px rgba(0,0,0,0.4);
transition: 0.2s ease;
}

.btn-add:hover{
background: linear-gradient(45deg, #218838, #2cc84d);
transform: translateY(-1px);
box-shadow: 0 4px 10px rgba(0,0,0,0.6);
}

input[type="date"]::-webkit-calendar-picker-indicator{
    filter: invert(1);
}

</style>
</head>

<body>

<div class="top-bar">

<div class="filters">
<form method="GET" action="{{ route('products.index') }}">

<select name="batch">
<option value="">All Batch</option>

@foreach($batches as $b)
<option value="{{ $b }}" {{ request('batch')==$b ? 'selected' : '' }}>
{{ $b }}
</option>
@endforeach

</select>

<input type="date" name="date" value="{{ request('date') }}">

<button type="submit">Filter</button>

</form>
</div>


<div class="title">

<h2>Product List</h2>

<p>Total Imported Batches : {{ $totalBatch }}</p>

@if(request('date'))
<p style="color:#4da6ff;">
Batches on {{ request('date') }} :
<strong>{{ $dateBatchCount }}</strong>
</p>
@endif



</div>


<div class="search" style="display:flex; justify-content:flex-end; gap:8px; align-items:center; flex-wrap:wrap;">

<form method="GET" action="{{ route('products.index') }}" style="display:flex; gap:5px;">

<input type="text"
name="search"
placeholder="Search Batch or Quality"
value="{{ request('search') }}">

<button type="submit">Search</button>

</form>

<!-- 🔥 ADD PRODUCT BUTTON -->
<a href="{{ route('products.create') }}" class="btn-add">
    Add Product
</a>

</div>
<br>

<form method="POST"
action="{{ route('products.deleteAll') }}"
onsubmit="return confirm('Are you sure you want to delete records?')">

@csrf

<input type="hidden" name="date" value="{{ request('date') }}">

<button type="submit" class="delete-all">
Delete All
</button>

</form>

</div>




@if(session('success'))
<p style="color:lightgreen;text-align:center;">
{{ session('success') }}
</p>
@endif


<div class="table-wrapper">

<table>

<tr>
<th>ID</th>
<th>Batch No</th>
<th>Quality</th>
<th>MRP</th>
<th>Buyer No</th>
<th>Gross Qty</th>
<th>Remaining Meter</th>
<th>Used Meter</th>
<th>W_Flag_Q</th>
<th>R_Flag_Q</th>
<th>Net Qty</th>
<th>Rate</th>
<th>Mat Desc</th>
<th>Bale No</th>
<th>Import Date</th>
<th>Actions</th>
</tr>

@foreach($products as $product)

<tr>

<td>{{ $product->id }}</td>
<td>{{ $product->batch_no }}</td>
<td>{{ $product->quality_no }}</td>
<td>{{ $product->mrp }}</td>
<td>{{ $product->buyer_no }}</td>
<td>{{ $product->gross_qty }}</td>
<td>{{ number_format($product->remaining_meter, 2) }}</td>
<td>{{ number_format($product->used_meter, 2) }}</td>
<td>{{ $product->w_flg_q }}</td>
<td>{{ $product->r_flg_q }}</td>
<td>{{ number_format($product->remaining_meter, 2) }}</td>
<td>{{ $product->rate }}</td>
<td>{{ $product->mat_desc }}</td>
<td>{{ $product->bale_no }}</td>
<td>{{ $product->created_at->format('d-m-Y') }}</td>

<td>

<a href="{{ route('products.edit',$product->id) }}" class="edit">
Edit
</a>

<form action="{{ route('products.delete',$product->id) }}"
method="POST"
style="display:inline;"
onsubmit ="return confirm('Do you want to Delete this product?')"">

@csrf

<button type="submit" class="delete">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>


@if ($products->lastPage() > 1)

<div class="pagination-wrapper">

<ul class="custom-pagination">

@if ($products->currentPage() > 1)
<li>
<a href="{{ $products->url(1) }}">⏮</a>
</li>
@endif


@if ($products->currentPage() > 1)
<li>
<a href="{{ $products->previousPageUrl() }}">«</a>
</li>
@endif


@for ($i = max(1, $products->currentPage() - 2);
$i <= min($products->lastPage(), $products->currentPage() + 2);
$i++)

<li class="{{ ($products->currentPage() == $i) ? 'active' : '' }}">
<a href="{{ $products->url($i) }}">
{{ $i }}
</a>
</li>

@endfor


@if ($products->currentPage() < $products->lastPage())
<li>
<a href="{{ $products->nextPageUrl() }}">»</a>
</li>
@endif


@if ($products->currentPage() < $products->lastPage())
<li>
<a href="{{ $products->url($products->lastPage()) }}">⏭</a>
</li>
@endif

</ul>

</div>

@endif


<div class="back">
<a href="/dashboard" style="color:#4da6ff;">
Back to Dashboard
</a>
</div>

</body>
</html>