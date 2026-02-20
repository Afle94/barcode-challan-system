<!DOCTYPE html>
<html>
<head>
    <title>Challan List</title>

    <style>
        body{
            background:#111;
            color:white;
            font-family:Segoe UI;
            padding:30px;
        }

        h2{
            margin-bottom:20px;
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

        .btn-edit{
            background:#1e90ff;
            color:white;
            padding:5px 10px;
            text-decoration:none;
            border-radius:4px;
        }

        .btn-delete{
            background:red;
            color:white;
            padding:5px 10px;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }

    </style>
</head>
<body>

<h2>Challan List</h2>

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
            <th>Gross Qty</th>
            <th>W Flag Q</th>
            <th>R Flag Q</th>
            <th>Meter</th>
            <th>Rate</th>
            <th>Actions</th>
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
            <td>{{ $item->gross_qty }}</td>
            <td>{{ $item->w_flg_q }}</td>
            <td>{{ $item->r_flg_q }}</td>
            <td>{{ $item->meter }}</td>
            <td>{{ $item->rate }}</td>

            <td>
                <a href="{{ route('challan.edit', $challan->id) }}" class="btn-edit">
                    Edit
                </a>

                <form action="{{ route('challan.destroy', $challan->id) }}" 
                      method="POST" 
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete">
                        Delete
                    </button>
                </form>
            </td>
        </tr>

        @endforeach
    @endforeach

    </tbody>
</table>

</body>
</html>
