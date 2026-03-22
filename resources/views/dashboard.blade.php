<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Barcode Scanner</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
background:url("{{ asset('images/barcode-bg.png') }}") no-repeat center center/cover;
display:flex;
justify-content:flex-start;
align-items:center;
padding-left:0;
margin:0;
padding:30px 20px;
border-radius:0;
}

.overlay{
background:rgba(0,0,0,0.85);
width:100%;
margin:auto;
max-width:500px;
width:90%;
margin-left:10px;
padding:40px 30px;
color:#fff;
display:flex;
flex-direction:column;
border-radius:20px;
height:100vh;
padding:15px 20px;
overflow-y:auto;
max-height:90vh;
}

.main-heading{
text-align:center;
font-size:20px;
font-weight:bold;
letter-spacing:2px;
margin-bottom:15px;
color:#4da6ff;
}

.welcome{
text-align:center;
margin-bottom:20px;
font-size:16px;
}

.btn{
width:100%;
padding:10px;
margin-bottom:10px;
border:none;
border-radius:6px;
font-size:15px;
cursor:pointer;
background:linear-gradient(to right,#1e90ff,#0072ff);
color:white;
transition:0.3s;
}

.btn:hover{
transform:scale(1.03);
}

.logout{
margin-top:20px;
text-align:center;
}

.logout button{
background:crimson;
padding:8px 18px;
border:none;
border-radius:6px;
color:white;
cursor:pointer;
font-size:14px;
}

@media(max-width:768px){

.overlay{
padding:25px 20px;
}

.btn{
font-size:14px;
padding:12px;
}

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

<button class="btn" onclick="location.href='{{ route('upload.page') }}'">
Upload File
</button>

<button class="btn" onclick="location.href='{{ route('products.create') }}'">
Create Products
</button>

<button class="btn" onclick="location.href='{{ route('products.index') }}'">
View Product List
</button>

<button class="btn" onclick="location.href='/create-challan'">
Create Challan
</button>

<button class="btn" onclick="location.href='{{ route('challans') }}'">
View Challan List
</button>

<button class="btn" onclick="location.href='{{ route('challan.index') }}'">
View Challan Item List
</button>

<button class="btn" onclick="location.href='{{ route('parties.create') }}'">
Party Master
</button>

<button class="btn" onclick="location.href='{{ route('party.upload') }}'">
Upload Party
</button>



<button class="btn" onclick="location.href='{{ route('parties.list') }}'">
Party Master List
</button>

<button class="btn" onclick="location.href='{{ route('agents.create') }}'">
Agent Master
</button>

<button class="btn" onclick="location.href='{{ route('agents.uploads') }}'">
Upload Agents
</button>

<button class="btn" onclick="location.href='{{ route('agents.list') }}'">
Agent Master List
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