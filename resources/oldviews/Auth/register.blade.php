<!DOCTYPE html>
<html>
<head>
    <title>Barcode Scanning System - Register</title>
</head>
<body style="background:#111; display:flex; justify-content:center; align-items:center; height:100vh; font-family:Arial;">

<div style="background:#222; padding:40px; width:350px; border-radius:10px; color:white;">
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf
        <input type="text" name="name" placeholder="Name" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="password" name="password" placeholder="Password" required style="width:100%; padding:10px; margin:10px 0;">
        <button type="submit" style="width:100%; padding:10px; background:#007bff; color:white; border:none;">Register</button>
    </form>

    <p>Already have account? <a href="/login" style="color:#00c3ff;">Login</a></p>
</div>

</body>
</html>
