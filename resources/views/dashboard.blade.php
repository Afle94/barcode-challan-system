<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Barcode Scanner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: url("{{ asset('images/barcode-bg.png') }}") no-repeat center center/cover;
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.85);
            width: 500px;
            height: 100%;
            padding: 60px 40px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .main-heading {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 30px;
            color: #4da6ff;
        }

        .welcome {
            text-align: center;
            margin-bottom: 40px;
            font-size: 18px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            background: linear-gradient(to right, #1e90ff, #0072ff);
            color: white;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.03);
        }

        .logout {
            margin-top: 20px;
            text-align: center;
        }

        .logout button {
            background: crimson;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

    </style>
</head>
<body>

<div class="overlay">

    <div class="main-heading">
        BARCODE SCANNER
    </div>

    <div class="welcome">
        Welcome, {{ auth()->user()->name }}
    </div>

    <!-- Upload File Button -->
    <button class="btn" onclick="location.href='{{ route('upload.page') }}'">
    Upload File
    </button>

    <button class="btn" onclick="location.href='{{ route('products.index') }}'">
    View Product List
    </button>



    <!-- Create Challan Button -->
    <button class="btn" onclick="location.href='/create-challan'">
        Create Challan
    </button>

    <button class="btn" onclick="location.href='{{ route('challan.index') }}'">
    View Challan list
    </button>


    <div class="logout">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</div>

</body>
</html>
