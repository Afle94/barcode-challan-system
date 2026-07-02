<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List - Barcode Scanner</title>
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

        button,
        input,
        select {
            font: inherit;
        }

        .products-page {
            width: min(100%, 1320px);
            margin: 0 auto;
            padding: 18px 14px 34px;
            height: calc(100vh - 64px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-hero,
        .toolbar,
        .table-card,
        .mobile-card,
        .pagination-card {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
        }

        .page-hero {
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
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 12px;
        }

        .stat {
            padding: 13px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
        }

        .stat span {
            display: block;
            color: #667085;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .stat strong {
            display: block;
            margin-top: 5px;
            font-size: 22px;
            line-height: 1;
        }

        .toolbar {
            margin-bottom: 12px;
            padding: 14px;
            display: grid;
            gap: 12px;
        }

        .toolbar form {
            display: grid;
            gap: 9px;
        }

        .toolbar label {
            display: block;
            margin-bottom: 6px;
            color: #344054;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .toolbar input,
        .toolbar select {
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            color: #101828;
            background: #ffffff;
            outline: none;
        }

        .toolbar input:focus,
        .toolbar select:focus {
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

        .btn.danger {
            background: #dc2626;
        }

        .btn.success {
            background: linear-gradient(135deg, #0f766e, #16a34a);
        }

        .action-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .delete-selected {
            display: none;
        }

        .notice {
            margin: 0 0 12px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #027a48;
            background: #ecfdf3;
            border: 1px solid #abefc6;
            font-size: 14px;
        }

        .table-card {
            overflow: hidden;
            flex: 1 1 auto;
            min-height: 0;
        }

        .table-scroll {
            height: 100%;
            overflow: auto;
        }

        table {
            width: 100%;
            min-width: 1240px;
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

        .cell-strong {
            font-weight: 900;
            color: #101828;
        }

        .muted {
            color: #667085;
        }

        .row-actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .mini-btn {
            min-height: 34px;
            padding: 0 10px;
            border: 0;
            border-radius: 8px;
            display: inline-grid;
            place-items: center;
            color: #ffffff;
            background: #2563eb;
            cursor: pointer;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
        }

        .mini-btn.danger {
            background: #dc2626;
        }

        .mobile-list {
            display: none;
            gap: 10px;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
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

        .mobile-title {
            min-width: 0;
        }

        .mobile-title strong {
            display: block;
            font-size: 16px;
            line-height: 1.2;
            overflow-wrap: anywhere;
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
            border-radius: 8px;
            background: #f7faf9;
            border: 1px solid #eaecf0;
            min-width: 0;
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

        .empty-state {
            padding: 28px 16px;
            text-align: center;
            color: #667085;
        }

        .pagination-card {
            margin-top: 12px;
            padding: 12px;
            display: grid;
            gap: 12px;
            flex: 0 0 auto;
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

        .pagination-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 9px;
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
            width: min(100%, 430px);
            margin: 0 auto;
            padding: 18px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.28);
        }

        .confirm-icon {
            width: 46px;
            height: 46px;
            margin-bottom: 12px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #dc2626;
            background: #fef2f2;
        }

        .confirm-icon svg {
            width: 24px;
            height: 24px;
        }

        .confirm-box h2 {
            margin: 0 0 7px;
            font-size: 21px;
            line-height: 1.2;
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

        @media (min-width: 760px) {
            .products-page {
                padding: 24px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .toolbar {
                grid-template-columns: minmax(0, 1.2fr) minmax(260px, 0.8fr) auto;
                align-items: end;
            }

            .toolbar form {
                grid-template-columns: minmax(160px, 1fr) minmax(150px, 0.8fr) auto;
                align-items: end;
            }

            .search-form {
                grid-template-columns: minmax(220px, 1fr) auto !important;
            }

            .action-row {
                grid-template-columns: 1fr;
                min-width: 150px;
            }

            .pagination-card {
                grid-template-columns: 1fr auto;
                align-items: center;
            }

            .pagination-actions {
                grid-template-columns: auto auto auto;
            }

            .confirm-modal {
                align-items: center;
            }
        }

        @media (max-width: 899px) {
            body {
                overflow: hidden;
            }

            .products-page {
                height: calc(100vh - 64px);
                padding-bottom: 14px;
            }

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
            .action-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    @section('page-title', 'Product List')
    @section('page-subtitle', 'Browse barcode inventory')
    @include('partials.app-menu')

    <main class="products-page">
        <section class="page-hero">
            <p class="eyebrow">Inventory records</p>
            <h1>Product list and barcode stock.</h1>
            <p>Search, filter, edit, export, or delete product entries. Mobile view uses cards so you do not need to fight a wide table.</p>
        </section>

        <section class="stats-grid" aria-label="Product summary">
            <div class="stat"><span>Total Imported Batches</span><strong>{{ $totalBatch }}</strong></div>
            <div class="stat"><span>Visible Products</span><strong>{{ $products->count() }}</strong></div>
            <div class="stat"><span>Date Batches</span><strong>{{ request('date') ? $dateBatchCount : '-' }}</strong></div>
        </section>

        <section class="toolbar" aria-label="Product filters">
            <form method="GET" action="{{ route('products.index') }}">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <div>
                    <label for="batch">Batch</label>
                    <select id="batch" name="batch">
                        <option value="">All Batch</option>
                        @foreach($batches as $b)
                            <option value="{{ $b }}" {{ request('batch') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date">Import Date</label>
                    <input id="date" type="date" name="date" value="{{ request('date') }}">
                </div>
                <div>
                    <label for="sort_by">Sort By</label>
                    <select id="sort_by" name="sort_by">
                        <option value="id" {{ request('sort_by', 'id') == 'id' ? 'selected' : '' }}>ID</option>
                        <option value="batch_no" {{ request('sort_by') == 'batch_no' ? 'selected' : '' }}>Batch No</option>
                        <option value="quality_no" {{ request('sort_by') == 'quality_no' ? 'selected' : '' }}>Quality</option>
                        <option value="invoice_date" {{ request('sort_by') == 'invoice_date' ? 'selected' : '' }}>Invoice Date</option>
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Import Date</option>
                        <option value="meter" {{ request('sort_by') == 'meter' ? 'selected' : '' }}>Meter</option>
                        <option value="used_meter" {{ request('sort_by') == 'used_meter' ? 'selected' : '' }}>Used Meter</option>
                        <option value="rate" {{ request('sort_by') == 'rate' ? 'selected' : '' }}>Rate</option>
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
                <a href="{{ route('products.index') }}" class="btn secondary">Reset</a>
            </form>

            <form method="GET" action="{{ route('products.index') }}" class="search-form">
                <input type="hidden" name="batch" value="{{ request('batch') }}">
                <input type="hidden" name="date" value="{{ request('date') }}">
                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                <div>
                    <label for="search">Search</label>
                    <input id="search" type="text" name="search" placeholder="Batch, quality, invoice, bale" value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn secondary">Search</button>
            </form>

            <div class="action-row">
                <button id="deleteSelectedBtn" type="button" class="btn danger delete-selected">Delete Selected</button>
            </div>
        </section>

        @if(session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        <form id="bulkDeleteForm" method="POST" action="{{ route('products.deleteSelected') }}">
            @csrf
            <input type="hidden" name="ids" id="selectedIds">
        </form>

        <section class="table-card" aria-label="Product table">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>ID</th>
                            <th>Batch No</th>
                            <th>Quality</th>
                            <th>Invoice</th>
                            <th>Buyer</th>
                            <th>Gross</th>
                            <th>Remaining</th>
                            <th>Used</th>
                            <th>W Flag</th>
                            <th>R Flag</th>
                            <th>Rate</th>
                            <th>Material</th>
                            <th>Bale</th>
                            <th>Import Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td><input type="checkbox" class="rowCheckbox" value="{{ $product->id }}"></td>
                                <td>{{ $product->id }}</td>
                                <td class="cell-strong">{{ $product->batch_no }}</td>
                                <td>{{ $product->quality_no }}</td>
                                <td><span class="cell-strong">{{ $product->invoice_no ?: '-' }}</span><br><span class="muted">{{ $product->invoice_date ?: '-' }}</span></td>
                                <td>{{ $product->buyer_no ?: '-' }}</td>
                                <td>{{ $product->gross_qty }}</td>
                                <td>{{ number_format($product->remaining_meter, 2) }}</td>
                                <td>{{ number_format($product->used_meter, 2) }}</td>
                                <td>{{ $product->w_flg_q }}</td>
                                <td>{{ $product->r_flg_q }}</td>
                                <td>{{ $product->rate }}</td>
                                <td>{{ $product->mat_desc ?: '-' }}</td>
                                <td>{{ $product->bale_no ?: '-' }}</td>
                                <td>{{ optional($product->created_at)->format('d-m-Y') }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('products.edit', $product->id) }}" class="mini-btn">Edit</a>
                                        <form action="{{ route('products.delete', $product->id) }}" method="POST" class="js-delete-form" data-confirm-message="Delete product {{ $product->batch_no }}? This action cannot be undone.">
                                            @csrf
                                            <button type="submit" class="mini-btn danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="16"><div class="empty-state">No products found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mobile-list" aria-label="Product cards">
            @forelse($products as $product)
                <article class="mobile-card">
                    <div class="mobile-card-head">
                        <div class="mobile-title">
                            <strong>{{ $product->batch_no }}</strong>
                            <span>{{ $product->quality_no }} · ID {{ $product->id }}</span>
                        </div>
                        <input type="checkbox" class="rowCheckbox mobileCheckbox" value="{{ $product->id }}" aria-label="Select product {{ $product->id }}">
                    </div>

                    <div class="mobile-data">
                        <div class="data-item"><span>Invoice</span><strong>{{ $product->invoice_no ?: '-' }}</strong></div>
                        <div class="data-item"><span>Date</span><strong>{{ $product->invoice_date ?: '-' }}</strong></div>
                        <div class="data-item"><span>Gross Qty</span><strong>{{ $product->gross_qty }}</strong></div>
                        <div class="data-item"><span>Remaining</span><strong>{{ number_format($product->remaining_meter, 2) }}</strong></div>
                        <div class="data-item"><span>Material</span><strong>{{ $product->mat_desc ?: '-' }}</strong></div>
                        <div class="data-item"><span>Bale No</span><strong>{{ $product->bale_no ?: '-' }}</strong></div>
                    </div>

                    <div class="mobile-actions">
                        <a href="{{ route('products.edit', $product->id) }}" class="mini-btn">Edit</a>
                        <form action="{{ route('products.delete', $product->id) }}" method="POST" class="js-delete-form" data-confirm-message="Delete product {{ $product->batch_no }}? This action cannot be undone.">
                            @csrf
                            <button type="submit" class="mini-btn danger" style="width:100%;">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="mobile-card empty-state">No products found.</div>
            @endforelse
        </section>

        @if ($products->lastPage() > 1)
            <section class="pagination-card" aria-label="Pagination">
                <ul class="custom-pagination">
                    @if ($products->currentPage() > 1)
                        <li><a href="{{ $products->url(1) }}">First</a></li>
                        <li><a href="{{ $products->previousPageUrl() }}">Prev</a></li>
                    @endif

                    @for ($i = max(1, $products->currentPage() - 2); $i <= min($products->lastPage(), $products->currentPage() + 2); $i++)
                        <li class="{{ ($products->currentPage() == $i) ? 'active' : '' }}"><a href="{{ $products->url($i) }}">{{ $i }}</a></li>
                    @endfor

                    @if ($products->currentPage() < $products->lastPage())
                        <li><a href="{{ $products->nextPageUrl() }}">Next</a></li>
                        <li><a href="{{ $products->url($products->lastPage()) }}">Last</a></li>
                    @endif
                </ul>

                <div class="pagination-actions">
                    <a href="{{ route('products.create') }}" class="btn success">Add Product</a>
                    <a href="{{ route('products.export') }}" class="btn">Export Excel</a>
                    <form method="POST" action="{{ route('products.deleteAll') }}" class="js-delete-form" data-confirm-message="Delete all visible product records? This action cannot be undone.">
                        @csrf
                        <input type="hidden" name="date" value="{{ request('date') }}">
                        <button type="submit" class="btn danger" style="width:100%;">Delete All</button>
                    </form>
                </div>
            </section>
        @else
            <section class="pagination-card">
                <div class="pagination-actions">
                    <a href="{{ route('products.create') }}" class="btn success">Add Product</a>
                    <a href="{{ route('products.export') }}" class="btn">Export Excel</a>
                    <form method="POST" action="{{ route('products.deleteAll') }}" class="js-delete-form" data-confirm-message="Delete all visible product records? This action cannot be undone.">
                        @csrf
                        <input type="hidden" name="date" value="{{ request('date') }}">
                        <button type="submit" class="btn danger" style="width:100%;">Delete All</button>
                    </form>
                </div>
            </section>
        @endif
    </main>

    <div id="confirmModal" class="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
        <div class="confirm-box">
            <div class="confirm-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 9v4M12 17h.01M10.29 3.86 2.82 17a2 2 0 0 0 1.71 3h14.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 id="confirmTitle">Confirm Delete</h2>
            <p id="confirmMessage">Are you sure you want to delete this item?</p>
            <div class="confirm-actions">
                <button type="button" class="btn secondary" id="cancelConfirmBtn">Cancel</button>
                <button type="button" class="btn danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.rowCheckbox');
        const deleteBtn = document.getElementById('deleteSelectedBtn');
        const confirmModal = document.getElementById('confirmModal');
        const confirmMessage = document.getElementById('confirmMessage');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelConfirmBtn = document.getElementById('cancelConfirmBtn');
        let pendingDeleteAction = null;

        function toggleDeleteButton() {
            const checked = Array.from(checkboxes).filter((checkbox) => checkbox.checked).length;
            deleteBtn.style.display = checked ? 'inline-grid' : 'none';
            deleteBtn.textContent = `Delete Selected (${checked})`;
        }

        selectAll?.addEventListener('change', function() {
            checkboxes.forEach((checkbox) => {
                checkbox.checked = this.checked;
            });
            toggleDeleteButton();
        });

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', toggleDeleteButton);
        });

        function openConfirm(message, onConfirm) {
            confirmMessage.textContent = message;
            pendingDeleteAction = onConfirm;
            confirmModal.classList.add('is-open');
        }

        function closeConfirm() {
            confirmModal.classList.remove('is-open');
            pendingDeleteAction = null;
        }

        deleteBtn.addEventListener('click', function() {
            const selected = Array.from(checkboxes)
                .filter((checkbox) => checkbox.checked)
                .map((checkbox) => checkbox.value);

            if (!selected.length) {
                return;
            }

            openConfirm(`Delete ${selected.length} selected product(s)? This action cannot be undone.`, function() {
                document.getElementById('selectedIds').value = selected.join(',');
                document.getElementById('bulkDeleteForm').submit();
            });
        });

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                openConfirm(form.dataset.confirmMessage || 'Delete this record? This action cannot be undone.', function() {
                    form.submit();
                });
            });
        });

        cancelConfirmBtn.addEventListener('click', closeConfirm);

        confirmDeleteBtn.addEventListener('click', function() {
            if (pendingDeleteAction) {
                pendingDeleteAction();
            }
            closeConfirm();
        });

        confirmModal.addEventListener('click', function(event) {
            if (event.target === confirmModal) {
                closeConfirm();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeConfirm();
            }
        });
    </script>
</body>
</html>
