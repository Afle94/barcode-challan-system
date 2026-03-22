<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <style>
        body {
            background:#111;
            color:white;
            font-family:Arial;
            padding:40px;
        }

        table {
            width:100%;
            border-collapse: collapse;
        }

        th, td {
            border:1px solid #444;
            padding:8px;
            text-align:center;
        }

        th {
            background:#222;
        }

        a, button {
            padding:5px 10px;
            border:none;
            cursor:pointer;
            text-decoration:none;
        }

        .edit {
            background:#007bff;
            color:white;
        }

        .delete {
            background:red;
            color:white;
        }
    </style>
</head>
<body>

<h2>Product List</h2>

@if(session('success'))
    <p style="color:lightgreen;">{{ session('success') }}</p>
@endif

<table>
    <tr>
        <th>ID</th>
        <th>Batch No</th>
        <th>Quality</th>
        <th>MRP</th>
        <th>Gross Qty</th>
        <th>W_Flag_Q</th>
        <th>R_Flag_Q</th>
        <th>Net_qty</th>
        <th>Rate</th>
        <th>Actions</th>
    </tr>

@foreach($products as $product)
<tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->batch_no }}</td>
    <td>{{ $product->quality_no }}</td>
    <td>{{ $product->mrp }}</td>
    <td>{{ $product->gross_qty }}</td>
    <td>{{ $product->w_flg_q }}</td>
    <td>{{ $product->r_flg_q }}</td>
    <td>{{ $product->meter}}</td>
    <td>{{ $product->rate }}</td>
    <td>
        <a href="{{ route('products.edit',$product->id) }}" class="edit">Edit</a>

        <form action="{{ route('products.delete',$product->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="delete">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

<br>
{{ $products->links() }}

</body>
</html>
