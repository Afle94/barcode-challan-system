<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Barcode Scanner</title>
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
            font-size: 14px;
            line-height: 1.4;
        }

        .notice.success {
            color: #027a48;
            background: #ecfdf3;
            border: 1px solid #abefc6;
        }

        .notice.error {
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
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

        .field {
            min-width: 0;
            position: relative;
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

        .combo {
            position: relative;
        }

        .combo input {
            padding-right: 42px;
        }

        .combo-toggle {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #0f766e;
            background: rgba(15, 118, 110, 0.1);
            cursor: pointer;
            font-size: 16px;
            font-weight: 900;
        }

        .combo-list {
            position: absolute;
            z-index: 30;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            max-height: 210px;
            overflow-y: auto;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            display: none;
            background: #ffffff;
            box-shadow: 0 20px 38px rgba(16, 24, 40, 0.18);
        }

        .combo.is-open .combo-list {
            display: block;
        }

        .combo-option,
        .combo-empty {
            width: 100%;
            min-height: 38px;
            padding: 9px 12px;
            border: 0;
            border-bottom: 1px solid #eaecf0;
            display: block;
            color: #101828;
            background: #ffffff;
            text-align: left;
            font-size: 13px;
        }

        .combo-option {
            cursor: pointer;
        }

        .combo-option:last-child,
        .combo-empty:last-child {
            border-bottom: 0;
        }

        .combo-option:hover,
        .combo-option.is-active {
            color: var(--bs-option-hover-text, #ffffff);
            background: var(--bs-option-hover, #0f766e);
        }

        .combo-empty {
            color: #667085;
            cursor: default;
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

        .summary-step {
            min-height: 48px;
            padding: 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f7faf9;
        }

        .step-no {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            font-size: 12px;
            font-weight: 900;
        }

        .summary-step strong {
            display: block;
            font-size: 14px;
        }

        .summary-step span {
            display: block;
            color: #667085;
            font-size: 12px;
            margin-top: 2px;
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
    @section('page-title', 'Create Product')
    @section('page-subtitle', 'Add barcode inventory item')
    @include('partials.app-menu')

    <main class="product-page">
        <section class="page-hero">
            <p class="eyebrow">Product master</p>
            <h1>Create product for barcode workflow.</h1>
            <p>Add product, bale, invoice, and quantity details. Required fields are kept near the top for faster mobile entry.</p>
        </section>

        <section class="form-shell">
            <div class="form-card">
                @if(session('success'))
                    <div class="notice success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="notice error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('products.store') }}">
                    @csrf

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-doc')</span>Core Details</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="batch_no">Batch No</label>
                                <div class="combo" data-combo data-options='@json($batches->values(), JSON_HEX_APOS)'>
                                    <input id="batch_no" name="batch_no" value="{{ old('batch_no') }}" placeholder="Search or type batch no" autocomplete="off" required>
                                    <button class="combo-toggle" type="button" aria-label="Show batch list">v</button>
                                    <div class="combo-list" role="listbox"></div>
                                </div>
                                <span class="hint">Batch no must be unique.</span>
                            </div>

                            <div class="field">
                                <label for="quality_no">Quality</label>
                                <div class="combo" data-combo data-options='@json($qualities->values(), JSON_HEX_APOS)'>
                                    <input id="quality_no" name="quality_no" value="{{ old('quality_no') }}" placeholder="Search or type quality" autocomplete="off" required>
                                    <button class="combo-toggle" type="button" aria-label="Show quality list">v</button>
                                    <div class="combo-list" role="listbox"></div>
                                </div>
                            </div>

                            <div class="field">
                                <label for="mat_desc">Material</label>
                                <div class="combo" data-combo data-options='@json($materials->values(), JSON_HEX_APOS)'>
                                    <input id="mat_desc" name="mat_desc" value="{{ old('mat_desc') }}" placeholder="Search or type material" autocomplete="off" required>
                                    <button class="combo-toggle" type="button" aria-label="Show material list">v</button>
                                    <div class="combo-list" role="listbox"></div>
                                </div>
                            </div>

                            <div class="field">
                                <label for="bale_no">Bale No</label>
                                <input id="bale_no" type="text" name="bale_no" value="{{ old('bale_no') }}" placeholder="Enter bale no">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-chart')</span>Quantity and Rate</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="gross_qty">Gross Qty</label>
                                <input id="gross_qty" type="number" step="0.01" name="gross_qty" value="{{ old('gross_qty') }}" placeholder="0.00" required>
                            </div>

                            <div class="field">
                                <label for="meter">Meter</label>
                                <input id="meter" type="number" step="0.01" name="meter" value="{{ old('meter') }}" placeholder="0.00" required>
                            </div>

                            <div class="field">
                                <label for="mrp">MRP</label>
                                <input id="mrp" type="number" step="0.01" name="mrp" value="{{ old('mrp') }}" placeholder="0.00">
                            </div>

                            <div class="field">
                                <label for="rate">Rate</label>
                                <input id="rate" type="number" step="0.01" name="rate" value="{{ old('rate') }}" placeholder="0.00">
                            </div>

                            <div class="field">
                                <label for="w_flg_q">W Flag Q</label>
                                <input id="w_flg_q" type="number" step="0.01" name="w_flg_q" value="{{ old('w_flg_q') }}" placeholder="0.00">
                            </div>

                            <div class="field">
                                <label for="r_flg_q">R Flag Q</label>
                                <input id="r_flg_q" type="number" step="0.01" name="r_flg_q" value="{{ old('r_flg_q') }}" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-heading"><span>@include('partials.dashboard-icon-list')</span>Invoice Details</h2>
                        <div class="field-grid">
                            <div class="field">
                                <label for="buyer_no">Buyer No</label>
                                <input id="buyer_no" type="text" name="buyer_no" value="{{ old('buyer_no') }}" placeholder="Enter buyer no">
                            </div>

                            <div class="field">
                                <label for="invoice_no">Invoice No</label>
                                <input id="invoice_no" type="text" name="invoice_no" value="{{ old('invoice_no') }}" placeholder="Enter invoice no">
                            </div>

                            <div class="field">
                                <label for="invoice_date">Invoice Date</label>
                                <input id="invoice_date" type="date" name="invoice_date" value="{{ old('invoice_date') }}">
                            </div>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="submit-btn">Save Product</button>
                        <a class="secondary-btn" href="{{ route('products.index') }}">View Product List</a>
                    </div>
                </form>
            </div>

            <aside class="summary-card">
                <h2>Entry Flow</h2>
                <div class="summary-list">
                    <div class="summary-step"><span class="step-no">1</span><strong>Core data<span>Batch, quality, material, bale.</span></strong></div>
                    <div class="summary-step"><span class="step-no">2</span><strong>Stock values<span>Gross quantity, meter, rate.</span></strong></div>
                    <div class="summary-step"><span class="step-no">3</span><strong>Invoice link<span>Buyer and invoice tracking.</span></strong></div>
                </div>
            </aside>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-combo]').forEach((combo) => {
            const input = combo.querySelector('input');
            const toggle = combo.querySelector('.combo-toggle');
            const list = combo.querySelector('.combo-list');
            const options = JSON.parse(combo.dataset.options || '[]')
                .filter((value) => value !== null && value !== undefined && String(value).trim() !== '')
                .map((value) => String(value));
            let activeIndex = -1;

            function filteredOptions() {
                const term = input.value.trim().toLowerCase();
                return options
                    .filter((value) => !term || value.toLowerCase().includes(term))
                    .slice(0, 80);
            }

            function render() {
                const matches = filteredOptions();
                activeIndex = Math.min(activeIndex, matches.length - 1);
                list.innerHTML = '';

                if (!matches.length) {
                    const empty = document.createElement('div');
                    empty.className = 'combo-empty';
                    empty.textContent = 'No matching values';
                    list.appendChild(empty);
                    return;
                }

                matches.forEach((value, index) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'combo-option' + (index === activeIndex ? ' is-active' : '');
                    option.textContent = value;
                    option.addEventListener('mousedown', (event) => {
                        event.preventDefault();
                        input.value = value;
                        closeList();
                    });
                    list.appendChild(option);
                });
            }

            function openList() {
                render();
                combo.classList.add('is-open');
            }

            function closeList() {
                combo.classList.remove('is-open');
                activeIndex = -1;
            }

            input.addEventListener('focus', openList);
            input.addEventListener('input', openList);
            toggle.addEventListener('click', () => {
                combo.classList.contains('is-open') ? closeList() : openList();
                input.focus();
            });

            input.addEventListener('keydown', (event) => {
                const matches = filteredOptions();

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    activeIndex = Math.min(activeIndex + 1, matches.length - 1);
                    openList();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    activeIndex = Math.max(activeIndex - 1, 0);
                    openList();
                }

                if (event.key === 'Enter' && combo.classList.contains('is-open') && activeIndex >= 0 && matches[activeIndex]) {
                    event.preventDefault();
                    input.value = matches[activeIndex];
                    closeList();
                }

                if (event.key === 'Escape') {
                    closeList();
                }
            });

            document.addEventListener('click', (event) => {
                if (!combo.contains(event.target)) {
                    closeList();
                }
            });
        });
    </script>
</body>
</html>
