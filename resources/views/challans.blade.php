<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challan List - Barcode Scanner</title>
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

        .challans-page {
            width: min(100%, 1180px);
            height: calc(100vh - 64px);
            margin: 0 auto;
            padding: 18px 14px 34px;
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

        .toolbar {
            flex: 0 0 auto;
            margin-bottom: 12px;
            padding: 14px;
            display: grid;
            gap: 10px;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat {
            padding: 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #f7faf9;
        }

        .stat span {
            display: block;
            color: #667085;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .stat strong {
            display: block;
            margin-top: 5px;
            font-size: 22px;
            line-height: 1;
        }

        .action-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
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

        .btn.danger {
            background: #dc2626;
        }

        .btn.success {
            background: linear-gradient(135deg, #0f766e, #16a34a);
        }

        .btn.secondary {
            color: #344054;
            background: #ffffff;
            border: 1px solid #d0d5dd;
        }

        .bulk-btn {
            display: none;
        }

        .notice {
            flex: 0 0 auto;
            margin: 0 0 12px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #027a48;
            background: #ecfdf3;
            border: 1px solid #abefc6;
            font-size: 14px;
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
            min-width: 920px;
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

        .muted {
            color: #667085;
        }

        .row-actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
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
            align-items: flex-start;
            justify-content: space-between;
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
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 10px;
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
            .challans-page {
                padding: 24px;
            }

            .toolbar {
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: center;
            }

            .filter-form {
                grid-column: 1 / -1;
                grid-template-columns: repeat(4, minmax(150px, 1fr)) repeat(2, auto);
                align-items: end;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                min-width: 420px;
            }

            .action-row {
                grid-template-columns: repeat(3, auto);
            }

            .confirm-modal {
                align-items: center;
            }
        }

        @media (max-width: 899px) {
            .challans-page {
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
            .action-row,
            .mobile-data,
            .mobile-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    @section('page-title', 'Challan List')
    @section('page-subtitle', 'Dispatch records')
    @include('partials.app-menu')

    <main class="challans-page">
        <section class="page-hero">
            <p class="eyebrow">Dispatch records</p>
            <h1>Challan list.</h1>
            <p>View, edit, print, and delete challans. Select multiple records for bulk print or delete.</p>
        </section>

        <section class="toolbar" aria-label="Challan actions">
            <form method="GET" action="{{ route('challans') }}" class="filter-form">
                <div>
                    <label for="search">Search</label>
                    <input id="search" type="text" name="search" placeholder="Challan, party, agent, GST" value="{{ request('search') }}">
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
                        <option value="gst_no" {{ request('sort_by') == 'gst_no' ? 'selected' : '' }}>GST No</option>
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
                <a href="{{ route('challans') }}" class="btn secondary">Reset</a>
            </form>

            <div class="stats-grid">
                <div class="stat"><span>Visible Challans</span><strong>{{ $challan->count() }}</strong></div>
                <div class="stat"><span>Total Pages</span><strong>{{ $challan->lastPage() }}</strong></div>
                <div class="stat"><span>Current Page</span><strong>{{ $challan->currentPage() }}</strong></div>
            </div>

            <div class="action-row">
                <a href="/create-challan" class="btn success">Create Challan</a>
                <button id="printSelectedBtn" type="button" class="btn bulk-btn">Print Selected</button>
                <button id="deleteSelectedBtn" type="button" class="btn danger bulk-btn">Delete Selected</button>
            </div>
        </section>

        @if(session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        <section class="table-card" aria-label="Challan table">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>ID</th>
                            <th>Challan No</th>
                            <th>Date</th>
                            <th>Party</th>
                            <th>Agent</th>
                            <th>GST No</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($challan as $item)
                            <tr>
                                <td><input type="checkbox" class="rowCheckbox" value="{{ $item->id }}"></td>
                                <td>{{ $item->id }}</td>
                                <td><a href="{{ route('showchallan', $item->id) }}" class="challan-link">#{{ $item->challan_no }}</a></td>
                                <td>{{ $item->date }}</td>
                                <td>{{ $item->party }}</td>
                                <td>{{ $item->agent ?: '-' }}</td>
                                <td>{{ $item->gst_no ?: '-' }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('challan.edit', $item->id) }}" class="mini-btn">Edit</a>
                                        <a href="{{ route('showchallan', $item->id) }}" class="mini-btn">View</a>
                                        <form action="{{ route('challan.destroy', $item->id) }}" method="POST" class="js-delete-form" data-confirm-message="Delete challan #{{ $item->challan_no }}? Used meters will be returned to products.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="mini-btn danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="empty-state">No challans found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mobile-list" aria-label="Challan cards">
            @forelse($challan as $item)
                <article class="mobile-card">
                    <div class="mobile-card-head">
                        <div class="mobile-title">
                            <strong>Challan #{{ $item->challan_no }}</strong>
                            <span>ID {{ $item->id }} · {{ $item->date }}</span>
                        </div>
                        <input type="checkbox" class="rowCheckbox mobileCheckbox" value="{{ $item->id }}" aria-label="Select challan {{ $item->id }}">
                    </div>

                    <div class="mobile-data">
                        <div class="data-item"><span>Party</span><strong>{{ $item->party }}</strong></div>
                        <div class="data-item"><span>Agent</span><strong>{{ $item->agent ?: '-' }}</strong></div>
                        <div class="data-item"><span>GST No</span><strong>{{ $item->gst_no ?: '-' }}</strong></div>
                        <div class="data-item"><span>Date</span><strong>{{ $item->date }}</strong></div>
                    </div>

                    <div class="mobile-actions">
                        <a href="{{ route('challan.edit', $item->id) }}" class="mini-btn">Edit</a>
                        <a href="{{ route('showchallan', $item->id) }}" class="mini-btn">View</a>
                        <form action="{{ route('challan.destroy', $item->id) }}" method="POST" class="js-delete-form" data-confirm-message="Delete challan #{{ $item->challan_no }}? Used meters will be returned to products.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mini-btn danger" style="width:100%;">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="mobile-card empty-state">No challans found.</div>
            @endforelse
        </section>

        <section class="pagination-card" aria-label="Pagination">
            <ul class="custom-pagination">
                @if ($challan->currentPage() > 1)
                    <li><a href="{{ $challan->url(1) }}">First</a></li>
                    <li><a href="{{ $challan->previousPageUrl() }}">Prev</a></li>
                @else
                    <li class="disabled"><span>First</span></li>
                    <li class="disabled"><span>Prev</span></li>
                @endif

                @for ($i = max(1, $challan->currentPage() - 2); $i <= min($challan->lastPage(), $challan->currentPage() + 2); $i++)
                    <li class="{{ ($challan->currentPage() == $i) ? 'active' : '' }}"><a href="{{ $challan->url($i) }}">{{ $i }}</a></li>
                @endfor

                @if ($challan->currentPage() < $challan->lastPage())
                    <li><a href="{{ $challan->nextPageUrl() }}">Next</a></li>
                    <li><a href="{{ $challan->url($challan->lastPage()) }}">Last</a></li>
                @else
                    <li class="disabled"><span>Next</span></li>
                    <li class="disabled"><span>Last</span></li>
                @endif
            </ul>
            <p class="pagination-summary">Page {{ $challan->currentPage() }} of {{ $challan->lastPage() }} · Showing {{ $challan->firstItem() ?? 0 }}-{{ $challan->lastItem() ?? 0 }} of {{ $challan->total() }}</p>
        </section>
    </main>

    <div id="confirmModal" class="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
        <div class="confirm-box">
            <h2 id="confirmTitle">Confirm Delete</h2>
            <p id="confirmMessage">Are you sure you want to delete this challan?</p>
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
        const printBtn = document.getElementById('printSelectedBtn');
        const confirmModal = document.getElementById('confirmModal');
        const confirmMessage = document.getElementById('confirmMessage');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelConfirmBtn = document.getElementById('cancelConfirmBtn');
        let pendingDeleteAction = null;

        function toggleButtons() {
            const checkedCount = Array.from(checkboxes).filter((checkbox) => checkbox.checked).length;
            const display = checkedCount ? 'inline-grid' : 'none';

            deleteBtn.style.display = display;
            printBtn.style.display = display;
            deleteBtn.textContent = `Delete Selected (${checkedCount})`;
            printBtn.textContent = `Print Selected (${checkedCount})`;
        }

        function selectedIds() {
            return Array.from(checkboxes)
                .filter((checkbox) => checkbox.checked)
                .map((checkbox) => checkbox.value);
        }

        function openConfirm(message, onConfirm) {
            confirmMessage.textContent = message;
            pendingDeleteAction = onConfirm;
            confirmModal.classList.add('is-open');
        }

        function closeConfirm() {
            confirmModal.classList.remove('is-open');
            pendingDeleteAction = null;
        }

        selectAll?.addEventListener('change', function() {
            checkboxes.forEach((checkbox) => {
                checkbox.checked = this.checked;
            });
            toggleButtons();
        });

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', toggleButtons);
        });

        deleteBtn?.addEventListener('click', function() {
            const selected = selectedIds();
            if (!selected.length) return;

            openConfirm(`Delete ${selected.length} selected challan(s)? Used meters will be returned to products.`, function() {
                fetch("{{ route('challans.deleteSelected') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ ids: selected })
                })
                .then((res) => res.json())
                .then(() => location.reload());
            });
        });

        printBtn?.addEventListener('click', function() {
            const selected = selectedIds();
            if (!selected.length) return;
            const theme = localStorage.getItem('barcodeDashboardTheme') || 'light';
            window.open('/print-selected-challans?ids=' + selected.join(',') + '&theme=' + encodeURIComponent(theme), '_blank');
        });

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                openConfirm(form.dataset.confirmMessage || 'Delete this challan?', function() {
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
