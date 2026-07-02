<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Print Challans</title>

    @php
        $palette = $themePalette ?? \App\Support\ThemePalette::for(request('theme'));
    @endphp

    <style>
        @page {
            margin: 22px 24px;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: {{ $palette['ink'] }};
            background: {{ $palette['surface'] }};
        }

        .page {
            width: 100%;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .top-band {
            background: {{ $palette['brand'] }};
            color: #ffffff;
            padding: 14px 16px;
            border-radius: 6px 6px 0 0;
        }

        .brand-title {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: .5px;
            margin: 0;
        }

        .brand-subtitle {
            margin-top: 4px;
            font-size: 11px;
            color: #ffffff;
        }

        .meta-strip {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid {{ $palette['line'] }};
            border-top: 0;
        }

        .meta-strip td {
            padding: 10px 12px;
            border-right: 1px solid {{ $palette['line'] }};
            background: {{ $palette['surface2'] }};
            vertical-align: top;
        }

        .meta-strip td:last-child {
            border-right: 0;
        }

        .meta-label {
            display: block;
            color: {{ $palette['muted'] }};
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .meta-value {
            display: block;
            color: {{ $palette['ink'] }};
            font-size: 13px;
            font-weight: bold;
        }

        .section-title {
            margin: 14px 0 8px;
            padding: 8px 10px;
            color: {{ $palette['brandSoftText'] }};
            background: {{ $palette['brandSoft'] }};
            border: 1px solid {{ $palette['line'] }};
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid {{ $palette['line'] }};
        }

        .items th {
            padding: 8px 6px;
            background: {{ $palette['tableHead'] }};
            color: #ffffff;
            border: 1px solid {{ $palette['tableHeadBorder'] }};
            font-size: 10px;
            text-transform: uppercase;
            text-align: center;
        }

        .items td {
            padding: 7px 6px;
            border: 1px solid {{ $palette['line'] }};
            font-size: 10.5px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .items tbody tr:nth-child(even) td {
            background: {{ $palette['rowEven'] }};
        }

        .text-left {
            text-align: left !important;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .summary-table td {
            padding: 10px 12px;
            border: 1px solid {{ $palette['line'] }};
            background: {{ $palette['surface2'] }};
        }

        .summary-number {
            color: {{ $palette['brand'] }};
            font-size: 18px;
            font-weight: bold;
        }

        .signatures {
            width: 100%;
            border-collapse: collapse;
            margin-top: 34px;
        }

        .signatures td {
            width: 50%;
            padding-top: 24px;
            text-align: center;
            color: {{ $palette['muted'] }};
            font-size: 11px;
        }

        .signature-line {
            border-top: 1px solid {{ $palette['muted'] }};
            padding-top: 6px;
            margin: 0 28px;
        }

        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid {{ $palette['line'] }};
            color: {{ $palette['muted'] }};
            font-size: 10px;
            text-align: right;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="printAndClose()">
@foreach($challans as $challan)
    @php
        $gst = \App\Models\Party::where('name', $challan->party)->value('gst_no');
    @endphp

    <div class="page">
        <div class="top-band">
            <div class="brand-title">CHALLAN</div>
            <div class="brand-subtitle">Barcode Scanning System | Dispatch Document</div>
        </div>

        <table class="meta-strip">
            <tr>
                <td>
                    <span class="meta-label">Challan No</span>
                    <span class="meta-value">#{{ $challan->challan_no }}</span>
                </td>
                <td>
                    <span class="meta-label">Party</span>
                    <span class="meta-value">{{ $challan->party ?? '-' }}</span>
                </td>
                <td>
                    <span class="meta-label">Agent</span>
                    <span class="meta-value">{{ $challan->agent ?? '-' }}</span>
                </td>
                <td>
                    <span class="meta-label">GST No</span>
                    <span class="meta-value">{{ $gst ?: '-' }}</span>
                </td>
            </tr>
        </table>

        <div class="section-title">Product Details</div>

        <table class="items">
            <thead>
                <tr>
                    <th style="width:15%;">Batch</th>
                    <th style="width:14%;">Quality</th>
                    <th style="width:9%;">MRP</th>
                    <th style="width:10%;">Gross</th>
                    <th style="width:9%;">W</th>
                    <th style="width:9%;">R</th>
                    <th style="width:9%;">Rate</th>
                    <th style="width:25%;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($challan->items as $item)
                    <tr>
                        <td class="text-left">{{ $item->batch_no }}</td>
                        <td class="text-left">{{ $item->quality_no }}</td>
                        <td>{{ $item->mrp > 0 ? $item->mrp : '' }}</td>
                        <td>{{ $item->gross_qty }}</td>
                        <td>{{ number_format((float) $item->w_flg_q, 2) }}</td>
                        <td>{{ number_format((float) $item->r_flg_q, 2) }}</td>
                        <td>{{ $item->rate > 0 ? $item->rate : '' }}</td>
                        <td class="text-left">{{ $item->remarks ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary-table">
            <tr>
                <td>
                    <span class="meta-label">Total No. of Pieces</span>
                    <span class="summary-number">{{ $challan->items->count() }}</span>
                </td>
                <td>
                    <span class="meta-label">Generated On</span>
                    <span class="meta-value">{{ date('d-m-Y') }}</span>
                </td>
            </tr>
        </table>

        <table class="signatures">
            <tr>
                <td><div class="signature-line">Prepared By</div></td>
                <td><div class="signature-line">Authorized Signatory</div></td>
            </tr>
        </table>

        <div class="footer">
            This is a system generated challan from Barcode Scanning System.
        </div>
    </div>
@endforeach

<script>
function printAndClose() {
    window.print();
    window.onafterprint = function() {
        window.close();
    };
}
</script>
</body>
</html>
