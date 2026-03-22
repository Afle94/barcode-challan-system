<!DOCTYPE html>
<html>
<head>
<title>Party Master</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
background:#111;
color:white;
font-family:Arial;
margin:0;
padding:20px;
}

.container{
max-width:500px;
margin:auto;
background:#000;
padding:25px;
border-radius:8px;
}

h2{
text-align:center;
color:#4da6ff;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
background:#222;
border:none;
border-radius:6px;
color:white;
}

button{
width:100%;
padding:12px;
background:#1e90ff;
border:none;
border-radius:6px;
color:white;
cursor:pointer;
}

button:hover{
background:#007bff;
}

.back{
text-align:center;
margin-top:20px;
}

@media(max-width:768px){

body{
padding:15px;
}

.container{
padding:20px;
}

input{
padding:10px;
font-size:14px;
}

button{
padding:10px;
font-size:14px;
}

}

</style>
</head>

<body>

<div class="container">

<h2>Party Master</h2>

<form method="POST" action="{{ route('parties.store') }}">
@csrf

<input type="text" name="name" placeholder="Party Name" required>
@error('name')
<p style="color:red;">{{ $message }}</p>
@enderror

<input type="text" name="city" placeholder="City">

<input type="gst_no" name="gst_no" placeholder="gst_no">
@error('gst_no')
<p style="color:red;">{{ $message }}</p>
@enderror

<button type="submit">Save Party</button>

</form>

<div class="back">
<a href="/dashboard" style="color:#4da6ff;">Back to Dashboard</a>
</div>

</div>

</body>
</html>