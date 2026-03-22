<!DOCTYPE html>
<html>
<head>
    <title>Challan Item List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            box-sizing:border-box;
        }

        body{
            background:#111;
            color:white;
            font-family:Segoe UI;
            padding:20px;
            margin:0;
        }

        h2{
            margin-bottom:20px;
            text-align:center;
        }

        .table-wrapper{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:1200px;
        }

        th, td{
            border:1px solid #333;
            padding:8px;
            text-align:center;
            white-space:nowrap;
        }

        th{
            background:#222;
        }

        tr:nth-child(even){
            background:#1a1a1a;
        }

        .action-buttons{
            display:flex;
            gap:5px;
            justify-content:center;
            flex-wrap:wrap;
        }

        .btn-edit{
            background:#1e90ff;
            color:white;
            padding:5px 8px;
            text-decoration:none;
            border-radius:4px;
            font-size:13px;
        }

        .btn-delete{
            background:red;
            color:white;
            padding:5px 8px;
            border:none;
            border-radius:4px;
            cursor:pointer;
            font-size:13px;
        }

        .pagination-wrapper{
            display:flex;
            justify-content:center;
            margin:25px 0;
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
            padding:6px 12px;
            background:#222;
            color:white;
            border:1px solid #444;
            border-radius:4px;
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

        .back{
            text-align:center;
            margin-top:20px;
        }

        @media(max-width:768px){
            th, td{
                padding:6px;
                font-size:12px;
            }

            .btn-edit,
            .btn-delete{
                font-size:11px;
                padding:4px 6px;
            }
        }

    </style>
</head>
<body>

<h2>Challan Item List</h2>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Challan No</th>
            <th>Date</th>
            <th>Party</th>
            <th>Agent</th>
            <th>Batch No</th>
            <th>Quality</th>
            <th>MRP</th>
            <th>Gross Qty</th>
            <th>W Flag Q</th>
            <th>R Flag Q</th>
            <th>Meter</th>
            <th>Rate</th>
            {{-- <th>Actions</th> --}}
        </tr>
    </thead>

    <tbody>

    @foreach($challans as $challan)
        @foreach($challan->items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $challan->challan_no }}</td>
            <td>{{ $challan->date }}</td>
            <td>{{ $challan->party }}</td>
            <td>{{ $challan->agent }}</td>
            <td>{{ $item->batch_no }}</td>
            <td>{{ $item->quality_no }}</td>
            <td>{{ $item->mrp }}</td>
            <td>{{ $item->gross_qty }}</td>
            <td>{{ $item->w_flg_q }}</td>
            <td>{{ $item->r_flg_q }}</td>
            <td>{{ $item->meter }}</td>
            <td>{{ $item->rate }}</td>

            {{-- <td>
                <div class="action-buttons">
                    <a href="{{ route('challan.edit', $challan->id) }}" class="btn-edit">Edit</a>

                    <a href="{{ route('showchallan', $challan->id) }}" class="btn-edit">View</a>

                    <form action="{{ route('challan.destroy', $challan->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete">Delete</button>
                    </form>
                </div>
            </td> --}}
        </tr>
        @endforeach
    @endforeach

    </tbody>
</table>
</div>

{{-- Number Only Pagination --}}
@if ($challans->lastPage() > 1)

<div class="pagination-wrapper">
<ul class="custom-pagination">

{{-- Previous Button --}}
@if ($challans->currentPage() > 1)
<li>
<a href="{{ $challans->previousPageUrl() }}">«</a>
</li>
@endif


@for ($i = max(1, $challans->currentPage() - 2); 
     $i <= min($challans->lastPage(), $challans->currentPage() + 2); 
     $i++)

<li class="{{ ($challans->currentPage() == $i) ? 'active' : '' }}">
<a href="{{ $challans->url($i) }}">{{ $i }}</a>
</li>

@endfor


{{-- Next Button --}}
@if ($challans->currentPage() < $challans->lastPage())
<li>
<a href="{{ $challans->nextPageUrl() }}">»</a>
</li>
@endif

</ul>
</div>

@endif

<div class="back">
    <a href="/dashboard" style="color:#4da6ff;">Back to Dashboard</a>
</div>

</body>
</html>