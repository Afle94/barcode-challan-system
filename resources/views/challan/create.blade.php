<!DOCTYPE html>
<html>
<head>
<title>Create Challan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://unpkg.com/html5-qrcode"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>

body{
background:#111;
color:white;
font-family:Segoe UI;
margin:0;
padding:0;
}

.overlay{
max-width:1000px;
width:95%;
margin:20px auto;
padding:20px;
background:#000;
border-radius:10px;
}

h2{
text-align:center;
color:#4da6ff;
}

input, select{
padding:10px;
margin:5px 0;
background:#222;
border:none;
color:white;
border-radius:6px;
width:100%;
box-sizing:border-box;
}

#reader{
width:100%;
border:3px solid #4da6ff;
border-radius:8px;
margin-top:10px;
}

.table-wrapper{
width:100%;
overflow-x:auto;
}

table{
min-width:1000px;
border-collapse:collapse;
margin-top:20px;
font-size:14px;
}

th,td{
border:1px solid #333;
padding:8px;
text-align:center;
}

th{
background:#222;
}

.btn{
margin-top:15px;
width:100%;
padding:12px;
background:#1e90ff;
border:none;
color:white;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

.action-btn{
padding:5px 10px;
border:none;
border-radius:5px;
color:white;
cursor:pointer;
margin:2px;
}

.edit-btn{background:#28a745;}
.delete-btn{background:red;}

@media(max-width:768px){

.overlay{
width:95%;
padding:15px;
}

table{
font-size:12px;
}

th, td{
padding:5px;
}

}

/* 🔥 SELECT2 DARK THEME FULL FIX */

.select2-container--default .select2-selection--single {
    background-color: #222 !important;
    border: 1px solid #444 !important;
    color: #fff !important;
    height: 42px;
    border-radius: 6px;
}

.select2-container--default .select2-selection__rendered {
    color: #fff !important;
    line-height: 42px;
}

.select2-container--default .select2-selection__placeholder {
    color: #aaa !important;
}

.select2-container--default .select2-selection__arrow b {
    border-color: #fff transparent transparent transparent !important;
}

.select2-dropdown {
    background-color: #222 !important;
    border: 1px solid #444 !important;
}

.select2-search--dropdown .select2-search__field {
    background-color: #111 !important;
    color: #fff !important;
    border: 1px solid #444 !important;
}

.select2-results__option {
    background-color: #222 !important;
    color: #fff !important;
}

.select2-results__option--highlighted {
    background-color: #1e90ff !important;
    color: #fff !important;
}

.select2-results__option[aria-selected=true] {
    background-color: #444 !important;
    color: #fff !important;
}


</style>
</head>

<body>

<audio id="beepSound" preload="auto">
<source src="/sound/beep.mp3" type="audio/mpeg">
</audio>

<div class="overlay">

<h2>CREATE CHALLAN</h2>

@if(session('error'))
<div style="background:#dc3545;padding:10px;margin-bottom:10px;border-radius:6px;">
{{ session('error') }}
</div>
@endif

@if(session('success'))
<div style="background:#28a745;padding:10px;margin-bottom:10px;border-radius:6px;">
{{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('challan.store') }}">
@csrf

<input type="text" name="challan_no" value="{{ $nextChallanNo }}" readonly>

<input type="text" value="{{ date('d-m-Y') }}" readonly>

<select name="party" id="partySelect" required autocomplete="off">
<option value="">Select Party</option>
@foreach($parties as $party)
<option value="{{ $party->name }}">{{ $party->name }}</option>
@endforeach
</select>

<select name="agent" id="agentSelect">
<option value="">Select Agent</option>
@foreach($agents as $agent)
<option value="{{ $agent->name }}">{{ $agent->name }}</option>
@endforeach
</select>

<h3>Scan Barcode</h3>

<div id="reader"></div>



<input type="text" id="barcode" placeholder="Scanned Barcode" readonly>

<div id="barcodeError" style="color:red;margin-top:5px;"></div>

<div class="table-wrapper">

<table id="productTable">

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
<th>Bale No</th>
<th>Mat Desc</th>
<th>Remarks</th>
<th>Action</th>
</tr>
</thead>

<tbody></tbody>

</table>

</div>

<button type="submit" class="btn">Submit Challan</button>

</form>

<div style="margin-top:15px;text-align:center;">
<a href="/dashboard" style="color:#4da6ff;">Back to Dashboard</a>
</div>

</div>

<script>

let scannedCodes = new Set();
let lastValidCode = null;
let rowIndex = 0;

function playBeep(){
let beep=document.getElementById("beepSound");
beep.currentTime=0;
beep.play().catch(()=>{});
}

function onScanSuccess(decodedText){
    console.log("SCANNED:", decodedText);

if(decodedText===lastValidCode) return;

lastValidCode=decodedText;

document.getElementById('barcode').value=decodedText;

playBeep();

fetchProduct(decodedText);

}

const html5QrCode=new Html5Qrcode("reader");

Html5Qrcode.getCameras().then(devices=>{
    

if(devices && devices.length){

let backCamera = devices.find(device =>
device.label.toLowerCase().includes('back')
);

let cameraId = backCamera ? backCamera.id : devices[0].id;

html5QrCode.start(
cameraId,
{
fps:15,
qrbox:{width:250,height:250}
},
onScanSuccess
);

}

});

function fetchProduct(batchNo){

if(!batchNo) return;

if(scannedCodes.has(batchNo)) return;

scannedCodes.add(batchNo);

fetch(window.location.origin + "/fetch-product/" + batchNo)

.then(res=>res.json())

.then(data=>{
    console.log("API RESPONSE:", data);

if(!data.status){
document.getElementById("barcodeError").innerText=data.message;
return;
}

document.getElementById("barcodeError").innerText="";

addProductRow(data);

})

.catch(err=>console.error(err));

}

function validateMeter(input) {
  const row = input.closest('tr');
  const max = parseFloat(row.dataset.remaining || input.dataset.max);
  let val = parseFloat(input.value) || 0;
  if (val > max) {
    alert(`Meter cannot exceed remaining: ${max.toFixed(2)}`);
    input.value = max;
  } else if (val < 0) {
    input.value = 0;
  }
}

function addProductRow(data){
    console.log("ADDING ROW:", data);

let row = document.createElement("tr");

row.innerHTML = `

<td>${data.batch_no}
<input type="hidden" name="items[${rowIndex}][batch_no]" value="${data.batch_no}">
</td>

<td>${data.quality_no}
<input type="hidden" name="items[${rowIndex}][quality_no]" value="${data.quality_no}">
</td>

<td>${data.mrp}
<input type="hidden" name="items[${rowIndex}][mrp]" value="${data.mrp}">
</td>

<td>${data.gross_qty}
<input type="hidden" name="items[${rowIndex}][gross_qty]" value="${data.gross_qty}">
</td>

<td>${data.w_flg_q}
<input type="hidden" name="items[${rowIndex}][w_flg_q]" value="${data.w_flg_q}">
</td>

<td>${data.r_flg_q}
<input type="hidden" name="items[${rowIndex}][r_flg_q]" value="${data.r_flg_q}">
</td>

<td><input type="number" step="0.01" min="0" name="items[${rowIndex}][meter]" value="${data.meter}" style="width:70px;background:#222;color:white;border:1px solid #444;padding:4px 2px;font-size:14px;" data-max="${data.meter}" onchange="validateMeter(this)" required /></td>

<td>${data.rate}
<input type="hidden" name="items[${rowIndex}][rate]" value="${data.rate}">
</td>

<td>${data.bale_no ?? ''}
<input type="hidden" name="items[${rowIndex}][bale_no]" value="${data.bale_no ?? ''}">
</td>

<td>${data.mat_desc ?? ''}
<input type="hidden" name="items[${rowIndex}][mat_desc]" value="${data.mat_desc ?? ''}">
</td>

<td>${data.remarks ?? ''}
<input type="hidden" name="items[${rowIndex}][remarks]" value="${data.remarks ?? ''}">
</td>

<td>

<button type="button" class="action-btn delete-btn"
onclick="deleteRow(this)">
Delete
</button>

<button type="button" class="action-btn edit-btn"
onclick="toggleEdit(this)">
Edit
</button>

</td>
`;

document.querySelector('#productTable tbody').appendChild(row);
row.dataset.remaining = data.meter;
rowIndex++;

}

function deleteRow(button){

if(confirm("Do you want to delete this row ?")){
button.closest("tr").remove();
}

}

function toggleEdit(button){

let row = button.closest("tr");
let cells = row.querySelectorAll("td");

if(button.innerText==="Edit"){

for(let i=0;i<cells.length-1;i++){

let text = cells[i].innerText.trim();

cells[i].innerHTML = `
<input type="text" value="${text}" 
style="width:80px;background:#111;color:white;border:1px solid #333;">
`;

}

button.innerText="Save";
button.style.background="#007bff";

}

else{

for(let i=0;i<cells.length-1;i++){

let input = cells[i].querySelector("input");

if(input){

let value = input.value;

// 🔥 IMPORTANT: hidden input recreate karo
cells[i].innerHTML = `
${value}
<input type="hidden" name="${cells[i].querySelector('input')?.name || ''}" value="${value}">
`;

}

}

button.innerText="Edit";
button.style.background="#28a745";

}

}
$(document).ready(function() {

    let select = $('#partySelect');

    // 🔥 remove old selected value
    select.val(null);

    // 🔥 re-init select2
    select.select2({
        placeholder: "Select Party",
        width: '100%'
    });

    $('#agentSelect').select2({
        placeholder: "Select Agent",
        width: '100%'
    });

});

</script>



</body>
</html>