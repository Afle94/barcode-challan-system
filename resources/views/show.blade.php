<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Challan - Barcode Scanner</title>
    <link rel="icon" href="/favicon.ico">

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

        .view-page {
            width: min(100%, 1160px);
            height: calc(100vh - 64px);
            margin: 0 auto;
            padding: 18px 14px 34px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-hero,
        .summary-card,
        .items-card,
        .mobile-card,
        .actions-card {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
        }

        .page-hero {
            flex: 0 0 auto;
            margin-bottom: 12px;
            padding: 18px;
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

        .content-grid {
            flex: 1 1 auto;
            min-height: 0;
            display: grid;
            gap: 12px;
            overflow: hidden;
        }

        .left-column,
        .items-column {
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-card h2,
        .items-head strong {
            margin: 0;
            font-size: 17px;
        }

        .summary-grid {
            display: grid;
            gap: 9px;
            margin-top: 12px;
        }

        .info-box {
            padding: 10px;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            background: #f7faf9;
        }

        .info-box span {
            display: block;
            color: #667085;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .info-box strong {
            display: block;
            margin-top: 4px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .actions-card {
            padding: 12px;
            display: grid;
            gap: 9px;
        }

        .btn {
            min-height: 46px;
            padding: 0 14px;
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

        .btn.pdf {
            background: #dc2626;
        }

        .btn.secondary {
            color: #344054;
            background: #ffffff;
            border: 1px solid #d0d5dd;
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #f7faf9;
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

        .table-wrapper {
            flex: 1 1 auto;
            min-height: 0;
            overflow: auto;
        }

        table {
            width: 100%;
            min-width: 820px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        th,
        td {
            padding: 11px 10px;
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

        .mobile-list {
            display: none;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            gap: 10px;
            padding-right: 2px;
        }

        .mobile-card {
            padding: 13px;
        }

        .mobile-card strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .mobile-data {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .data-item {
            padding: 9px;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            background: #f7faf9;
        }

        .data-item span {
            display: block;
            color: #667085;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .data-item b {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        @media (min-width: 860px) {
            .view-page {
                padding: 24px;
            }

            .content-grid {
                grid-template-columns: 320px minmax(0, 1fr);
            }
        }

        @media (max-width: 859px) {
            .content-grid {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .items-card {
                display: none;
            }

            .mobile-list {
                display: grid;
                flex: 0 0 auto;
                overflow: visible;
            }
        }

        @media (max-width: 420px) {
            .mobile-data {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                overflow: visible;
                background: #ffffff;
            }

            .bs-topbar,
            .bs-drawer,
            .bs-drawer-scrim,
            .actions-card {
                display: none !important;
            }

            .view-page {
                height: auto;
                padding: 0;
            }

            .content-grid {
                display: block;
                overflow: visible;
            }

            .items-card {
                display: block;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    @section('page-title', 'View Challan')
    @section('page-subtitle', 'Challan details')
    @include('partials.app-menu')

    @php
        $gst = \App\Models\Party::where('name', $challan->party)->value('gst_no');
    @endphp

    <main class="view-page">
        <section class="page-hero">
            <p class="eyebrow">Challan details</p>
            <h1>Challan #{{ $challan->challan_no }}</h1>
            <p>Review party, agent, GST, and product item details before printing or downloading PDF.</p>
        </section>

        <section class="content-grid">
            <aside class="left-column">
                <div class="summary-card">
                    <h2>Summary</h2>
                    <div class="summary-grid">
                        <div class="info-box"><span>Challan No</span><strong>{{ $challan->challan_no }}</strong></div>
                        <div class="info-box"><span>Party</span><strong>{{ $challan->party }}</strong></div>
                        <div class="info-box"><span>Agent</span><strong>{{ $challan->agent ?: '-' }}</strong></div>
                        <div class="info-box"><span>GST No</span><strong>{{ $gst ?: '-' }}</strong></div>
                        <div class="info-box"><span>Total Items</span><strong>{{ $challan->items->count() }}</strong></div>
                    </div>
                </div>

                <div class="actions-card">
                    <a href="{{ route('print', $challan->id) }}" target="_blank" class="btn">Print</a>
                    <a href="{{ route('challanpdf', $challan->id) }}" class="btn pdf">Download PDF</a>
                    <a href="/challans" class="btn secondary">Back to Challan List</a>
                </div>
            </aside>

            <section class="items-column">
                <div class="items-card">
                    <div class="items-head">
                        <strong>Product Details</strong>
                        <span class="pill">{{ $challan->items->count() }} Items</span>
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($challan->items as $item)
                                    <tr>
                                        <td>{{ $item->batch_no }}</td>
                                        <td>{{ $item->quality_no }}</td>
                                        <td>{{ $item->mrp }}</td>
                                        <td>{{ $item->gross_qty }}</td>
                                        <td>{{ $item->w_flg_q }}</td>
                                        <td>{{ $item->r_flg_q }}</td>
                                        <td>{{ $item->meter }}</td>
                                        <td>{{ $item->rate }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mobile-list">
                    @foreach($challan->items as $item)
                        <article class="mobile-card">
                            <strong>{{ $item->batch_no }}</strong>
                            <div class="mobile-data">
                                <div class="data-item"><span>Quality</span><b>{{ $item->quality_no }}</b></div>
                                <div class="data-item"><span>MRP</span><b>{{ $item->mrp }}</b></div>
                                <div class="data-item"><span>Gross</span><b>{{ $item->gross_qty }}</b></div>
                                <div class="data-item"><span>Meter</span><b>{{ $item->meter }}</b></div>
                                <div class="data-item"><span>Rate</span><b>{{ $item->rate }}</b></div>
                                <div class="data-item"><span>Flags</span><b>W: {{ $item->w_flg_q }} | R: {{ $item->r_flg_q }}</b></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </section>
    </main>
</body>
</html>
