<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challan Item List - Barcode Scanner</title>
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

        button,
        input,
        select {
            font: inherit;
        }

        .items-page {
            width: min(100%, 1280px);
            height: calc(100vh - 64px);
            margin: 0 auto;
            padding: 18px 14px 34px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-hero,
        .toolbar,
        .stats-card,
        .table-card,
        .mobile-card,
        .pagination-card {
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

        .stats-grid {
            flex: 0 0 auto;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 12px;
        }

        .toolbar {
            flex: 0 0 auto;
            margin-bottom: 12px;
            padding: 14px;
        }

        .filter-form {
            display: grid;
            gap: 10px;
        }

        .filter-form label {
            display: block;
            margin-bottom: 6px;
            color: #344054;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            color: #101828;
            background: #ffffff;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        .btn {
            min-height: 44px;
            padding: 0 13px;
            border: 0;
            border-radius: 8px;
            display: inline-grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            cursor: pointer;
            font-size: 14px;
            font-weight: 900;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn.secondary {
            color: #344054;
            background: #ffffff;
            border: 1px solid #d0d5dd;
        }

        .stats-card {
            padding: 12px;
        }

        .stats-card span {
            display: block;
            color: #667085;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .stats-card strong {
            display: block;
            margin-top: 5px;
            font-size: 22px;
            line-height: 1;
        }

        .table-card {
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .table-scroll {
            height: 100%;
            overflow: auto;
        }

        table {
            width: 100%;
            min-width: 1180px;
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

        tbody tr:hover td {
            background: rgba(15, 118, 110, 0.05);
        }

        .challan-link {
            color: #2563eb;
            font-weight: 900;
            text-decoration: none;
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

        .mobile-card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 10px;
        }

        .mobile-title strong {
            display: block;
            font-size: 16px;
            line-height: 1.2;
        }

        .mobile-title span {
            display: block;
            margin-top: 3px;
            color: #667085;
            font-size: 12px;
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

        .data-item strong {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .mobile-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 10px;
        }

        .mini-btn {
            min-height: 36px;
            padding: 0 10px;
            border: 0;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: #2563eb;
            cursor: pointer;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
        }

        .empty-state {
            padding: 28px 16px;
            text-align: center;
            color: #667085;
        }

        .pagination-card {
            flex: 0 0 auto;
            margin-top: 12px;
            padding: 12px;
        }

        .custom-pagination {
            display: flex;
            gap: 8px;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .custom-pagination li {
            list-style: none;
        }

        .custom-pagination li a {
            min-width: 38px;
            height: 38px;
            padding: 0 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #344054;
            background: #ffffff;
            text-decoration: none;
            font-weight: 900;
        }

        .custom-pagination li.active a {
            color: #ffffff;
            background: #0f766e;
            border-color: #0f766e;
        }

        .custom-pagination li.disabled span {
            min-width: 38px;
            height: 38px;
            padding: 0 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #98a2b3;
            background: #f7faf9;
            font-weight: 900;
        }

        .pagination-summary {
            margin: 10px 0 0;
            color: #667085;
            text-align: center;
            font-size: 13px;
            font-weight: 800;
        }

        @media (min-width: 760px) {
            .items-page {
                padding: 24px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .filter-form {
                grid-template-columns: repeat(4, minmax(150px, 1fr)) repeat(2, auto);
                align-items: end;
            }
        }

        @media (max-width: 899px) {
            .table-card {
                display: none;
            }

            .mobile-list {
                display: grid;
            }
        }

        @media (max-width: 420px) {
            .stats-grid,
            .mobile-data,
            .mobile-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @section('page-title', 'Challan Item List')
    @section('page-subtitle', 'Item-level dispatch history')
    @include('partials.app-menu')

    @php
        $visibleItemCount = $challans->sum(function ($challan) {
            return $challan->items->count();
        });
    @endphp

    <main class="items-page">
        <section class="page-hero">
            <p class="eyebrow">Dispatch item history</p>
            <h1>Challan item list.</h1>
            <p>Review item-level batches, quantities, rates, party, agent, and challan references in one place.</p>
        </section>

        <section class="toolbar" aria-label="Challan item filters">
            <form method="GET" action="{{ route('challan.index') }}" class="filter-form">
                <div>
                    <label for="search">Search</label>
                    <input id="search" type="text" name="search" placeholder="Challan, party, batch, quality" value="{{ request('search') }}">
                </div>
                <div>
                    <label for="party">Party</label>
                    <input id="party" type="text" name="party" placeholder="Exact party" value="{{ request('party') }}">
                </div>
                <div>
                    <label for="agent">Agent</label>
                    <input id="agent" type="text" name="agent" placeholder="Exact agent" value="{{ request('agent') }}">
                </div>
                <div>
                    <label for="from_date">From Date</label>
                    <input id="from_date" type="date" name="from_date" value="{{ request('from_date') }}">
                </div>
                <div>
                    <label for="to_date">To Date</label>
                    <input id="to_date" type="date" name="to_date" value="{{ request('to_date') }}">
                </div>
                <div>
                    <label for="sort_by">Sort By</label>
                    <select id="sort_by" name="sort_by">
                        <option value="id" {{ request('sort_by', 'id') == 'id' ? 'selected' : '' }}>ID</option>
                        <option value="challan_no" {{ request('sort_by') == 'challan_no' ? 'selected' : '' }}>Challan No</option>
                        <option value="date" {{ request('sort_by') == 'date' ? 'selected' : '' }}>Date</option>
                        <option value="party" {{ request('sort_by') == 'party' ? 'selected' : '' }}>Party</option>
                        <option value="agent" {{ request('sort_by') == 'agent' ? 'selected' : '' }}>Agent</option>
                    </select>
                </div>
                <div>
                    <label for="sort_dir">Order</label>
                    <select id="sort_dir" name="sort_dir">
                        <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>
                <button type="submit" class="btn">Filter</button>
                <a href="{{ route('challan.index') }}" class="btn secondary">Reset</a>
            </form>
        </section>

        <section class="stats-grid" aria-label="Challan item summary">
            <div class="stats-card"><span>Visible Challans</span><strong>{{ $challans->count() }}</strong></div>
            <div class="stats-card"><span>Visible Items</span><strong>{{ $visibleItemCount }}</strong></div>
            <div class="stats-card"><span>Current Page</span><strong>{{ $challans->currentPage() }}</strong></div>
        </section>

        <section class="table-card" aria-label="Challan item table">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Challan No</th>
                            <th>Date</th>
                            <th>Party</th>
                            <th>Agent</th>
                            <th>Batch No</th>
                            <th>Quality</th>
                            <th>MRP</th>
                            <th>Gross Qty</th>
                            <th>W Flag Q</th>
                            <th>R Flag Q</th>
                            <th>Meter</th>
                            <th>Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($challans as $challan)
                            @foreach($challan->items as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td><a href="{{ route('showchallan', $challan->id) }}" class="challan-link">#{{ $challan->challan_no }}</a></td>
                                    <td>{{ $challan->date }}</td>
                                    <td>{{ $challan->party }}</td>
                                    <td>{{ $challan->agent ?: '-' }}</td>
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
                        @empty
                            <tr><td colspan="13"><div class="empty-state">No challan items found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mobile-list" aria-label="Challan item cards">
            @forelse($challans as $challan)
                @foreach($challan->items as $item)
                    <article class="mobile-card">
                        <div class="mobile-card-head">
                            <div class="mobile-title">
                                <strong>{{ $item->batch_no }}</strong>
                                <span>Challan #{{ $challan->challan_no }} · {{ $challan->date }}</span>
                            </div>
                        </div>

                        <div class="mobile-data">
                            <div class="data-item"><span>Party</span><strong>{{ $challan->party }}</strong></div>
                            <div class="data-item"><span>Agent</span><strong>{{ $challan->agent ?: '-' }}</strong></div>
                            <div class="data-item"><span>Quality</span><strong>{{ $item->quality_no }}</strong></div>
                            <div class="data-item"><span>Gross Qty</span><strong>{{ $item->gross_qty }}</strong></div>
                            <div class="data-item"><span>Meter</span><strong>{{ $item->meter }}</strong></div>
                            <div class="data-item"><span>Rate</span><strong>{{ $item->rate }}</strong></div>
                        </div>

                        <div class="mobile-actions">
                            <a href="{{ route('showchallan', $challan->id) }}" class="mini-btn">View Challan</a>
                            <a href="{{ route('challan.edit', $challan->id) }}" class="mini-btn">Edit Challan</a>
                        </div>
                    </article>
                @endforeach
            @empty
                <div class="mobile-card empty-state">No challan items found.</div>
            @endforelse
        </section>

        <section class="pagination-card" aria-label="Pagination">
            <ul class="custom-pagination">
                @if ($challans->currentPage() > 1)
                    <li><a href="{{ $challans->url(1) }}">First</a></li>
                    <li><a href="{{ $challans->previousPageUrl() }}">Prev</a></li>
                @else
                    <li class="disabled"><span>First</span></li>
                    <li class="disabled"><span>Prev</span></li>
                @endif

                @for ($i = max(1, $challans->currentPage() - 2); $i <= min($challans->lastPage(), $challans->currentPage() + 2); $i++)
                    <li class="{{ ($challans->currentPage() == $i) ? 'active' : '' }}"><a href="{{ $challans->url($i) }}">{{ $i }}</a></li>
                @endfor

                @if ($challans->currentPage() < $challans->lastPage())
                    <li><a href="{{ $challans->nextPageUrl() }}">Next</a></li>
                    <li><a href="{{ $challans->url($challans->lastPage()) }}">Last</a></li>
                @else
                    <li class="disabled"><span>Next</span></li>
                    <li class="disabled"><span>Last</span></li>
                @endif
            </ul>
            <p class="pagination-summary">Page {{ $challans->currentPage() }} of {{ $challans->lastPage() }} · Showing {{ $challans->firstItem() ?? 0 }}-{{ $challans->lastItem() ?? 0 }} of {{ $challans->total() }}</p>
        </section>
    </main>
</body>
</html>
