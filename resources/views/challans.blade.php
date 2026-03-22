<!DOCTYPE html>
<html>
<head>
    <title>Challan List</title>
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
            min-width:750px;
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

        .action-buttons{
            display:flex;
            gap:6px;
            justify-content:center;
            flex-wrap:wrap;
        }

        .btn-edit{
            background:#1e90ff;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:4px;
            font-size:14px;
        }

        .btn-delete{
            background:red;
            color:white;
            padding:6px 10px;
            border:none;
            border-radius:4px;
            cursor:pointer;
            font-size:14px;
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
                font-size:12px;
                padding:5px 8px;
            }
        }

    </style>
</head>
<body>

<h2>Challan List</h2>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Challan No</th>
            <th>Date</th>
            <th>Party</th>
            <th>Agent</th>
            <th>GST NO</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($challan as $item)
        <tr>
            <td>{{ $item->id }}</td>
           <td>
<a href="{{ route('showchallan', $item->id) }}" style="color:#4da6ff;">
{{ $item->challan_no }}
</a>
</td>
            <td>{{ $item->date }}</td>
            <td>{{ $item->party }}</td>
            <td>{{ $item->agent }}</td>
            <td>{{ $item->gst_no }}</td>

            <td>
                <div class="action-buttons">

                    <a href="{{ route('challan.edit', $item->id) }}" class="btn-edit">
                        Edit
                    </a>

                    <a href="{{ route('showchallan', $item->id) }}" class="btn-edit">
                        View
                    </a>

                    <form action="{{ route('challan.destroy', $item->id) }}" 
                     method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this challan?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete">
                            Delete
                        </button>
                    </form>

                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

@if ($challan->lastPage() > 1)

<div class="pagination-wrapper">
<ul class="custom-pagination">

{{-- Previous Button --}}
@if ($challan->currentPage() > 1)
<li>
<a href="{{ $challan->previousPageUrl() }}">«</a>
</li>
@endif


@for ($i = max(1, $challan->currentPage() - 2); 
     $i <= min($challan->lastPage(), $challan->currentPage() + 2); 
     $i++)

<li class="{{ ($challan->currentPage() == $i) ? 'active' : '' }}">
<a href="{{ $challan->url($i) }}">{{ $i }}</a>
</li>

@endfor


{{-- Next Button --}}
@if ($challan->currentPage() < $challan->lastPage())
<li>
<a href="{{ $challan->nextPageUrl() }}">»</a>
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