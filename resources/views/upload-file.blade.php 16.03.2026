<!DOCTYPE html>
<html>
<head>
    <title>Upload Excel - Barcode Scanner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            height: 100vh;
            background: url("{{ asset('images/barcode-bg.png') }}") no-repeat center center/cover;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .overlay {
            background: rgba(0,0,0,0.85);
            width: 500px;
            height: 100%;
            padding: 60px 40px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin-left: 40px;
        }

        .heading {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
            color: #4da6ff;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            background: linear-gradient(to right, #1e90ff, #0072ff);
            color: white;
            margin-bottom: 20px;
        }

        .success {
            color: lightgreen;
            margin-bottom: 20px;
            text-align: center;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        input[type="file"] {
            margin-bottom: 20px;
            color: white;
        }

    </style>
</head>
<body>

<div class="overlay">

    <div class="heading">
        BARCODE SCANNER
    </div>

    @if(session('success'))
<div style="background:#28a745;color:white;padding:10px;margin-bottom:10px;border-radius:6px;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:#dc3545;color:white;padding:10px;margin-bottom:10px;border-radius:6px;">
    {{ session('error') }}
</div>
@endif

    <form method="POST" action="{{ route('upload.file') }}" enctype="multipart/form-data">
        @csrf

        <input type="file" name="file" required>

        <button type="submit" class="btn">
            Upload Excel
        </button>
    </form>

    <div class="back">
        <a href="/dashboard" style="color:#4da6ff;">Back to Dashboard</a>
    </div>
    @if(session('error'))
<div style="background:#dc3545;padding:10px;margin-bottom:10px;border-radius:6px;">
    {{ session('error') }}
</div>
@endif

</div>

</body>
</html>
