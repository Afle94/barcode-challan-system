<!DOCTYPE html>
<html>
<head>

    
    <title>Barcode Scanning System - Login</title>
    <style>
        body {
            margin:0;
            font-family: Arial;
            background: url('/images/barcode-bg.jpg') no-repeat center center/cover;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box {
            background: rgba(0,0,0,0.8);
            padding:40px;
            width:350px;
            border-radius:10px;
            color:white;
        }

        input {
            width:100%;
            padding:10px;
            margin:10px 0;
            border:none;
            border-radius:5px;
        }

        button {
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
        }

        a {
            color:#00c3ff;
        }

        .error {
            color:red;
        }

        .success {
            color:lightgreen;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don't have account? <a href="/register">Sign Up</a></p>
</div>

</body>
</html>
