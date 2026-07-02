<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Barcode Scanner</title>
    <link rel="icon" href="/favicon.ico">

    <style>
        * {
            box-sizing: border-box;
        }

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

        .product-page {
            width: min(100%, 1080px);
            margin: 0 auto;
            padding: 18px 14px 34px;
            height: calc(100vh - 64px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-hero {
            margin-bottom: 14px;
            padding: 18px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.12), rgba(37, 99, 235, 0.1)),
                #ffffff;
            box-shadow: 0 18px 45px rgba(16, 24, 40, 0.12);
        }

        .eyebrow {
            margin: 0 0 9px;
            color: #0f766e;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(26px, 8vw, 38px);
            line-height: 1.05;
            letter-spacing: 0;
        }

        .page-hero p {
            margin: 10px 0 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.55;
        }

        .form-shell {
            display: grid;
            gap: 12px;
            flex: 1 1 auto;
            min-height: 0;
        }

        .form-card,
        .summary-card {
            padding: 16px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
        }

        .form-card {
            min-height: 0;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .summary-card {
            overflow-y: auto;
        }

        .notice {
            margin: 0 0 14px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
            font-size: 14px;
            line-height: 1.4;
        }

        .notice ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-section {
            margin-bottom: 18px;
        }

        .form-section:last-of-type {
            margin-bottom: 0;
        }

        .section-heading {
            margin: 0 0 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
        }

        .section-heading span {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #0f766e;
            background: rgba(15, 118, 110, 0.1);
        }

        .field-grid {
            display: grid;
            gap: 12px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 13px;
            font-weight: 800;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            color: #101828;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        .hint {
            display: block;
            margin-top: 5px;
            color: #667085;
            font-size: 12px;
            line-height: 1.35;
        }

        .actions {
            position: sticky;
            bottom: 0;
            margin: 18px -16px -16px;
            padding: 12px 16px;
            border-top: 1px solid #d0d5dd;
            display: grid;
            gap: 10px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
        }

        .submit-btn,
        .secondary-btn {
            min-height: 50px;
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

        .summary-card h2 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .summary-list {
            display: grid;
            gap: 9px;
        }

        .summary-item {
            padding: 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #f7faf9;
        }

        .summary-item span {
            display: block;
            color: #667085;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .summary-item strong {
            display: block;
            margin-top: 4px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        @media (min-width: 760px) {
            .product-page {
                padding: 24px;
            }

            .form-shell {
                grid-template-columns: minmax(0, 1fr) 330px;
                align-items: start;
            }

            .form-card,
            .summary-card {
                max-height: 100%;
            }

            .field-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .field.full {
                grid-column: 1 / -1;
            }

            .actions {
                position: static;
                grid-template-columns: 1fr 1fr;
                margin: 18px 0 0;
                padding: 0;
                border-top: 0;
                background: transparent;
                backdrop-filter: none;
            }
        }
    </style>
</head>
<body>
    @section('page-title', 'Edit Product')
    @section('page-subtitle', 'Update barcode inventory item')
    @include('partials.app-menu')

    <main class="product-page">
        <section class="page-hero">
            <p class="eyebrow">Product master</p>
            <h1>Edit product {{ $product->batch_no }}.</h1>
            <p>Update product, bale, invoice, and quantity details without changing the overall barcode workflow.</p>
        </section>

        <section class="form-shell">
            <div class="form-card">
                @if ($errors->any())
                    <div class="notice">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-doc')</span>Core Details</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="batch_no">Batch No</label>
                                <input id="batch_no" type="text" name="batch_no" value="{{ old('batch_no', $product->batch_no) }}" required>
                            </div>

                            <div class="field">
                                <label for="quality_no">Quality No</label>
                                <input id="quality_no" type="text" name="quality_no" value="{{ old('quality_no', $product->quality_no) }}" required>
                            </div>

                            <div class="field">
                                <label for="mat_desc">Material Description</label>
                                <input id="mat_desc" type="text" name="mat_desc" value="{{ old('mat_desc', $product->mat_desc) }}">
                            </div>

                            <div class="field">
                                <label for="bale_no">Bale No</label>
                                <input id="bale_no" type="text" name="bale_no" value="{{ old('bale_no', $product->bale_no) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-chart')</span>Quantity and Rate</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="gross_qty">Gross Qty</label>
                                <input id="gross_qty" type="number" step="0.01" name="gross_qty" value="{{ old('gross_qty', $product->gross_qty) }}">
                            </div>

                            <div class="field">
                                <label for="meter">Meter / Net Qty</label>
                                <input id="meter" type="number" step="0.01" name="meter" value="{{ old('meter', $product->meter) }}">
                                <span class="hint">Remaining meter is calculated from meter minus used meter.</span>
                            </div>

                            <div class="field">
                                <label for="mrp">MRP</label>
                                <input id="mrp" type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp) }}">
                            </div>

                            <div class="field">
                                <label for="rate">Rate</label>
                                <input id="rate" type="number" step="0.01" name="rate" value="{{ old('rate', $product->rate) }}">
                            </div>

                            <div class="field">
                                <label for="w_flg_q">W Flag Q</label>
                                <input id="w_flg_q" type="number" step="0.01" name="w_flg_q" value="{{ old('w_flg_q', $product->w_flg_q) }}">
                            </div>

                            <div class="field">
                                <label for="r_flg_q">R Flag Q</label>
                                <input id="r_flg_q" type="number" step="0.01" name="r_flg_q" value="{{ old('r_flg_q', $product->r_flg_q) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-list')</span>Invoice and Notes</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="buyer_no">Buyer No</label>
                                <input id="buyer_no" type="text" name="buyer_no" value="{{ old('buyer_no', $product->buyer_no) }}">
                            </div>

                            <div class="field">
                                <label for="invoice_no">Invoice No</label>
                                <input id="invoice_no" type="text" name="invoice_no" value="{{ old('invoice_no', $product->invoice_no) }}">
                            </div>

                            <div class="field">
                                <label for="invoice_date">Invoice Date</label>
                                <input id="invoice_date" type="date" name="invoice_date" value="{{ old('invoice_date', $product->invoice_date) }}">
                            </div>

                            <div class="field">
                                <label for="remarks">Remarks</label>
                                <input id="remarks" type="text" name="remarks" value="{{ old('remarks', $product->remarks) }}">
                            </div>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="submit-btn">Update Product</button>
                        <a class="secondary-btn" href="{{ route('products.index') }}">Back to Product List</a>
                    </div>
                </form>
            </div>

            <aside class="summary-card">
                <h2>Current Snapshot</h2>
                <div class="summary-list">
                    <div class="summary-item"><span>Product ID</span><strong>{{ $product->id }}</strong></div>
                    <div class="summary-item"><span>Batch</span><strong>{{ $product->batch_no }}</strong></div>
                    <div class="summary-item"><span>Remaining Meter</span><strong>{{ number_format($product->remaining_meter, 2) }}</strong></div>
                    <div class="summary-item"><span>Used Meter</span><strong>{{ number_format($product->used_meter, 2) }}</strong></div>
                    <div class="summary-item"><span>Import Date</span><strong>{{ optional($product->created_at)->format('d-m-Y') }}</strong></div>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>
