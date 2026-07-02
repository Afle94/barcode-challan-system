<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Challan - Barcode Scanner</title>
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

        .message-box {
            display: none;
            flex: 0 0 auto;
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

        .challan-workspace {
            flex: 1 1 auto;
            min-height: 0;
            display: grid;
            gap: 12px;
            overflow: hidden;
        }

        .challan-form-card {
            min-height: 0;
            padding: 14px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .items-column {
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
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

        .scanner-card {
            padding: 14px;
            margin-top: 12px;
        }

        .card-title,
        .items-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .card-title {
            margin-bottom: 10px;
        }

        .card-title strong,
        .items-head strong {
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

        .scanner-actions {
            display: grid;
            gap: 10px;
        }

        #reader {
            display: none;
            width: 100%;
            min-height: 230px;
            margin-top: 10px;
            overflow: hidden;
            border: 1px solid rgba(15, 118, 110, 0.45);
            border-radius: 8px;
            background: #071a1d;
            box-shadow: inset 0 0 40px rgba(15, 118, 110, 0.16);
        }

        #reader.is-open {
            display: block;
        }

        .items-card {
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .items-head {
            flex: 0 0 auto;
            padding: 12px 14px;
            border-bottom: 1px solid #d0d5dd;
            background: #f7faf9;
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

        .btn {
            min-height: 44px;
            padding: 0 16px;
            border: 0;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            cursor: pointer;
            font-size: 14px;
            font-weight: 900;
            text-decoration: none;
        }

        .btn.secondary {
            color: #344054;
            background: #ffffff;
            border: 1px solid #d0d5dd;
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

        .actions .btn {
            min-width: 150px;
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

        @media (min-width: 860px) {
            .challan-page {
                padding: 18px 24px;
            }

            .challan-workspace {
                grid-template-columns: 420px minmax(0, 1fr);
            }

            .top-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 859px) {
            .challan-workspace {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .challan-form-card {
                overflow: visible;
            }

            .items-column {
                flex: 0 0 auto;
            }

            .items-card {
                min-height: 330px;
                flex: 0 0 auto;
            }

            .actions {
                padding: 0;
                border: 0;
                background: transparent;
                box-shadow: none;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @section('page-title', 'Edit Challan')
    @section('page-subtitle', 'Update scanned dispatch')
    @include('partials.app-menu')

    <audio id="beepSound">
        <source src="/sound/beep.mp3" type="audio/mpeg">
    </audio>

    <main class="challan-page">
        <section class="page-hero">
            <p class="eyebrow">Challan workflow</p>
            <h1>Edit challan #{{ $challan->challan_no }}.</h1>
            <p>Update party, agent, GST, existing items, or add more scanned items carefully.</p>
        </section>

        @if(session('error'))
            <div class="message-box" style="display:block;">{{ session('error') }}</div>
        @endif

        <form class="challan-workspace" method="POST" action="{{ route('challan.update', $challan->id) }}">
            @csrf

            <section class="challan-form-card">
                <div class="top-grid">
                    <div class="field">
                        <label for="challan_no">Challan No</label>
                        <input id="challan_no" type="text" name="challan_no" value="{{ $challan->challan_no }}" readonly>
                    </div>

                    <div class="field">
                        <label for="gst_no">GST No</label>
                        <input type="text" id="gst_no" value="{{ $challan->gst_no }}" readonly>
                    </div>

                    <div class="field">
                        <label for="partySelect">Party</label>
                        <select name="party" id="partySelect" required>
                            <option value="">Select Party</option>
                            @foreach($parties as $party)
                                <option value="{{ $party->name }}" {{ $challan->party == $party->name ? 'selected' : '' }}>{{ $party->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="agentSelect">Agent</label>
                        <select name="agent" id="agentSelect">
                            <option value="">Select Agent</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->name }}" {{ $challan->agent == $agent->name ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="scanner-card">
                    <div class="card-title">
                        <strong>Add Item By Scan</strong>
                        <span class="pill">Optional</span>
                    </div>
                    <div class="scanner-actions">
                        <input type="text" id="barcodeInput" placeholder="Camera scan result" readonly>
                        <button type="button" class="btn" onclick="startScanner()">Start Camera Scanner</button>
                    </div>
                    <div id="reader"></div>
                    <div id="scanMessage" class="message-box"></div>
                </div>
            </section>

            <section class="items-column">
                <div class="items-card">
                    <div class="items-head">
                        <strong>Product Details</strong>
                        <span class="pill" id="itemCount">{{ $challan->items->count() }} Items</span>
                    </div>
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
                                        <td><input type="text" name="items[{{ $item->id }}][batch_no]" value="{{ $item->batch_no }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][quality_no]" value="{{ $item->quality_no }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][mrp]" value="{{ $item->mrp }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][gross_qty]" value="{{ $item->gross_qty }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][w_flg_q]" value="{{ $item->w_flg_q }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][r_flg_q]" value="{{ $item->r_flg_q }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][meter]" value="{{ $item->meter }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][rate]" value="{{ $item->rate }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][bale_no]" value="{{ $item->bale_no }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][mat_desc]" value="{{ $item->mat_desc }}"></td>
                                        <td><input type="text" name="items[{{ $item->id }}][remarks]" value="{{ $item->remarks }}"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn">Update Challan</button>
                    <a href="/challans" class="btn secondary">Challan List</a>
                </div>
            </section>
        </form>
    </main>

    <script>
let scanner = null;

function showScanMessage(message, type = 'error', duration = 4000) {
    const box = document.getElementById('scanMessage');
    box.innerText = message;
    box.classList.toggle('success', type === 'success');
    box.style.display = 'block';
    if (duration) {
        setTimeout(() => {
            box.innerText = '';
            box.style.display = 'none';
            box.classList.remove('success');
        }, duration);
    }
}

function updateItemCount() {
    const count = document.querySelectorAll('#product-table tr').length;
    document.getElementById('itemCount').innerText = `${count} ${count === 1 ? 'Item' : 'Items'}`;
}

function appendNewItem(data) {
    let table = document.getElementById("product-table");
    let row = document.createElement("tr");

    row.innerHTML = `
<td><input type="text" name="new_items[][batch_no]" value="${data.batch_no}"></td>
<td><input type="text" name="new_items[][quality_no]" value="${data.quality_no}"></td>
<td><input type="text" name="new_items[][mrp]" value="${data.mrp}"></td>
<td><input type="text" name="new_items[][gross_qty]" value="${data.gross_qty}"></td>
<td><input type="text" name="new_items[][w_flg_q]" value="${data.w_flg_q}"></td>
<td><input type="text" name="new_items[][r_flg_q]" value="${data.r_flg_q}"></td>
<td><input type="text" name="new_items[][meter]" value="${data.meter}"></td>
<td><input type="text" name="new_items[][rate]" value="${data.rate}"></td>
<td><input type="text" name="new_items[][bale_no]" value="${data.bale_no ?? ''}"></td>
<td><input type="text" name="new_items[][mat_desc]" value="${data.mat_desc ?? ''}"></td>
<td><input type="text" name="new_items[][remarks]" value="${data.remarks ?? ''}"></td>
`;

    table.appendChild(row);
    updateItemCount();
}

function startScanner() {
    document.getElementById('reader').classList.add('is-open');

    if (!scanner) {
        scanner = new Html5Qrcode("reader");
    }

    scanner.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        function(decodedText) {
            document.getElementById("barcodeInput").value = decodedText;
            document.getElementById("beepSound").play().catch(() => {});

            fetch("{{ url('/fetch-product/') }}/" + decodedText)
                .then(res => res.json())
                .then(data => {
                    if (!data.status) {
                        showScanMessage(data.message || 'Product not found.', 'error', 4000);
                        return;
                    }

                    appendNewItem(data);
                    showScanMessage('Product added to challan.', 'success', 1800);
                });
        }
    ).catch(() => {
        showScanMessage('Camera permission not available.', 'error', 5000);
    });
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

    function loadGST() {
        let partyName = $('#partySelect').val();
        if (!partyName) return;

        fetch("/get-party-gst/" + partyName)
            .then(res => res.json())
            .then(data => {
                document.getElementById('gst_no').value = data.gst_no;
            });
    }

    loadGST();

    $('#partySelect').on('change', function() {
        loadGST();
    });
});
    </script>
</body>
</html>
