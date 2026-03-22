<!DOCTYPE html>
<html>
<head>
    <title>Barcode Scanning System - Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#111;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            padding:20px;
        }

        .register-box{
            background:#222;
            padding:40px;
            width:100%;
            max-width:400px;
            border-radius:10px;
            color:white;
            box-shadow:0 0 20px rgba(0,0,0,0.6);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#4da6ff;
        }

        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:none;
            border-radius:6px;
            background:#333;
            color:white;
            font-size:14px;
        }

        input:focus{
            outline:none;
            border:1px solid #4da6ff;
        }

        button{
            width:100%;
            padding:12px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:6px;
            font-size:15px;
            cursor:pointer;
            margin-top:10px;
        }

        button:hover{
            background:#0056b3;
        }

        p{
            margin-top:15px;
            text-align:center;
            font-size:14px;
        }

        a{
            color:#00c3ff;
            text-decoration:none;
        }

        a:hover{
            text-decoration:underline;
        }

        /* 📱 Mobile adjustments */
        @media(max-width:480px){

            .register-box{
                padding:25px;
            }

            input{
                padding:10px;
                font-size:13px;
            }

            button{
                padding:10px;
                font-size:14px;
            }
        }

    </style>
</head>
<body>

<div class="register-box">
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have account? 
        <a href="/login">Login</a>
    </p>
</div>

</body>
</html>