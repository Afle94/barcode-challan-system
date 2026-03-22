<!DOCTYPE html>
<html>
<head>
<title>Party List</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
background:#111;
color:white;
font-family:Arial;
padding:20px;
margin:0;
}

/* TOP BAR */
.top-bar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
margin-bottom:20px;
gap:10px;
}

h2{
margin:0;
}

/* SEARCH */
.search input{
padding:8px;
background:#222;
border:none;
color:white;
border-radius:5px;
}

.search button{
padding:8px 12px;
background:#1e90ff;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
}

/* TABLE */
.table-wrapper{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:500px;
}

th,td{
border:1px solid #444;
padding:10px;
text-align:center;
}

th{
background:#222;
}

tr:nth-child(even){
background:#1a1a1a;
}

/* BUTTONS */
.edit{
background:#007bff;
color:white;
padding:6px 10px;
border-radius:4px;
text-decoration:none;
margin-right:5px;
}

.delete{
background:red;
color:white;
padding:6px 10px;
border:none;
border-radius:4px;
cursor:pointer;
}

/* PAGINATION */
.pagination-wrapper{
display:flex;
justify-content:center;
margin:30px 0;
}

.custom-pagination{
display:flex;
gap:8px;
padding:0;
flex-wrap:wrap;
}

.custom-pagination li{
list-style:none;
}

.custom-pagination li a{
padding:8px 14px;
background:#222;
color:white;
border:1px solid #444;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

.custom-pagination li.active a{
background:#1e90ff;
border-color:#1e90ff;
}

.custom-pagination li a:hover{
background:#333;
}

/* BACK BUTTON */
.back{
text-align:center;
margin-top:10px;
}

.back-btn{
display:inline-block;
padding:10px 15px;
background:#1e90ff;
color:white;
border-radius:6px;
text-decoration:none;
}

.back-btn:hover{
background:#0072ff;
}

/* MOBILE */
@media(max-width:768px){

th,td{
font-size:12px;
padding:6px;
}

}

</style>
</head>

<body>

<div class="top-bar">

<h2>Party List</h2>

<div class="search">
<form method="GET" action="{{ route('parties.list') }}">
<input type="text" name="search" placeholder="Search Party" value="{{ request('search') }}">
<button type="submit">Search</button>
</form>
</div>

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
<th>Party Name</th>
<th>City</th>
<th>GST NO</th>
<th>Actions</th>
</tr>

@foreach($parties as $party)

<tr>
<td>{{ $party->id }}</td>
<td>{{ $party->name }}</td>
<td>{{ $party->city }}</td>
<td>{{ $party->gst_no }}</td>

<td>
<a href="{{ route('parties.edit',$party->id) }}" class="edit">Edit</a>

<form action="{{ route('parties.delete',$party->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this party?')">
@csrf
<button type="submit" class="delete">Delete</button>
</form>
</td>

</tr>

@endforeach

</table>

</div>

<!-- CUSTOM PAGINATION -->
@if ($parties->lastPage() > 1)

<div class="pagination-wrapper">
<ul class="custom-pagination">

@if ($parties->currentPage() > 1)
<li><a href="{{ $parties->url(1) }}">First</a></li>
<li><a href="{{ $parties->previousPageUrl() }}">«</a></li>
@endif

@for ($i = max(1, $parties->currentPage() - 2); 
     $i <= min($parties->lastPage(), $parties->currentPage() + 2); 
     $i++)
<li class="{{ ($parties->currentPage() == $i) ? 'active' : '' }}">
<a href="{{ $parties->url($i) }}">{{ $i }}</a>
</li>
@endfor

@if ($parties->currentPage() < $parties->lastPage())
<li><a href="{{ $parties->nextPageUrl() }}">»</a></li>
<li><a href="{{ $parties->url($parties->lastPage()) }}">Last</a></li>
@endif

</ul>
</div>

@endif

<!-- BACK BUTTON -->
<div class="back">
<a href="/dashboard" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>