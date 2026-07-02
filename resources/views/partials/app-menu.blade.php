<style>
    :root {
        --bs-bg: #eef5f3;
        --bs-surface: #ffffff;
        --bs-surface-2: #f7faf9;
        --bs-ink: #101828;
        --bs-muted: #667085;
        --bs-line: #d0d5dd;
        --bs-brand: #0f766e;
        --bs-brand-2: #2563eb;
        --bs-brand-soft: rgba(15, 118, 110, 0.1);
        --bs-danger: #dc2626;
        --bs-option-hover: #0f766e;
        --bs-option-hover-text: #ffffff;
    }

    body[data-theme="dark"] {
        --bs-bg: #0b1220;
        --bs-surface: #111827;
        --bs-surface-2: #1f2937;
        --bs-ink: #f8fafc;
        --bs-muted: #cbd5e1;
        --bs-line: #334155;
        --bs-brand: #14b8a6;
        --bs-brand-2: #60a5fa;
        --bs-brand-soft: rgba(20, 184, 166, 0.14);
        --bs-option-hover: #14b8a6;
        --bs-option-hover-text: #062524;
    }

    body[data-theme="blue"] {
        --bs-bg: #071a33;
        --bs-surface: #0f2f57;
        --bs-surface-2: #123b6d;
        --bs-ink: #eff6ff;
        --bs-muted: #b9d7ff;
        --bs-line: #1d5f9f;
        --bs-brand: #38bdf8;
        --bs-brand-2: #2563eb;
        --bs-brand-soft: rgba(56, 189, 248, 0.16);
        --bs-option-hover: #38bdf8;
        --bs-option-hover-text: #ffffff;
    }

    body[data-theme="custom"] {
        --bs-bg: var(--bs-custom-bg, #101828);
        --bs-surface: var(--bs-custom-surface, #1f2937);
        --bs-surface-2: var(--bs-custom-surface-2, #344054);
        --bs-ink: var(--bs-custom-ink, #ffffff);
        --bs-muted: var(--bs-custom-muted, #d0d5dd);
        --bs-line: var(--bs-custom-line, #475467);
        --bs-brand: var(--bs-custom-brand, #22c55e);
        --bs-brand-2: var(--bs-custom-brand-2, #06b6d4);
        --bs-brand-soft: color-mix(in srgb, var(--bs-brand) 16%, transparent);
        --bs-option-hover: var(--bs-brand);
        --bs-option-hover-text: #ffffff;
    }

    body.bs-menu-open {
        overflow: hidden;
    }

    select option:hover,
    select option:focus,
    select option:checked {
        color: var(--bs-option-hover-text);
        background: var(--bs-option-hover);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        color: var(--bs-option-hover-text) !important;
        background: var(--bs-option-hover) !important;
    }

    .select2-container--default .select2-results__option[aria-selected="true"] {
        color: var(--bs-option-hover-text) !important;
        background: linear-gradient(135deg, var(--bs-brand), var(--bs-brand-2)) !important;
    }

    body[data-theme] {
        color: var(--bs-ink) !important;
        background:
            linear-gradient(180deg, color-mix(in srgb, var(--bs-bg) 96%, transparent), var(--bs-bg) 360px),
            url("{{ asset('images/barcode-bg.png') }}") center top / cover no-repeat fixed !important;
    }

    body[data-theme] .page-hero,
    body[data-theme] .form-card,
    body[data-theme] .summary-card,
    body[data-theme] .guide-card,
    body[data-theme] .upload-card,
    body[data-theme] .toolbar,
    body[data-theme] .table-card,
    body[data-theme] .mobile-card,
    body[data-theme] .pagination-card,
    body[data-theme] .stats-card,
    body[data-theme] .stat,
    body[data-theme] .items-card,
    body[data-theme] .summary-item,
    body[data-theme] .summary-box,
    body[data-theme] .summary-table,
    body[data-theme] .actions-card,
    body[data-theme] .left-column > *,
    body[data-theme] .content-card,
    body[data-theme] .confirm-box,
    body[data-theme] .report-modal__content {
        color: var(--bs-ink) !important;
        background: var(--bs-surface) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] .page-hero {
        background:
            linear-gradient(135deg, color-mix(in srgb, var(--bs-brand) 14%, transparent), color-mix(in srgb, var(--bs-brand-2) 12%, transparent)),
            var(--bs-surface) !important;
    }

    body[data-theme] .data-item,
    body[data-theme] .info-box,
    body[data-theme] .summary-step,
    body[data-theme] .guide-step,
    body[data-theme] .drop-zone,
    body[data-theme] .selected-file,
    body[data-theme] .mobile-data > *,
    body[data-theme] .pagination-card li.disabled span {
        color: var(--bs-ink) !important;
        background: var(--bs-surface-2) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] p,
    body[data-theme] .hint,
    body[data-theme] .muted,
    body[data-theme] .meta-label,
    body[data-theme] .data-item span,
    body[data-theme] .info-box span,
    body[data-theme] .mobile-title span,
    body[data-theme] .summary-step span,
    body[data-theme] .guide-step span,
    body[data-theme] .pagination-summary,
    body[data-theme] .confirm-box p {
        color: var(--bs-muted) !important;
    }

    body[data-theme] .eyebrow,
    body[data-theme] .section-title,
    body[data-theme] .section-heading span,
    body[data-theme] .challan-link,
    body[data-theme] .summary-number {
        color: var(--bs-brand) !important;
    }

    body[data-theme] input,
    body[data-theme] select,
    body[data-theme] textarea,
    body[data-theme] .select2-container--default .select2-selection--single {
        color: var(--bs-ink) !important;
        background: var(--bs-surface) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] input:focus,
    body[data-theme] select:focus,
    body[data-theme] textarea:focus {
        border-color: var(--bs-brand) !important;
        box-shadow: 0 0 0 4px color-mix(in srgb, var(--bs-brand) 14%, transparent) !important;
    }

    body[data-theme] .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--bs-ink) !important;
    }

    body[data-theme] .select2-dropdown,
    body[data-theme] .select2-search__field {
        color: var(--bs-ink) !important;
        background: var(--bs-surface) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] table,
    body[data-theme] th,
    body[data-theme] td {
        border-color: var(--bs-line) !important;
    }

    body[data-theme] th,
    body[data-theme] thead td {
        color: var(--bs-ink) !important;
        background: var(--bs-surface-2) !important;
    }

    body[data-theme] td {
        color: var(--bs-ink) !important;
        background: var(--bs-surface) !important;
    }

    body[data-theme] tbody tr:hover td {
        background: color-mix(in srgb, var(--bs-brand) 9%, var(--bs-surface)) !important;
    }

    body[data-theme] .btn,
    body[data-theme] .submit-btn,
    body[data-theme] .mini-btn,
    body[data-theme] .step-no,
    body[data-theme] .drop-icon,
    body[data-theme] .bs-dashboard-link {
        color: #ffffff !important;
        background: linear-gradient(135deg, var(--bs-brand), var(--bs-brand-2)) !important;
        border-color: transparent !important;
    }

    body[data-theme] .btn.secondary,
    body[data-theme] .secondary-btn,
    body[data-theme] .modal-btn.cancel,
    body[data-theme] .custom-pagination li a {
        color: var(--bs-ink) !important;
        background: var(--bs-surface) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] .custom-pagination li.active a {
        color: #ffffff !important;
        background: var(--bs-brand) !important;
        border-color: var(--bs-brand) !important;
    }

    body[data-theme] .actions {
        background: color-mix(in srgb, var(--bs-surface) 94%, transparent) !important;
        border-color: var(--bs-line) !important;
    }

    body[data-theme] .notice.success {
        color: var(--bs-brand) !important;
        background: var(--bs-brand-soft) !important;
        border-color: color-mix(in srgb, var(--bs-brand) 35%, var(--bs-line)) !important;
    }

    body[data-theme] .notice.error,
    body[data-theme] .btn.danger,
    body[data-theme] .mini-btn.danger {
        color: #ffffff !important;
        background: var(--bs-danger) !important;
    }

    .bs-enhanced-select-source {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .bs-select-combo {
        position: relative;
        width: 100%;
    }

    .bs-select-combo-input {
        width: 100%;
        height: 44px;
        padding: 0 42px 0 12px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        color: var(--bs-ink);
        background: var(--bs-surface);
        outline: none;
        font: inherit;
    }

    .bs-select-combo-input:focus {
        border-color: var(--bs-brand);
        box-shadow: 0 0 0 4px color-mix(in srgb, var(--bs-brand) 14%, transparent);
    }

    .bs-select-combo-toggle {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 8px;
        display: grid;
        place-items: center;
        color: var(--bs-brand);
        background: var(--bs-brand-soft);
        cursor: pointer;
        font-size: 13px;
        font-weight: 900;
    }

    .bs-select-combo-list {
        position: absolute;
        z-index: 1100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 220px;
        overflow-y: auto;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        display: none;
        background: var(--bs-surface);
        box-shadow: 0 22px 44px rgba(16, 24, 40, 0.18);
    }

    .bs-select-combo.is-open .bs-select-combo-list {
        display: block;
    }

    .bs-select-combo-option,
    .bs-select-combo-empty {
        width: 100%;
        min-height: 38px;
        padding: 9px 12px;
        border: 0;
        border-bottom: 1px solid var(--bs-line);
        display: block;
        color: var(--bs-ink);
        background: var(--bs-surface);
        text-align: left;
        font: inherit;
        font-size: 13px;
    }

    .bs-select-combo-option {
        cursor: pointer;
    }

    .bs-select-combo-option:last-child,
    .bs-select-combo-empty:last-child {
        border-bottom: 0;
    }

    .bs-select-combo-option:hover,
    .bs-select-combo-option.is-active {
        color: var(--bs-option-hover-text);
        background: var(--bs-option-hover);
    }

    .bs-select-combo-empty {
        color: var(--bs-muted);
    }

    .bs-topbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 940;
        height: 64px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: var(--bs-ink);
        background: color-mix(in srgb, var(--bs-bg) 92%, transparent);
        border-bottom: 1px solid var(--bs-line);
        backdrop-filter: blur(16px);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    .bs-brand {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bs-brand-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, var(--bs-brand), var(--bs-brand-2));
        box-shadow: 0 12px 24px color-mix(in srgb, var(--bs-brand) 25%, transparent);
    }

    .bs-barcode-symbol {
        width: 24px;
        height: 22px;
        display: grid;
        grid-template-columns: 3px 1px 4px 2px 1px 5px 2px;
        gap: 2px;
        align-items: stretch;
    }

    .bs-barcode-symbol span {
        background: #ffffff;
        border-radius: 1px;
    }

    .bs-brand-title {
        min-width: 0;
    }

    .bs-brand-title strong {
        display: block;
        font-size: 15px;
        line-height: 1.15;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .bs-brand-title span {
        display: block;
        margin-top: 2px;
        color: var(--bs-muted);
        font-size: 12px;
    }

    .bs-menu-toggle,
    .bs-drawer-close,
    .bs-dashboard-link {
        width: 42px;
        height: 42px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        display: inline-grid;
        place-items: center;
        color: var(--bs-ink);
        background: var(--bs-surface);
        cursor: pointer;
        box-shadow: 0 8px 22px rgba(16, 24, 40, 0.08);
    }

    .bs-dashboard-link {
        width: auto;
        min-width: 42px;
        padding: 0 14px;
        color: #ffffff;
        background: linear-gradient(135deg, var(--bs-brand), var(--bs-brand-2));
        font-size: 13px;
        font-weight: 900;
        text-decoration: none;
        white-space: nowrap;
    }

    .bs-menu-toggle span,
    .bs-menu-toggle span::before,
    .bs-menu-toggle span::after {
        content: "";
        display: block;
        width: 20px;
        height: 2px;
        border-radius: 99px;
        background: currentColor;
    }

    .bs-menu-toggle span::before {
        transform: translateY(-7px);
    }

    .bs-menu-toggle span::after {
        transform: translateY(5px);
    }

    .bs-drawer-scrim {
        position: fixed;
        inset: 0;
        z-index: 950;
        display: none;
        background: rgba(15, 23, 42, 0.54);
    }

    body.bs-menu-open .bs-drawer-scrim {
        display: block;
    }

    .bs-drawer {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 960;
        width: min(88vw, 290px);
        display: flex;
        flex-direction: column;
        color: var(--bs-ink);
        background: var(--bs-surface);
        border-right: 1px solid var(--bs-line);
        box-shadow: 24px 0 70px rgba(15, 23, 42, 0.22);
        transform: translateX(-104%);
        transition: transform 0.24s ease;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    body.bs-menu-open .bs-drawer {
        transform: translateX(0);
    }

    .bs-drawer-head {
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--bs-line);
    }

    .bs-drawer-body {
        padding: 14px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }

    .bs-drawer-section {
        margin-bottom: 16px;
    }

    .bs-drawer-section h3 {
        margin: 0 0 8px;
        padding: 0 8px;
        color: var(--bs-muted);
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .bs-nav-list {
        display: grid;
        gap: 6px;
    }

    .bs-nav-link,
    .bs-nav-button {
        width: 100%;
        min-height: 48px;
        padding: 9px 10px;
        border: 1px solid transparent;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: var(--bs-ink);
        background: transparent;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .bs-nav-link:hover,
    .bs-nav-button:hover,
    .bs-nav-link.is-active {
        border-color: var(--bs-line);
        background: var(--bs-surface-2);
    }

    .bs-nav-main {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .bs-nav-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        color: var(--bs-brand);
        background: var(--bs-brand-soft);
    }

    .bs-nav-icon svg,
    .bs-drawer-close svg {
        width: 18px;
        height: 18px;
    }

    .bs-nav-text {
        min-width: 0;
    }

    .bs-nav-text strong {
        display: block;
        font-size: 14px;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .bs-nav-text span {
        display: block;
        margin-top: 3px;
        color: var(--bs-muted);
        font-size: 12px;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .bs-arrow {
        color: var(--bs-muted);
        font-weight: 900;
    }

    .bs-theme-card {
        padding: 12px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        background: var(--bs-surface-2);
    }

    .bs-theme-options {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 7px;
    }

    .bs-theme-chip {
        min-height: 38px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        color: var(--bs-ink);
        background: var(--bs-surface);
        cursor: pointer;
        font-size: 12px;
        font-weight: 900;
    }

    .bs-theme-chip.is-active {
        color: #ffffff;
        border-color: transparent;
        background: linear-gradient(135deg, var(--bs-brand), var(--bs-brand-2));
    }

    .bs-custom-theme-panel {
        display: none;
        margin-top: 10px;
        gap: 9px;
    }

    .bs-custom-theme-panel.is-open {
        display: grid;
    }

    .bs-custom-color {
        min-width: 0;
        padding: 10px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: var(--bs-surface);
    }

    .bs-custom-color span {
        color: var(--bs-muted);
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .bs-custom-color input {
        width: 70px;
        height: 36px;
        border: 0;
        padding: 0;
        background: transparent;
        cursor: pointer;
    }

    .bs-custom-palette-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .bs-palette-chip {
        min-height: 34px;
        border: 1px solid var(--bs-line);
        border-radius: 8px;
        cursor: pointer;
    }

    .bs-drawer-foot {
        margin-top: auto;
        padding: 14px;
        border-top: 1px solid var(--bs-line);
    }

    .bs-logout-btn {
        width: 100%;
        min-height: 48px;
        border: 1px solid color-mix(in srgb, var(--bs-danger) 35%, var(--bs-line));
        border-radius: 8px;
        color: var(--bs-danger);
        background: color-mix(in srgb, var(--bs-danger) 9%, var(--bs-surface));
        cursor: pointer;
        font-size: 14px;
        font-weight: 900;
    }

    @media (min-width: 900px) {
        body {
            padding-left: 290px !important;
            padding-top: 64px !important;
        }

        body.bs-menu-open {
            overflow: auto;
        }

        .bs-menu-toggle,
        .bs-drawer-close,
        .bs-drawer-scrim {
            display: none;
        }

        .bs-topbar {
            left: 290px;
        }

        .bs-drawer {
            width: 290px;
            transform: none;
            box-shadow: none;
        }
    }

    @media (max-width: 899px) {
        body {
            padding-top: 64px !important;
        }
    }
</style>

<div class="bs-drawer-scrim" onclick="bsCloseMenu()" aria-hidden="true"></div>

<aside id="bsDrawer" class="bs-drawer" aria-label="Main menu">
    <div class="bs-drawer-head">
        <div class="bs-brand">
            <span class="bs-brand-icon" aria-hidden="true">
                <span class="bs-barcode-symbol">
                    <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                </span>
            </span>
            <span class="bs-brand-title">
                <strong>Barcode Scanner</strong>
                <span>{{ auth()->user()->name ?? 'User' }}</span>
            </span>
        </div>
        <button type="button" class="bs-drawer-close" onclick="bsCloseMenu()" aria-label="Close menu">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    <div class="bs-drawer-body">
        <div class="bs-drawer-section">
            <h3>Quick</h3>
            <div class="bs-nav-list">
                <a class="bs-nav-link {{ request()->is('dashboard') ? 'is-active' : '' }}" href="/dashboard">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-list')</span><span class="bs-nav-text"><strong>Dashboard</strong><span>Back to home</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('upload.page') ? 'is-active' : '' }}" href="{{ route('upload.page') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-upload')</span><span class="bs-nav-text"><strong>Upload File</strong><span>Import products</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('products.create') ? 'is-active' : '' }}" href="{{ route('products.create') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-plus')</span><span class="bs-nav-text"><strong>Create Product</strong><span>Add barcode item</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->is('create-challan') ? 'is-active' : '' }}" href="/create-challan">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-doc')</span><span class="bs-nav-text"><strong>Create Challan</strong><span>Dispatch entry</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
            </div>
        </div>

        <div class="bs-drawer-section">
            <h3>Products</h3>
            <div class="bs-nav-list">
                <a class="bs-nav-link {{ request()->routeIs('products.index') ? 'is-active' : '' }}" href="{{ route('products.index') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-list')</span><span class="bs-nav-text"><strong>Product List</strong><span>Inventory records</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
            </div>
        </div>

        <div class="bs-drawer-section">
            <h3>Challans</h3>
            <div class="bs-nav-list">
                <a class="bs-nav-link {{ request()->routeIs('challans') ? 'is-active' : '' }}" href="{{ route('challans') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-list')</span><span class="bs-nav-text"><strong>Challan List</strong><span>Dispatch records</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('challan.index') ? 'is-active' : '' }}" href="{{ route('challan.index') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-doc')</span><span class="bs-nav-text"><strong>Challan Items</strong><span>Item history</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
            </div>
        </div>

        <div class="bs-drawer-section">
            <h3>Masters</h3>
            <div class="bs-nav-list">
                <a class="bs-nav-link {{ request()->routeIs('parties.create') ? 'is-active' : '' }}" href="{{ route('parties.create') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-user')</span><span class="bs-nav-text"><strong>Party Master</strong><span>Create party</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('party.upload') ? 'is-active' : '' }}" href="{{ route('party.upload') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-upload')</span><span class="bs-nav-text"><strong>Upload Party</strong><span>Bulk import</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('parties.list') ? 'is-active' : '' }}" href="{{ route('parties.list') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-list')</span><span class="bs-nav-text"><strong>Party List</strong><span>Party records</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('agents.create') ? 'is-active' : '' }}" href="{{ route('agents.create') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-user')</span><span class="bs-nav-text"><strong>Agent Master</strong><span>Create agent</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('agents.uploads') ? 'is-active' : '' }}" href="{{ route('agents.uploads') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-upload')</span><span class="bs-nav-text"><strong>Upload Agents</strong><span>Bulk import</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
                <a class="bs-nav-link {{ request()->routeIs('agents.list') ? 'is-active' : '' }}" href="{{ route('agents.list') }}">
                    <span class="bs-nav-main"><span class="bs-nav-icon">@include('partials.dashboard-icon-list')</span><span class="bs-nav-text"><strong>Agent List</strong><span>Agent records</span></span></span>
                    <span class="bs-arrow">&gt;</span>
                </a>
            </div>
        </div>

        <div class="bs-drawer-section">
            <h3>Theme</h3>
            <div class="bs-theme-card">
                <div class="bs-theme-options">
                    <button type="button" class="bs-theme-chip" data-bs-theme-option="light">Light</button>
                    <button type="button" class="bs-theme-chip" data-bs-theme-option="dark">Dark</button>
                    <button type="button" class="bs-theme-chip" data-bs-theme-option="blue">Blue</button>
                    <button type="button" class="bs-theme-chip" data-bs-theme-option="custom">Custom</button>
                </div>
                <div id="bsCustomThemePanel" class="bs-custom-theme-panel">
                    <label class="bs-custom-color">
                        <span>Theme Color</span>
                        <input type="color" id="bsCustomThemeColor" value="#22c55e">
                    </label>
                    <div class="bs-custom-palette-grid">
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#22c55e" style="background:#22c55e;" aria-label="Green theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#a855f7" style="background:#a855f7;" aria-label="Purple theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#ef4444" style="background:#ef4444;" aria-label="Red theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#f97316" style="background:#f97316;" aria-label="Orange theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#14b8a6" style="background:#14b8a6;" aria-label="Teal theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#eab308" style="background:#eab308;" aria-label="Yellow theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#ec4899" style="background:#ec4899;" aria-label="Pink theme"></button>
                        <button type="button" class="bs-palette-chip" data-bs-palette-color="#64748b" style="background:#64748b;" aria-label="Slate theme"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bs-drawer-foot">
        <form method="POST" action="/logout">
            @csrf
            <button class="bs-logout-btn" type="submit">Logout</button>
        </form>
    </div>
</aside>

<header class="bs-topbar">
    <div class="bs-brand">
        <button type="button" class="bs-menu-toggle" onclick="bsOpenMenu()" aria-label="Open menu" aria-controls="bsDrawer">
            <span></span>
        </button>
        <span class="bs-brand-title">
            <strong>@yield('page-title', 'Dashboard')</strong>
            <span>@yield('page-subtitle', 'Barcode Scanner')</span>
        </span>
    </div>
    <a class="bs-dashboard-link" href="/dashboard">Dashboard</a>
</header>

<script>
    function bsOpenMenu() {
        document.body.classList.add('bs-menu-open');
    }

    function bsCloseMenu() {
        document.body.classList.remove('bs-menu-open');
    }

    const bsDefaultCustomColor = '#22c55e';

    function bsHexToRgb(hex) {
        const clean = hex.replace('#', '');
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16),
        };
    }

    function bsRgbToHex(r, g, b) {
        return '#' + [r, g, b].map((value) => Math.max(0, Math.min(255, Math.round(value))).toString(16).padStart(2, '0')).join('');
    }

    function bsMix(hex, target, amount) {
        const color = bsHexToRgb(hex);
        const targetColor = bsHexToRgb(target);
        return bsRgbToHex(
            color.r + (targetColor.r - color.r) * amount,
            color.g + (targetColor.g - color.g) * amount,
            color.b + (targetColor.b - color.b) * amount
        );
    }

    function bsPaletteFromColor(color) {
        return {
            bg: bsMix(color, '#000000', 0.76),
            surface: bsMix(color, '#000000', 0.62),
            surface2: bsMix(color, '#000000', 0.48),
            ink: '#ffffff',
            muted: bsMix(color, '#ffffff', 0.68),
            line: bsMix(color, '#ffffff', 0.18),
            brand: color,
            brand2: bsMix(color, '#ffffff', 0.22),
            color,
        };
    }

    function bsCurrentTheme() {
        const savedTheme = localStorage.getItem('barcodeDashboardTheme');
        return ['light', 'dark', 'blue', 'custom'].includes(savedTheme) ? savedTheme : 'light';
    }

    function bsCustomTheme() {
        try {
            return { ...bsPaletteFromColor(bsDefaultCustomColor), ...JSON.parse(localStorage.getItem('barcodeCustomTheme') || '{}') };
        } catch (error) {
            return bsPaletteFromColor(bsDefaultCustomColor);
        }
    }

    function bsSaveCustomThemeFromColor(color) {
        const custom = bsPaletteFromColor(color);
        localStorage.setItem('barcodeCustomTheme', JSON.stringify(custom));
        return custom;
    }

    function bsHydrateCustomThemeInputs() {
        const input = document.getElementById('bsCustomThemeColor');
        if (input) {
            const custom = bsCustomTheme();
            input.value = custom.color || custom.brand || bsDefaultCustomColor;
        }
    }

    function bsApplyCustomThemeVars() {
        const custom = bsCustomTheme();
        const mapping = {
            bg: '--bs-custom-bg',
            surface: '--bs-custom-surface',
            surface2: '--bs-custom-surface-2',
            ink: '--bs-custom-ink',
            muted: '--bs-custom-muted',
            line: '--bs-custom-line',
            brand: '--bs-custom-brand',
            brand2: '--bs-custom-brand-2',
        };

        Object.keys(mapping).forEach((key) => {
            if (/^#[0-9a-fA-F]{6}$/.test(custom[key] || '')) {
                document.body.style.setProperty(mapping[key], custom[key]);
            }
        });
    }

    function bsAppendThemeParams(url) {
        url.searchParams.set('theme', bsCurrentTheme());

        if (bsCurrentTheme() === 'custom') {
            const custom = bsCustomTheme();
            Object.keys(custom).forEach((key) => {
                if (/^#[0-9a-fA-F]{6}$/.test(custom[key] || '')) {
                    url.searchParams.set('theme_' + key, custom[key]);
                }
            });
        }
    }

    function bsApplyStoredTheme() {
        document.body.dataset.theme = bsCurrentTheme();
        bsApplyCustomThemeVars();
        bsHydrateCustomThemeInputs();

        document.querySelectorAll('[data-bs-theme-option]').forEach((button) => {
            button.classList.toggle('is-active', button.dataset.bsThemeOption === bsCurrentTheme());
        });

        document.getElementById('bsCustomThemePanel')?.classList.toggle('is-open', bsCurrentTheme() === 'custom');

        document.querySelectorAll('a[href*="products-export"], a[href*="pdf_challan"], a[href*="print-selected-challans"]').forEach((link) => {
            const url = new URL(link.href, window.location.origin);
            bsAppendThemeParams(url);
            link.href = url.toString();
        });

        document.querySelectorAll('form[action*="challan-Monthly-report"]').forEach((form) => {
            let themeInput = form.querySelector('input[name="theme"]');
            if (!themeInput) {
                themeInput = document.createElement('input');
                themeInput.type = 'hidden';
                themeInput.name = 'theme';
                form.appendChild(themeInput);
            }
            themeInput.value = bsCurrentTheme();

            if (bsCurrentTheme() === 'custom') {
                const custom = bsCustomTheme();
                Object.keys(custom).forEach((key) => {
                    if (!/^#[0-9a-fA-F]{6}$/.test(custom[key] || '')) return;
                    let input = form.querySelector(`input[name="theme_${key}"]`);
                    if (!input) {
                        input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'theme_' + key;
                        form.appendChild(input);
                    }
                    input.value = custom[key];
                });
            }
        });
    }

    function bsSetTheme(theme) {
        const selectedTheme = ['light', 'dark', 'blue', 'custom'].includes(theme) ? theme : 'light';
        localStorage.setItem('barcodeDashboardTheme', selectedTheme);
        bsApplyStoredTheme();
    }

    function bsEnhanceSelect(select) {
        if (!select || select.dataset.bsEnhanced === 'true') return;
        if (select.multiple || select.id === 'partySelect' || select.id === 'agentSelect') return;
        if (select.classList.contains('select2-hidden-accessible')) return;

        select.dataset.bsEnhanced = 'true';
        select.classList.add('bs-enhanced-select-source');
        select.tabIndex = -1;

        const combo = document.createElement('div');
        combo.className = 'bs-select-combo';

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'bs-select-combo-input';
        input.autocomplete = 'off';
        input.placeholder = select.getAttribute('aria-label') || select.name || 'Search';

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'bs-select-combo-toggle';
        toggle.textContent = 'v';
        toggle.setAttribute('aria-label', 'Show options');

        const list = document.createElement('div');
        list.className = 'bs-select-combo-list';
        list.setAttribute('role', 'listbox');

        combo.appendChild(input);
        combo.appendChild(toggle);
        combo.appendChild(list);
        select.insertAdjacentElement('afterend', combo);

        let activeIndex = -1;
        let showAll = false;

        function options() {
            return Array.from(select.options).map((option) => ({
                value: option.value,
                text: option.textContent.trim(),
                disabled: option.disabled,
            }));
        }

        function selectedText() {
            return select.selectedOptions[0]?.textContent.trim() || '';
        }

        function syncInput() {
            input.value = selectedText();
        }

        function matches() {
            const term = showAll ? '' : input.value.trim().toLowerCase();
            return options()
                .filter((option) => !option.disabled)
                .filter((option) => !term || option.text.toLowerCase().includes(term) || option.value.toLowerCase().includes(term))
                .slice(0, 100);
        }

        function choose(option) {
            select.value = option.value;
            syncInput();
            select.dispatchEvent(new Event('change', { bubbles: true }));
            closeList();
        }

        function render() {
            const filtered = matches();
            activeIndex = Math.min(activeIndex, filtered.length - 1);
            list.innerHTML = '';

            if (!filtered.length) {
                const empty = document.createElement('div');
                empty.className = 'bs-select-combo-empty';
                empty.textContent = 'No matching values';
                list.appendChild(empty);
                return;
            }

            filtered.forEach((option, index) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'bs-select-combo-option' + (index === activeIndex ? ' is-active' : '');
                item.textContent = option.text || 'All';
                item.addEventListener('mousedown', (event) => {
                    event.preventDefault();
                    choose(option);
                });
                list.appendChild(item);
            });
        }

        function openList(all = false) {
            showAll = all;
            render();
            combo.classList.add('is-open');
        }

        function closeList() {
            combo.classList.remove('is-open');
            activeIndex = -1;
            showAll = false;
            syncInput();
        }

        syncInput();

        input.addEventListener('focus', () => {
            input.select();
            openList(false);
        });

        input.addEventListener('input', () => openList(false));

        toggle.addEventListener('click', () => {
            if (combo.classList.contains('is-open') && showAll) {
                closeList();
                return;
            }
            input.focus();
            openList(true);
        });

        input.addEventListener('keydown', (event) => {
            const filtered = matches();

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                activeIndex = Math.min(activeIndex + 1, filtered.length - 1);
                openList(showAll);
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
                openList(showAll);
            }

            if (event.key === 'Enter' && combo.classList.contains('is-open') && activeIndex >= 0 && filtered[activeIndex]) {
                event.preventDefault();
                choose(filtered[activeIndex]);
            }

            if (event.key === 'Escape') {
                closeList();
            }
        });

        select.addEventListener('change', syncInput);

        document.addEventListener('click', (event) => {
            if (!combo.contains(event.target) && event.target !== select) {
                closeList();
            }
        });
    }

    function bsEnhanceAllSelects() {
        document.querySelectorAll('select').forEach(bsEnhanceSelect);
    }

    function bsBindThemeControls() {
        document.querySelectorAll('[data-bs-theme-option]').forEach((button) => {
            button.addEventListener('click', () => {
                if (button.dataset.bsThemeOption === 'custom') {
                    const input = document.getElementById('bsCustomThemeColor');
                    bsSaveCustomThemeFromColor(input?.value || bsDefaultCustomColor);
                }
                bsSetTheme(button.dataset.bsThemeOption);
            });
        });

        document.getElementById('bsCustomThemeColor')?.addEventListener('input', (event) => {
            bsSaveCustomThemeFromColor(event.target.value);
            bsSetTheme('custom');
        });

        document.querySelectorAll('[data-bs-palette-color]').forEach((button) => {
            button.addEventListener('click', () => {
                bsSaveCustomThemeFromColor(button.dataset.bsPaletteColor);
                bsHydrateCustomThemeInputs();
                bsSetTheme('custom');
            });
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            bsCloseMenu();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        bsApplyStoredTheme();
        bsBindThemeControls();
        bsEnhanceAllSelects();
    });
</script>
