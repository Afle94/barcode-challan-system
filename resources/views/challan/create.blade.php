<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Challan - Barcode Scanner</title>
    <link rel="icon" href="/favicon.ico">

    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            overflow: hidden;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #101828;
            background:
                linear-gradient(180deg, rgba(238, 245, 243, 0.96), #eef5f3 360px),
                url("{{ asset('images/barcode-bg.png') }}") center top / cover no-repeat fixed;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .challan-page {
            width: min(100%, 1220px);
            height: calc(100vh - 64px);
            margin: 0 auto;
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            overflow: hidden;
        }

        .page-hero,
        .challan-form-card,
        .scanner-card,
        .entry-card,
        .items-card {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
        }

        .page-hero {
            flex: 0 0 auto;
            padding: 16px;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.12), rgba(37, 99, 235, 0.1)),
                #ffffff;
            box-shadow: 0 18px 45px rgba(16, 24, 40, 0.12);
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #0f766e;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(24px, 7vw, 36px);
            line-height: 1.05;
            letter-spacing: 0;
        }

        .page-hero p {
            margin: 9px 0 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.5;
        }

        .challan-workspace {
            flex: 1 1 auto;
            min-height: 0;
            display: grid;
            gap: 12px;
            overflow: hidden;
        }

        .items-column {
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .challan-form-card {
            min-height: 0;
            padding: 14px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .top-grid {
            display: grid;
            gap: 10px;
            margin-bottom: 12px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #344054;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        input,
        select {
            width: 100%;
            height: 46px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            color: #101828;
            background: #ffffff;
            outline: none;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        .scan-grid {
            display: grid;
            gap: 12px;
            margin-bottom: 12px;
        }

        .scanner-card,
        .entry-card {
            padding: 14px;
        }

        .card-title {
            margin: 0 0 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .card-title strong {
            font-size: 15px;
        }

        .pill {
            padding: 6px 9px;
            border-radius: 999px;
            color: #0f766e;
            background: rgba(15, 118, 110, 0.1);
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            white-space: nowrap;
        }

        #reader {
            width: 100%;
            min-height: 250px;
            overflow: hidden;
            border: 1px solid rgba(15, 118, 110, 0.45);
            border-radius: 8px;
            background: #071a1d;
            box-shadow: inset 0 0 40px rgba(15, 118, 110, 0.16);
        }

        #reader video {
            border-radius: 8px;
        }

        .entry-stack {
            display: grid;
            gap: 10px;
        }

        #barcode {
            min-height: 52px;
            border-color: rgba(15, 118, 110, 0.55);
            font-size: 17px;
        }

        .message-box {
            display: none;
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
            font-size: 13px;
            line-height: 1.4;
        }

        .message-box.success {
            color: #027a48;
            background: #ecfdf3;
            border-color: #abefc6;
        }

        .items-card {
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .items-head {
            padding: 12px 14px;
            border-bottom: 1px solid #d0d5dd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #f7faf9;
        }

        .items-head strong {
            font-size: 15px;
        }

        .table-wrapper {
            flex: 1 1 auto;
            min-height: 0;
            overflow: auto;
        }

        table {
            width: 100%;
            min-width: 1080px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        th,
        td {
            padding: 9px 8px;
            border-bottom: 1px solid #eaecf0;
            text-align: left;
            vertical-align: middle;
        }

        th {
            position: sticky;
            top: 0;
            z-index: 1;
            color: #344054;
            background: #f7faf9;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        td input {
            min-width: 90px;
            height: 38px;
            padding: 0 8px;
            font-size: 13px;
        }

        .delete-btn {
            min-height: 36px;
            padding: 0 11px;
            border: 0;
            border-radius: 8px;
            color: #ffffff;
            background: #dc2626;
            cursor: pointer;
            font-size: 12px;
            font-weight: 900;
        }

        .actions {
            flex: 0 0 auto;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 10px 24px rgba(16, 24, 40, 0.08);
        }

        .submit-btn,
        .secondary-btn {
            width: auto;
            min-width: 150px;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            cursor: pointer;
            font-size: 15px;
            font-weight: 900;
            text-decoration: none;
        }

        .submit-btn {
            border: 0;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
        }

        .secondary-btn {
            border: 1px solid #d0d5dd;
            color: #344054;
            background: #ffffff;
        }

        .select2-container--default .select2-selection--single {
            height: 46px;
            border: 1px solid #d0d5dd !important;
            border-radius: 8px !important;
            background: #ffffff !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #101828 !important;
            line-height: 44px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px !important;
        }

        .select2-dropdown {
            border: 1px solid #d0d5dd !important;
            border-radius: 8px !important;
        }

        .confirm-modal {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: none;
            align-items: flex-end;
            padding: 16px;
            background: rgba(15, 23, 42, 0.58);
        }

        .confirm-modal.is-open {
            display: flex;
        }

        .confirm-box {
            width: min(100%, 420px);
            margin: 0 auto;
            padding: 18px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.28);
        }

        .confirm-box h2 {
            margin: 0 0 7px;
            font-size: 21px;
        }

        .confirm-box p {
            margin: 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.5;
        }

        .confirm-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 18px;
        }

        .modal-btn {
            min-height: 48px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 900;
        }

        .modal-btn.cancel {
            border: 1px solid #d0d5dd;
            color: #344054;
            background: #ffffff;
        }

        .modal-btn.danger {
            border: 0;
            color: #ffffff;
            background: #dc2626;
        }

        @media (min-width: 860px) {
            .challan-page {
                padding: 18px 24px;
            }

            .challan-workspace {
                grid-template-columns: 440px minmax(0, 1fr);
            }

            .challan-form-card {
                grid-column: 1;
            }

            .top-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .scan-grid {
                grid-template-columns: 1fr;
            }

            .items-column {
                grid-column: 2;
            }

            .confirm-modal {
                align-items: center;
            }
        }

        @media (max-width: 859px) {
            .challan-page {
                padding-bottom: 12px;
            }

            .challan-workspace {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .challan-form-card {
                overflow: visible;
            }

            .items-card {
                min-height: 320px;
                flex: 0 0 auto;
            }

            .items-column {
                flex: 0 0 auto;
            }

            .actions {
                padding: 0;
                border: 0;
                background: transparent;
                box-shadow: none;
            }

            .submit-btn,
            .secondary-btn {
                width: 100%;
            }

            .page-hero {
                padding: 14px;
            }

            #reader {
                min-height: 220px;
            }
        }
    </style>
</head>

<body>
    @section('page-title', 'Create Challan')
    @section('page-subtitle', 'Scan products and dispatch')
    @include('partials.app-menu')

    <audio id="beepSound">
        <source src="/sound/beep.mp3">
    </audio>

    <main class="challan-page">
        <section class="page-hero">
            <p class="eyebrow">Challan workflow</p>
            <h1>Create challan #{{ $nextChallanNo }}.</h1>
            <p>Select party and agent, scan batch or bale numbers, verify items, then submit the challan.</p>
        </section>

        @if(session('error'))
            <div id="sessionMessage" class="message-box" style="display:block;">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div id="sessionMessage" class="message-box success" style="display:block;">{{ session('success') }}</div>
        @endif

        <form class="challan-workspace" method="POST" action="{{ route('challan.store') }}">
            @csrf

            <section class="challan-form-card">
                <div class="top-grid">
                    <div class="field">
                        <label for="challan_no">Challan No</label>
                        <input id="challan_no" type="text" name="challan_no" value="{{ $nextChallanNo }}" readonly>
                    </div>

                    <div class="field">
                        <label for="challan_date">Date</label>
                        <input id="challan_date" type="text" value="{{ date('d-m-Y') }}" readonly>
                    </div>

                    <div class="field">
                        <label for="partySelect">Party</label>
                        <select name="party" id="partySelect" required>
                            <option value="">Select Party</option>
                            @foreach($parties as $party)
                                <option value="{{ $party->name }}">{{ $party->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="agentSelect">Agent</label>
                        <select name="agent" id="agentSelect">
                            <option value="">Select Agent</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->name }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="scan-grid">
                    <div class="scanner-card">
                        <div class="card-title">
                            <strong>Scan Barcode</strong>
                            <span class="pill">Camera</span>
                        </div>
                        <div id="reader"></div>
                    </div>

                    <div class="entry-card">
                        <div class="card-title">
                            <strong>Manual Entry</strong>
                            <span class="pill">Batch/Bale</span>
                        </div>
                        <div class="entry-stack">
                            <input type="text" id="baleInput" placeholder="Enter Bale No">
                            <input type="text" id="barcode" placeholder="Scan or Enter Batch No">
                        </div>
                        <div id="barcodeError" class="message-box"></div>
                    </div>
                </div>
            </section>

            <section class="items-column">
                <div class="items-card">
                    <div class="items-head">
                        <strong>Scanned Items</strong>
                        <span class="pill" id="itemCount">0 Items</span>
                    </div>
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
                </div>

                <div class="actions">
                    <button type="submit" class="submit-btn">Submit Challan</button>
                    <a href="/dashboard" class="secondary-btn">Dashboard</a>
                </div>
            </section>
        </form>
    </main>

    <div id="confirmModal" class="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
        <div class="confirm-box">
            <h2 id="confirmTitle">Remove Item?</h2>
            <p id="confirmMessage">Do you want to delete this row from the challan?</p>
            <div class="confirm-actions">
                <button type="button" class="modal-btn cancel" id="cancelConfirmBtn">Cancel</button>
                <button type="button" class="modal-btn danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
let scannedCodes = new Set();
let lastValidCode = null;
let rowIndex = 0;
let pendingDeleteButton = null;

function updateItemCount(){
const count = document.querySelectorAll("#productTable tbody tr").length;
document.getElementById("itemCount").innerText = `${count} ${count === 1 ? 'Item' : 'Items'}`;
}

function showMessage(message, type = 'error', duration = 4000){
const box = document.getElementById("barcodeError");
box.innerText = message;
box.classList.toggle('success', type === 'success');
box.style.display = 'block';
if(duration){
setTimeout(() => {
box.innerText = '';
box.style.display = 'none';
box.classList.remove('success');
}, duration);
}
}

function playBeep(){
document.getElementById("beepSound").play().catch(()=>{});
}

function onScanSuccess(decodedText){
if(decodedText===lastValidCode) return;

lastValidCode=decodedText;
document.getElementById('barcode').value=decodedText;
playBeep();
fetchProduct(decodedText);
}

const html5QrCode=new Html5Qrcode("reader");

Html5Qrcode.getCameras().then(devices=>{
if(devices.length){
let backCamera = devices.find(device =>
device.label.toLowerCase().includes('back')
);

let cameraId = backCamera ? backCamera.id : devices[0].id;

html5QrCode.start(
cameraId,
{fps:10, qrbox:250},
onScanSuccess
);
}
}).catch(() => {
showMessage('Camera permission not available. You can still enter batch no manually.', 'error', 6000);
});

function fetchProduct(batchNo){
if(!batchNo) return;

fetch("/fetch-product/"+batchNo)
.then(res=>res.json())
.then(data=>{
if(!data.status){
showMessage(data.message, 'error', 5000);
lastValidCode = null;
return;
}

document.getElementById("barcodeError").innerText = '';

if(scannedCodes.has(batchNo)){
showMessage('Batch already added to list!', 'error', 3000);
return;
}

document.getElementById("barcodeError").innerText = '';
scannedCodes.add(batchNo);
addProductRow(data);
showMessage('Product added to challan.', 'success', 1800);
});
}

function validateMeter(input){
let max=parseFloat(input.dataset.max);
let val=parseFloat(input.value)||0;

if(val>max){
showMessage("Meter exceed!", 'error', 3000);
input.value=max;
}
}

function addProductRow(data){
let row=document.createElement("tr");

row.innerHTML=`
<td><input name="items[${rowIndex}][batch_no]" value="${data.batch_no}"></td>
<td><input name="items[${rowIndex}][quality_no]" value="${data.quality_no}"></td>
<td><input name="items[${rowIndex}][mrp]" value="${data.mrp}"></td>
<td><input name="items[${rowIndex}][gross_qty]" value="${data.gross_qty}"></td>
<td><input name="items[${rowIndex}][w_flg_q]" value="${data.w_flg_q}"></td>
<td><input name="items[${rowIndex}][r_flg_q]" value="${data.r_flg_q}"></td>

<td>
<input type="number" step="0.01" 
name="items[${rowIndex}][meter]" 
value="${data.meter}" 
data-max="${data.meter}"
onchange="validateMeter(this)">
</td>

<td><input name="items[${rowIndex}][rate]" value="${data.rate}"></td>
<td><input name="items[${rowIndex}][bale_no]" value="${data.bale_no ?? ''}"></td>
<td><input name="items[${rowIndex}][mat_desc]" value="${data.mat_desc ?? ''}"></td>
<td><input name="items[${rowIndex}][remarks]" value="${data.remarks ?? ''}"></td>

<td>
<button type="button" class="delete-btn" onclick="deleteRow(this)">Delete</button>
</td>
`;

document.querySelector("#productTable tbody").appendChild(row);
rowIndex++;
updateItemCount();
}

$(document).ready(function(){
$('#partySelect').select2({width:'100%'});
$('#agentSelect').select2({width:'100%'});
});

function openDeleteConfirm(button){
pendingDeleteButton = button;
document.getElementById('confirmModal').classList.add('is-open');
}

function closeDeleteConfirm(){
pendingDeleteButton = null;
document.getElementById('confirmModal').classList.remove('is-open');
}

function deleteRow(button){
openDeleteConfirm(button);
}

document.getElementById('cancelConfirmBtn').addEventListener('click', closeDeleteConfirm);

document.getElementById('confirmDeleteBtn').addEventListener('click', function(){
if(!pendingDeleteButton) return;

let row = pendingDeleteButton.closest("tr");
let batchInput = row.querySelector('input[name*="[batch_no]"]');
let batchNo = batchInput ? batchInput.value : null;

if(batchNo){
scannedCodes.delete(batchNo);
}

row.remove();
document.getElementById('barcode').value = '';
lastValidCode = null;
updateItemCount();
closeDeleteConfirm();
});

document.getElementById('confirmModal').addEventListener('click', function(event){
if(event.target.id === 'confirmModal'){
closeDeleteConfirm();
}
});

const barcodeInput = document.getElementById('barcode');

barcodeInput.addEventListener('keydown', function(e){
if(e.key === 'Enter' || e.key === 'Tab'){
e.preventDefault();

let code = this.value.trim();

if(code){
let existingRows = document.querySelectorAll('input[name*="batch_no"]');
let alreadyExists = Array.from(existingRows).some(input => 
input.value.trim() === code
);

if(alreadyExists){
showMessage("Batch already added!", 'error', 3000);
this.value = '';
this.focus();
return;
}

lastValidCode = null;
fetchProduct(code);

setTimeout(() => {
this.value = '';
this.focus();
}, 300);
}
}
});

barcodeInput.addEventListener('blur', function() {
setTimeout(() => {
let code = barcodeInput.value.trim();
if (code && document.activeElement !== barcodeInput && code.length > 3) {
let existingRows = document.querySelectorAll('input[name*="batch_no"]');
let alreadyExists = Array.from(existingRows).some(input => 
input.value.trim() === code
);

if (!alreadyExists) {
lastValidCode = null;
fetchProduct(code);
}

setTimeout(() => {
barcodeInput.value = '';
barcodeInput.focus();
}, 300);
}
}, 150);
});

barcodeInput.addEventListener('input', function() {
document.getElementById("barcodeError").innerText = '';
});

function fetchBale(baleNo){
if(!baleNo) return;

fetch("/fetch-bale/"+baleNo)
.then(res=>res.json())
.then(data=>{
if(!data.status){
showMessage(data.message, 'error', 4000);
return;
}

data.data.forEach(item => {
if(scannedCodes.has(item.batch_no)){
return;
}

scannedCodes.add(item.batch_no);
addProductRow(item);
});
showMessage('Bale items added to challan.', 'success', 1800);
});
}

document.getElementById('baleInput').addEventListener('keydown', function(e){
if(e.key === 'Enter'){
e.preventDefault();

let bale = this.value.trim();

if(bale){
fetchBale(bale);

setTimeout(()=>{
this.value = '';
},300);
}
}
});

document.addEventListener('keydown', function(event){
if(event.key === 'Escape'){
closeDeleteConfirm();
}
});
    </script>
</body>
</html>
