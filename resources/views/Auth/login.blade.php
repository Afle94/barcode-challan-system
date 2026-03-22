<!DOCTYPE html>
<html>
<head>

    
    <title>Barcode Scanning System - Login</title>
    <!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Scanning System - Login</title>


<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: url('/images/barcode-bg.jpg') no-repeat center center;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .login-box {
        background: rgba(0, 0, 0, 0.85);
        padding: 40px;
        width: 100%;
        max-width: 400px;
        border-radius: 12px;
        color: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .login-box h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 12px 0;
        border: none;
        border-radius: 6px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #0056b3;
    }

    a {
        color: #00c3ff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .error {
        color: #ff4d4d;
        text-align: center;
    }

    .success {
        color: #7CFC00;
        text-align: center;
    }

    .footer-text {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    /* Mobile adjustments */
    @media (max-width: 480px) {
        .login-box {
            padding: 25px;
            border-radius: 10px;
        }

        input {
            padding: 10px;
            font-size: 13px;
        }

        button {
            padding: 10px;
            font-size: 14px;
        }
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

<p class="footer-text">Don't have an account? <a href="/register">Sign Up</a></p>


</div>

</body>
</html>

</div>

</body>
</html>
