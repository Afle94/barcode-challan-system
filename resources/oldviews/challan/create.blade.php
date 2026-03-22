<!DOCTYPE html>
<html>
<head>
    <title>Create Challan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ZXING -->
    <script src="https://unpkg.com/@zxing/library@latest"></script>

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

        #video{
            width:100%;
            max-height:350px;
            border:3px solid #4da6ff;
            border-radius:8px;
        }

        table{
            width:100%;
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

        @media(max-width:768px){
            table{
                font-size:12px;
            }
            th, td{
                padding:5px;
            }
            #video{
                max-height:250px;
            }
        }

    </style>
</head>
<body>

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

<input type="text" name="party" placeholder="Enter Party Name" required>
<input type="text" name="agent" placeholder="Enter Agent Name">

<h3>Scan Barcode</h3>

<select id="cameraSelect"></select>
<video id="video"></video>

<input type="text" id="barcode" placeholder="Scanned Barcode" readonly>

<table id="productTable">
    <thead>
        <tr>
            <th>Batch</th>
            <th>Quality</th>
            <th>Gross</th>
            <th>W</th>
            <th>R</th>
            <th>Meter</th>
            <th>Rate</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<button type="submit" class="btn">Submit Challan</button>

</form>
</div>

<script>

let scannedCodes = new Set();
let lastValidCode = null;

const hints = new Map();
hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, [
    ZXing.BarcodeFormat.CODE_128,
    ZXing.BarcodeFormat.EAN_13
]);

const codeReader = new ZXing.BrowserMultiFormatReader(hints);

const videoElement = document.getElementById('video');
const cameraSelect = document.getElementById('cameraSelect');

window.addEventListener('load', function () {

    codeReader.listVideoInputDevices()
    .then(videoInputDevices => {

        cameraSelect.innerHTML = "";

        videoInputDevices.forEach(device => {
            const option = document.createElement('option');
            option.value = device.deviceId;
            option.text = device.label || `Camera ${cameraSelect.length+1}`;
            cameraSelect.appendChild(option);
        });

        const backCamera = videoInputDevices.find(device =>
            device.label.toLowerCase().includes('back')
        );

        const selectedDeviceId = backCamera
            ? backCamera.deviceId
            : videoInputDevices[0].deviceId;

        cameraSelect.value = selectedDeviceId;
        startScanner(selectedDeviceId);

        cameraSelect.onchange = () => {
            startScanner(cameraSelect.value);
        };

    });

});

function startScanner(deviceId){
    codeReader.reset();

    codeReader.decodeFromVideoDevice(deviceId, videoElement, (result, err) => {

        if (result) {

            let code = result.getText().trim();

            if(code === lastValidCode) return;

            lastValidCode = code;

            document.getElementById('barcode').value = code;

            fetchProduct(code);
        }

    });
}

// ---------------- FETCH PRODUCT ----------------

function fetchProduct(batchNo){

    if(!batchNo) return;
    if(scannedCodes.has(batchNo)) return;

    scannedCodes.add(batchNo);

    fetch("{{('/fetch-product') }}/" + batchNo)
    .then(res => res.json())
    .then(data => {

        if(!data){
            console.log("Product not found");
            return;
        }

        addProductRow(data);
    })
    .catch(err => console.error(err));
}

// ---------------- ADD ROW ----------------

function addProductRow(data){

    
    let row = `
    <tr>
        <td>${data.batch_no}
            <input type="hidden" name="items[][batch_no]" value="${data.batch_no}">
        </td>
        <td>${data.quality_no}
            <input type="hidden" name="items[][quality_no]" value="${data.quality_no}">
        </td>
        <td>${data.gross_qty}
            <input type="hidden" name="items[][gross_qty]" value="${data.gross_qty}">
        </td>
        <td>${data.w_flg_q}
            <input type="hidden" name="items[][w_flg_q]" value="${data.w_flg_q}">
        </td>
        <td>${data.r_flg_q}
            <input type="hidden" name="items[][r_flg_q]" value="${data.r_flg_q}">
        </td>
        <td>${data.meter}
            <input type="hidden" name="items[][meter]" value="${data.meter}">
        </td>
        <td>${data.rate}
            <input type="hidden" name="items[][rate]" value="${data.rate}">
        </td>
    </tr>
    `;

    document.querySelector('#productTable tbody')
        .insertAdjacentHTML('beforeend', row);
}

</script>

</body>
</html>