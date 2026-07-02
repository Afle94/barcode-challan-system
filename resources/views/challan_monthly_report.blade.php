@php
    $palette = $themePalette ?? \App\Support\ThemePalette::for(request('theme'));
@endphp
<table border="0" style="border-collapse:collapse; width:100%; font-family:Arial, sans-serif; font-size:12px;">
    <tr>
        <td colspan="6"></td>
        <td colspan="8" style="background:{{ $palette['excelTitle'] }}; color:#ffffff; text-align:center; font-size:18px; font-weight:bold; padding:14px; border:2px solid {{ $palette['line'] }};">
            Monthly Challan Reports
        </td>
    </tr>
    <tr>
        <td colspan="6"></td>
        <td colspan="8" style="background:{{ $palette['excelSubtitle'] }}; color:{{ $palette['ink'] }}; text-align:center; font-weight:bold; padding:10px; border-left:2px solid {{ $palette['line'] }}; border-right:2px solid {{ $palette['line'] }};">
            From: {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }} To: {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
        </td>
    </tr>
    <tr>
        <td colspan="12" style="height:12px;"></td>
    </tr>

    @foreach($Challans as $challan)
        <tr>
            <td colspan="6"></td>
            <td colspan="8" style="background:{{ $palette['brandSoft'] }}; color:{{ $palette['ink'] }}; font-weight:bold; padding:8px 10px; border:2px solid {{ $palette['line'] }}; border-bottom:1px solid {{ $palette['line'] }};">
                Challan No : {{ $challan->challan_no }}
            </td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="8" style="padding:8px 10px; border-left:2px solid {{ $palette['line'] }}; border-right:2px solid {{ $palette['line'] }};">
                <strong>Party :</strong> {{ $challan->party }}
            </td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="8" style="padding:8px 10px; border-left:2px solid {{ $palette['line'] }}; border-right:2px solid {{ $palette['line'] }};">
                <strong>Agent :</strong> {{ $challan->agent }}
            </td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="8" style="padding:8px 10px; border-left:2px solid {{ $palette['line'] }}; border-right:2px solid {{ $palette['line'] }}; border-bottom:2px solid {{ $palette['line'] }};">
                <strong>GST NO :</strong> {{ $challan->gst_no ?? '' }}
            </td>
        </tr>

        <tr>
            <td colspan="6"></td>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">Batch</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">Quality</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">MRP</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">Gross</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">W</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">R</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">Meter</th>
            <th style="background:{{ $palette['tableHead'] }}; color:#ffffff; padding:8px; text-align:center; border:2px solid {{ $palette['line'] }};">Rate</th>
        </tr>

        @foreach($challan->items as $item)
        <tr>
            <td colspan="6"></td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->batch_no }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->quality_no }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->mrp }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->gross_qty }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->w_flg_q }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->r_flg_q }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->meter }}</td>
            <td style="padding:7px 8px; border:1px solid {{ $palette['line'] }};">{{ $item->rate }}</td>
        </tr>
        @endforeach

        <tr>
            <td colspan="6"></td>
            <td colspan="8" style="height:16px; border-top:3px solid {{ $palette['line'] }}; border-left:2px solid {{ $palette['line'] }}; border-right:2px solid {{ $palette['line'] }}; border-bottom:2px solid {{ $palette['line'] }};"></td>
        </tr>
        <tr>
            <td colspan="14" style="height:10px;"></td>
        </tr>
    @endforeach
</table>
