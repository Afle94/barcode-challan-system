<!DOCTYPE html>
<html>
<head>
<title>Edit Challan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://unpkg.com/html5-qrcode"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>

*{
box-sizing:border-box;
}

body{
background:#111;
color:white;
font-family:Segoe UI;
margin:0;
padding:20px;
}
@media(max-width:768px){
.container{
max-width:1000px;
margin:auto;
background:#000;
padding:15px;;
border-radius:10px;
}
}

h2{
text-align:center;
color:#4da6ff;
margin-bottom:25px;
}

.field-group{
margin-bottom:20px;
}

label{
font-size:14px;
color:#ccc;
display:block;
margin-bottom:5px;
}

input{
width:100%;
padding:10px;
background:#222;
border:none;
border-radius:6px;
color:white;
}

.section-title{
margin-top:30px;
margin-bottom:15px;
font-size:18px;
color:#4da6ff;
}

table{
width:100%;
min-width:900px;
border-collapse:collapse;
margin-top:10px;
}

th, td{
border:1px solid #333;
padding:8px;
text-align:center;
}

th{
background:#222;
font-size:13px;
}

td input{
width:100%;
padding:8px;
font-size:14px;
background:#111;
border:1px solid #333;
border-radius:4px;
min-width:70px;
}

.btn{
margin-top:25px;
width:100%;
padding:12px;
background:#1e90ff;
border:none;
color:white;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

.back{
display:block;
text-align:center;
margin-top:15px;
color:#4da6ff;
text-decoration:none;
}

.table-wrapper{
overflow-x:auto;
width:100%;
}

.scanner-btn{
padding:10px 15px;
background:#1e90ff;
border:none;
color:white;
border-radius:6px;
cursor:pointer;
margin-bottom:15px;
}

#reader{
margin-top:15px;
}

@media(max-width:768px){

th,td{
font-size:13px;
padding:6px;
}

input{
font-size:12px;
}

}

/* 🔥 Select2 Dark Theme Fix */
.select2-container--default .select2-selection--single {
    background-color: #222 !important;
    border: none !important;
    height: 42px;
    border-radius: 6px;
    color: white !important;
}

.select2-container--default .select2-selection__rendered {
    color: white !important;
    line-height: 42px;
}

.select2-container--default .select2-selection__arrow b {
    border-color: white transparent transparent transparent !important;
}

.select2-dropdown {
    background-color: #222 !important;
    color: white !important;
    border: none !important;
}

.select2-search--dropdown .select2-search__field {
    background-color: #111 !important;
    color: white !important;
    border: 1px solid #444 !important;
}

.select2-results__option {
    background-color: #222 !important;
    color: white !important;
}

.select2-results__option--highlighted {
    background-color: #1e90ff !important;
    color: white !important;
}

.select2-container {
    margin-bottom: 15px !important;
}



</style>
</head>

<body>
<audio id="beepSound">
<source src="/beep.mp3" type="audio/mpeg">
</audio>

<div class="container">

<h2>EDIT CHALLAN</h2>

<form method="POST" action="{{ route('challan.update',$challan->id) }}">
@csrf

<div class="field-group">
<label>Challan No</label>
<input type="text" value="{{ $challan->challan_no }}" readonly>
</div>

<select name="party" id="partySelect" required>
    <option value="">Select Party</option>
    @foreach($parties as $party)
        <option value="{{ $party->name }}"
            {{ $challan->party == $party->name ? 'selected' : '' }}>
            {{ $party->name }}
        </option>
    @endforeach
</select>

<select name="agent" id="agentSelect">
    <option value="">Select Agent</option>
    @foreach($agents as $agent)
        <option value="{{ $agent->name }}"
            {{ $challan->agent == $agent->name ? 'selected' : '' }}>
            {{ $agent->name }}
        </option>
    @endforeach
</select>

<div class="field-group">
<label>GST No</label>
<input type="text" id="gst_no" value="{{ $challan->gst_no }}" readonly>
</div>

<div class="section-title">Camera Scanner</div>

<div class="field-group">

<label>Scan Barcode</label>

<input type="text"
id="barcodeInput"
placeholder="Scan Barcode / Camera Scan"
readonly>

</div>

<button type="button" class="scanner-btn" onclick="startScanner()">
Start Camera Scanner
</button>

<div id="reader"></div>

<div class="section-title">Product Details</div>

<div class="table-wrapper">

<table>

<thead>
<tr>
<th>Batch</th>
<th>Quality</th>
<th>MRP</th>
<th>Gross</th>
<th>W</th>
<th>R</th>
<th>Meter</th>
<th>Rate</th>
<th>Bale</th>
<th>Mat Desc</th>
<th>Remarks</th>
</tr>
</thead>

<tbody id="product-table">

@foreach($challan->items as $item)

<tr>

<td>
<input type="text" name="items[{{ $item->id }}][batch_no]" value="{{ $item->batch_no }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][quality_no]" value="{{ $item->quality_no }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][mrp]" value="{{ $item->mrp }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][gross_qty]" value="{{ $item->gross_qty }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][w_flg_q]" value="{{ $item->w_flg_q }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][r_flg_q]" value="{{ $item->r_flg_q }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][meter]" value="{{ $item->meter }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][rate]" value="{{ $item->rate }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][bale_no]" value="{{ $item->bale_no }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][mat_desc]" value="{{ $item->mat_desc }}">
</td>

<td>
<input type="text" name="items[{{ $item->id }}][remarks]" value="{{ $item->remarks }}">
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<button type="submit" class="btn">Update Challan</button>

<a href="/challans" class="back">← Back to Challan List</a>

</form>

</div>

<script>

function startScanner(){

const scanner = new Html5Qrcode("reader");

scanner.start(
{ facingMode:"environment" },
{
fps:10,
qrbox:250
},

function(decodedText){
    // textbox में barcode show
document.getElementById("barcodeInput").value = decodedText;

// 🔊 beep sound
document.getElementById("beepSound").play();

fetch("{{ url('/fetch-product/') }}/"+decodedText)

.then(res=>res.json())

.then(data=>{

if(data){

let table=document.getElementById("product-table");

let row=document.createElement("tr");

row.innerHTML=`

<td><input type="text" name="new_items[][batch_no]" value="${data.batch_no}"></td>
<td><input type="text" name="new_items[][quality_no]" value="${data.quality_no}"></td>
<td><input type="text" name="new_items[][mrp]" value="${data.mrp}"></td>
<td><input type="text" name="new_items[][gross_qty]" value="${data.gross_qty}"></td>
<td><input type="text" name="new_items[][w_flg_q]" value="${data.w_flg_q}"></td>
<td><input type="text" name="new_items[][r_flg_q]" value="${data.r_flg_q}"></td>
<td><input type="text" name="new_items[][meter]" value="${data.meter}"></td>
<td><input type="text" name="new_items[][rate]" value="${data.rate}"></td>
<td><input type="text" name="new_items[][bale_no]" value="${data.bale_no}"></td>
<td><input type="text" name="new_items[][mat_desc]" value="${data.mat_desc}"></td>
<td><input type="text" name="new_items[][remarks]" value="${data.remarks}"></td>

`;

table.appendChild(row);

}

});

}

);

}

$(document).ready(function() {

    $('#partySelect').select2({
        placeholder: "Search Party",
        width: '100%'
    });

    $('#agentSelect').select2({
        placeholder: "Search Agent",
        width: '100%'
    });

});

$('#partySelect').on('change', function(){

    let partyName = $(this).val();

    if(!partyName) return;

    fetch("/get-party-gst/" + partyName)
    .then(res => res.json())
    .then(data => {
        document.getElementById('gst_no').value = data.gst_no;
    });

});

$(document).ready(function(){

    function loadGST(){
        let partyName = $('#partySelect').val();

        if(!partyName) return;

        fetch("/get-party-gst/" + partyName)
        .then(res => res.json())
        .then(data => {
            document.getElementById('gst_no').value = data.gst_no;
        });
    }

    // 🔥 page load pe GST load karo
    loadGST();

    // 🔥 party change pe bhi
    $('#partySelect').on('change', function(){
        loadGST();
    });

});

</script>

</body>
</html>