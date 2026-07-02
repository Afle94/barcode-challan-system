<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barcode Scanner</title>
    <link rel="icon" href="/favicon.ico">

    <style>
        * { box-sizing: border-box; }

        :root {
            --bg: #eef5f3;
            --surface: #ffffff;
            --surface-2: #f7faf9;
            --ink: #101828;
            --muted: #667085;
            --line: #d0d5dd;
            --brand: #0f766e;
            --brand-2: #2563eb;
            --brand-soft: rgba(15, 118, 110, 0.1);
            --danger: #dc2626;
            --option-hover: #0f766e;
            --option-hover-text: #ffffff;
            --shadow: 0 18px 45px rgba(16, 24, 40, 0.12);
        }

        body[data-theme="dark"] {
            --bg: #0d1719;
            --surface: #121f22;
            --surface-2: #18272a;
            --ink: #effffb;
            --muted: #aac0bc;
            --line: rgba(170, 192, 188, 0.22);
            --brand: #2dd4bf;
            --brand-2: #60a5fa;
            --brand-soft: rgba(45, 212, 191, 0.13);
            --danger: #fb7185;
            --option-hover: #2dd4bf;
            --option-hover-text: #062524;
            --shadow: 0 18px 50px rgba(0, 0, 0, 0.35);
        }

        body[data-theme="blue"] {
            --bg: #071a33;
            --surface: #0f2f57;
            --surface-2: #123b6d;
            --ink: #eff6ff;
            --muted: #b9d7ff;
            --line: #1d5f9f;
            --brand: #38bdf8;
            --brand-2: #2563eb;
            --brand-soft: rgba(56, 189, 248, 0.16);
            --option-hover: #38bdf8;
            --option-hover-text: #ffffff;
            --shadow: 0 18px 50px rgba(0, 18, 45, 0.42);
        }

        body[data-theme="custom"] {
            --bg: var(--custom-bg, #101828);
            --surface: var(--custom-surface, #1f2937);
            --surface-2: var(--custom-surface-2, #344054);
            --ink: var(--custom-ink, #ffffff);
            --muted: var(--custom-muted, #d0d5dd);
            --line: var(--custom-line, #475467);
            --brand: var(--custom-brand, #22c55e);
            --brand-2: var(--custom-brand-2, #06b6d4);
            --brand-soft: color-mix(in srgb, var(--brand) 16%, transparent);
            --option-hover: var(--brand);
            --option-hover-text: #ffffff;
            --shadow: 0 18px 50px rgba(0, 0, 0, 0.38);
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                linear-gradient(180deg, rgba(238, 245, 243, 0.94), var(--bg) 330px),
                url("{{ asset('images/barcode-bg.png') }}") center top / cover no-repeat fixed;
        }

        body.menu-open { overflow: hidden; }

        a { color: inherit; text-decoration: none; }
        button { font: inherit; }

        select option:hover,
        select option:focus,
        select option:checked {
            color: var(--option-hover-text);
            background: var(--option-hover);
        }

        .layout {
            min-height: 100vh;
            position: relative;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            height: 64px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: color-mix(in srgb, var(--bg) 90%, transparent);
            border-bottom: 1px solid color-mix(in srgb, var(--line) 78%, transparent);
            backdrop-filter: blur(16px);
        }

        .brand {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            box-shadow: 0 12px 24px color-mix(in srgb, var(--brand) 25%, transparent);
        }

        .barcode-symbol {
            width: 24px;
            height: 22px;
            display: grid;
            grid-template-columns: 3px 1px 4px 2px 1px 5px 2px;
            gap: 2px;
            align-items: stretch;
        }

        .barcode-symbol span {
            background: #ffffff;
            border-radius: 1px;
        }

        .brand-title {
            min-width: 0;
        }

        .brand-title strong {
            display: block;
            font-size: 15px;
            line-height: 1.15;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-title span {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 12px;
        }

        .menu-toggle,
        .icon-btn,
        .drawer-close {
            width: 42px;
            height: 42px;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: inline-grid;
            place-items: center;
            color: var(--ink);
            background: var(--surface);
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(16, 24, 40, 0.08);
        }

        .menu-toggle span,
        .menu-toggle span::before,
        .menu-toggle span::after {
            content: "";
            display: block;
            width: 20px;
            height: 2px;
            border-radius: 99px;
            background: currentColor;
        }

        .menu-toggle span::before { transform: translateY(-7px); }
        .menu-toggle span::after { transform: translateY(5px); }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .icon-btn svg,
        .drawer-close svg,
        .nav-icon svg,
        .action-icon svg {
            width: 19px;
            height: 19px;
        }

        .drawer-scrim {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: none;
            background: rgba(15, 23, 42, 0.54);
        }

        body.menu-open .drawer-scrim { display: block; }

        .drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 60;
            width: min(88vw, 330px);
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border-right: 1px solid var(--line);
            box-shadow: 24px 0 70px rgba(15, 23, 42, 0.22);
            transform: translateX(-104%);
            transition: transform 0.24s ease;
        }

        body.menu-open .drawer { transform: translateX(0); }

        .drawer-head {
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--line);
        }

        .drawer-body {
            padding: 14px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .drawer-section {
            margin-bottom: 16px;
        }

        .drawer-section h3 {
            margin: 0 0 8px;
            padding: 0 8px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .nav-list {
            display: grid;
            gap: 6px;
        }

        .nav-link,
        .nav-button {
            width: 100%;
            min-height: 48px;
            padding: 9px 10px;
            border: 1px solid transparent;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--ink);
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .nav-link:hover,
        .nav-button:hover {
            border-color: var(--line);
            background: var(--surface-2);
        }

        .nav-main {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .nav-icon,
        .action-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: var(--brand);
            background: var(--brand-soft);
        }

        .nav-text {
            min-width: 0;
        }

        .nav-text strong {
            display: block;
            font-size: 14px;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .nav-text span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .arrow {
            color: var(--muted);
            font-weight: 900;
        }

        .theme-card {
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface-2);
        }

        .theme-card-title {
            margin: 0 0 10px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .theme-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 7px;
        }

        .theme-chip {
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
            background: var(--surface);
            cursor: pointer;
            font-size: 12px;
            font-weight: 900;
        }

        .theme-chip.is-active {
            color: #ffffff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
        }

        .custom-theme-panel {
            display: none;
            margin-top: 12px;
            gap: 9px;
        }

        .custom-theme-panel.is-open {
            display: grid;
        }

        .custom-color {
            min-width: 0;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: var(--surface);
        }

        .custom-color span {
            color: var(--muted);
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .custom-color input {
            width: 72px;
            height: 38px;
            border: 0;
            padding: 0;
            background: transparent;
            cursor: pointer;
        }

        .custom-palette-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .palette-chip {
            min-height: 38px;
            border: 1px solid var(--line);
            border-radius: 8px;
            cursor: pointer;
        }

        .drawer-foot {
            margin-top: auto;
            padding: 14px;
            border-top: 1px solid var(--line);
        }

        .logout-btn {
            width: 100%;
            min-height: 48px;
            border: 1px solid color-mix(in srgb, var(--danger) 35%, var(--line));
            border-radius: 8px;
            color: var(--danger);
            background: color-mix(in srgb, var(--danger) 9%, var(--surface));
            cursor: pointer;
            font-size: 14px;
            font-weight: 900;
        }

        .content {
            position: relative;
            z-index: 1;
            width: min(100%, 980px);
            margin: 0 auto;
            padding: 16px 14px 86px;
        }

        .hero-card {
            padding: 22px;
            border: 1px solid color-mix(in srgb, var(--line) 78%, transparent);
            border-radius: 8px;
            background:
                linear-gradient(135deg, color-mix(in srgb, var(--brand) 12%, transparent), color-mix(in srgb, var(--brand-2) 10%, transparent)),
                var(--surface);
            box-shadow: var(--shadow);
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--brand);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(28px, 9vw, 44px);
            line-height: 1.04;
            letter-spacing: 0;
        }

        .hero-card p {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .command-center {
            margin: 0 0 14px;
            display: grid;
            gap: 10px;
        }

        .scanner-panel,
        .flow-panel {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: color-mix(in srgb, var(--surface) 94%, transparent);
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
            overflow: hidden;
        }

        .scanner-panel {
            padding: 16px;
        }

        .scanner-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .scanner-head strong,
        .flow-panel strong {
            display: block;
            font-size: 15px;
        }

        .scanner-head span,
        .flow-panel p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .live-pill {
            flex: 0 0 auto;
            padding: 6px 9px;
            border-radius: 999px;
            color: var(--brand);
            background: var(--brand-soft);
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .scan-window {
            position: relative;
            height: 112px;
            border: 1px solid color-mix(in srgb, var(--brand) 28%, var(--line));
            border-radius: 8px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(180deg, transparent 0 47%, color-mix(in srgb, var(--brand) 55%, transparent) 48% 52%, transparent 53% 100%),
                repeating-linear-gradient(90deg, var(--ink) 0 3px, transparent 3px 8px, var(--ink) 8px 10px, transparent 10px 17px);
            background-size: 100% 100%, 184px 62px;
            background-position: center, center;
            background-repeat: no-repeat;
        }

        .scan-window::before,
        .scan-window::after {
            content: "";
            position: absolute;
            width: 22px;
            height: 22px;
            border-color: var(--brand);
            border-style: solid;
        }

        .scan-window::before {
            left: 12px;
            top: 12px;
            border-width: 2px 0 0 2px;
        }

        .scan-window::after {
            right: 12px;
            bottom: 12px;
            border-width: 0 2px 2px 0;
        }

        .scan-label {
            position: absolute;
            left: 50%;
            bottom: 12px;
            transform: translateX(-50%);
            padding: 5px 8px;
            border-radius: 6px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            font-size: 11px;
            font-weight: 900;
            white-space: nowrap;
        }

        .flow-panel {
            padding: 16px;
        }

        .flow-panel p {
            margin: 4px 0 14px;
        }

        .flow-steps {
            display: grid;
            gap: 8px;
        }

        .flow-step {
            min-height: 48px;
            padding: 9px 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--surface-2);
        }

        .flow-no {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            font-size: 12px;
            font-weight: 900;
        }

        .flow-step span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 2px;
        }

        .section-title {
            margin: 22px 2px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .section-title h2 {
            margin: 0;
            font-size: 16px;
        }

        .section-title span {
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .action-card {
            min-height: 108px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
            color: var(--ink);
            background: var(--surface);
            box-shadow: 0 10px 28px rgba(16, 24, 40, 0.08);
            cursor: pointer;
            text-align: left;
        }

        .action-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .action-card strong {
            display: block;
            margin-bottom: 4px;
            font-size: 15px;
            line-height: 1.25;
        }

        .action-card span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .insight-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .insight {
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: color-mix(in srgb, var(--surface) 92%, transparent);
            box-shadow: 0 10px 28px rgba(16, 24, 40, 0.07);
        }

        .insight strong {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .insight p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .bottom-nav {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 12px;
            z-index: 30;
            max-width: 560px;
            margin: 0 auto;
            padding: 8px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: color-mix(in srgb, var(--surface) 92%, transparent);
            box-shadow: 0 18px 48px rgba(16, 24, 40, 0.18);
            backdrop-filter: blur(16px);
        }

        .bottom-nav a,
        .bottom-nav button {
            min-height: 44px;
            border: 0;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            cursor: pointer;
            font-size: 12px;
            font-weight: 900;
        }

        .report-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            padding: 18px;
            align-items: flex-end;
            background: rgba(15, 23, 42, 0.58);
        }

        .report-modal.is-open { display: flex; }

        .report-modal__content {
            width: min(100%, 430px);
            margin: 0 auto;
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
            background: var(--surface);
            box-shadow: 0 26px 70px rgba(0, 0, 0, 0.28);
        }

        .report-modal__title {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .report-modal__hint {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 13px;
        }

        .report-modal__label {
            display: block;
            margin-bottom: 7px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 800;
        }

        .report-modal__input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            margin-bottom: 15px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
            background: var(--surface-2);
            outline: none;
        }

        .report-modal__actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .modal-btn {
            min-height: 48px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 900;
        }

        .modal-btn.primary {
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
        }

        .modal-btn.cancel {
            color: var(--danger);
            background: color-mix(in srgb, var(--danger) 9%, var(--surface));
            border: 1px solid color-mix(in srgb, var(--danger) 35%, var(--line));
        }

        @media (min-width: 900px) {
            body.menu-open { overflow: auto; }

            .layout {
                display: grid;
                grid-template-columns: 310px minmax(0, 1fr);
                grid-template-rows: 76px minmax(0, 1fr);
                align-items: start;
            }

            .topbar {
                grid-column: 2;
                grid-row: 1;
                height: 76px;
                padding: 16px 24px;
            }

            .menu-toggle,
            .drawer-close,
            .drawer-scrim {
                display: none;
            }

            .drawer {
                grid-column: 1;
                grid-row: 1 / span 2;
                position: sticky;
                top: 0;
                z-index: 10;
                width: 310px;
                height: 100vh;
                transform: none;
                box-shadow: none;
            }

            .content {
                grid-column: 2;
                grid-row: 2;
                width: 100%;
                max-width: 1060px;
                padding: 14px 24px 32px;
            }

            .hero-card {
                padding: 16px;
            }

            .hero-card h1 {
                font-size: clamp(24px, 3vw, 34px);
            }

            .hero-card p {
                margin-top: 8px;
            }

            .scan-window {
                height: 94px;
            }

            .quick-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .insight-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .command-center {
                grid-template-columns: minmax(0, 1.05fr) minmax(300px, 0.95fr);
                align-items: stretch;
            }

            .bottom-nav { display: none; }
            .report-modal { align-items: center; }
        }

        @media (max-width: 420px) {
            .brand-title strong { font-size: 14px; }
            .quick-grid { grid-template-columns: 1fr; }
            .hero-card { padding: 18px; }
            .theme-options { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body data-theme="light">
    <div class="layout">
        <div class="drawer-scrim" onclick="closeMenu()" aria-hidden="true"></div>

        <aside id="drawer" class="drawer" aria-label="Main menu">
            <div class="drawer-head">
                <div class="brand">
                    <span class="brand-icon" aria-hidden="true">
                        <span class="barcode-symbol">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </span>
                    </span>
                    <span class="brand-title">
                        <strong>Barcode Scanner</strong>
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                </div>
                <button type="button" class="drawer-close" onclick="closeMenu()" aria-label="Close menu">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <div class="drawer-body">
                <div class="drawer-section">
                    <h3>Quick</h3>
                    <div class="nav-list">
                        <a class="nav-link" href="{{ route('upload.page') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-upload')</span><span class="nav-text"><strong>Upload File</strong><span>Import products</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('products.create') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-plus')</span><span class="nav-text"><strong>Create Product</strong><span>Add barcode item</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="/create-challan">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-doc')</span><span class="nav-text"><strong>Create Challan</strong><span>Dispatch entry</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <button type="button" class="nav-button" onclick="openModal()">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-chart')</span><span class="nav-text"><strong>Monthly Report</strong><span>Export Excel</span></span></span>
                            <span class="arrow">&gt;</span>
                        </button>
                    </div>
                </div>

                <div class="drawer-section">
                    <h3>Products</h3>
                    <div class="nav-list">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-list')</span><span class="nav-text"><strong>Product List</strong><span>Inventory records</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                    </div>
                </div>

                <div class="drawer-section">
                    <h3>Challans</h3>
                    <div class="nav-list">
                        <a class="nav-link" href="{{ route('challans') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-list')</span><span class="nav-text"><strong>Challan List</strong><span>Dispatch records</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('challan.index') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-doc')</span><span class="nav-text"><strong>Challan Items</strong><span>Item history</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                    </div>
                </div>

                <div class="drawer-section">
                    <h3>Masters</h3>
                    <div class="nav-list">
                        <a class="nav-link" href="{{ route('parties.create') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-user')</span><span class="nav-text"><strong>Party Master</strong><span>Create party</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('party.upload') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-upload')</span><span class="nav-text"><strong>Upload Party</strong><span>Bulk import</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('parties.list') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-list')</span><span class="nav-text"><strong>Party List</strong><span>Party records</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('agents.create') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-user')</span><span class="nav-text"><strong>Agent Master</strong><span>Create agent</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('agents.uploads') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-upload')</span><span class="nav-text"><strong>Upload Agents</strong><span>Bulk import</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                        <a class="nav-link" href="{{ route('agents.list') }}">
                            <span class="nav-main"><span class="nav-icon">@include('partials.dashboard-icon-list')</span><span class="nav-text"><strong>Agent List</strong><span>Agent records</span></span></span>
                            <span class="arrow">&gt;</span>
                        </a>
                    </div>
                </div>

                <div class="theme-card">
                    <p class="theme-card-title">Theme</p>
                    <div class="theme-options">
                        <button type="button" class="theme-chip is-active" data-theme-option="light">Light</button>
                        <button type="button" class="theme-chip" data-theme-option="dark">Dark</button>
                        <button type="button" class="theme-chip" data-theme-option="blue">Blue</button>
                        <button type="button" class="theme-chip" data-theme-option="custom">Custom</button>
                    </div>

                    <div id="customThemePanel" class="custom-theme-panel">
                        <label class="custom-color">
                            <span>Theme Color</span>
                            <input type="color" id="customThemeColor" value="#22c55e">
                        </label>
                        <div class="custom-palette-grid">
                            <button type="button" class="palette-chip" data-palette-color="#22c55e" style="background:#22c55e;" aria-label="Green theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#a855f7" style="background:#a855f7;" aria-label="Purple theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#ef4444" style="background:#ef4444;" aria-label="Red theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#f97316" style="background:#f97316;" aria-label="Orange theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#14b8a6" style="background:#14b8a6;" aria-label="Teal theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#eab308" style="background:#eab308;" aria-label="Yellow theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#ec4899" style="background:#ec4899;" aria-label="Pink theme"></button>
                            <button type="button" class="palette-chip" data-palette-color="#64748b" style="background:#64748b;" aria-label="Slate theme"></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="drawer-foot">
                <form method="POST" action="/logout">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <header class="topbar">
            <div class="brand">
                <button type="button" class="menu-toggle" onclick="openMenu()" aria-label="Open menu" aria-controls="drawer">
                    <span></span>
                </button>
                <span class="brand-title">
                    <strong>Dashboard</strong>
                    <span>Welcome, {{ auth()->user()->name }}</span>
                </span>
            </div>

            <div class="top-actions">
                <button type="button" class="icon-btn" onclick="openModal()" aria-label="Open report">
                    @include('partials.dashboard-icon-chart')
                </button>
            </div>
        </header>

        <main class="content">
            <section class="command-center" aria-label="Barcode workflow center">
                <div class="scanner-panel">
                    <div class="scanner-head">
                        <div>
                            <strong>Barcode Command Center</strong>
                            <span>Ready for product scan, bale lookup, and challan entry.</span>
                        </div>
                        <span class="live-pill">Scanner Ready</span>
                    </div>

                    <div class="scan-window" aria-hidden="true">
                        <span class="scan-label">SCAN TO DISPATCH</span>
                    </div>
                </div>

                <div class="flow-panel">
                    <strong>Today's Fast Path</strong>
                    <p>Use the menu when you need full modules, or follow this daily operation flow.</p>

                    <div class="flow-steps">
                        <a class="flow-step" href="{{ route('upload.page') }}">
                            <span class="flow-no">1</span>
                            <strong>Upload or create products<span>Keep barcode stock updated</span></strong>
                        </a>
                        <a class="flow-step" href="/create-challan">
                            <span class="flow-no">2</span>
                            <strong>Scan items into challan<span>Build dispatch entry faster</span></strong>
                        </a>
                        <button type="button" class="flow-step" onclick="openModal()">
                            <span class="flow-no">3</span>
                            <strong>Export monthly report<span>Download Excel for selected dates</span></strong>
                        </button>
                    </div>
                </div>
            </section>

            <section class="hero-card">
                <p class="eyebrow">Mobile operations dashboard</p>
                <h1>Open the menu to manage your barcode workflow.</h1>
                <p>Use the toggle button for all modules, theme changes, reports, uploads, masters, and challan tools.</p>
            </section>

            <section aria-labelledby="quickActionsTitle">
                <div class="section-title">
                    <h2 id="quickActionsTitle">Quick Actions</h2>
                    <span>Tap to start</span>
                </div>

                <div class="quick-grid">
                    <a class="action-card" href="{{ route('upload.page') }}">
                        <span class="action-top"><span class="action-icon">@include('partials.dashboard-icon-upload')</span><span class="arrow">&gt;</span></span>
                        <span><strong>Upload File</strong><span>Import product sheet</span></span>
                    </a>
                    <a class="action-card" href="{{ route('products.create') }}">
                        <span class="action-top"><span class="action-icon">@include('partials.dashboard-icon-plus')</span><span class="arrow">&gt;</span></span>
                        <span><strong>Create Product</strong><span>Add barcode item</span></span>
                    </a>
                    <a class="action-card" href="/create-challan">
                        <span class="action-top"><span class="action-icon">@include('partials.dashboard-icon-doc')</span><span class="arrow">&gt;</span></span>
                        <span><strong>Create Challan</strong><span>Start dispatch entry</span></span>
                    </a>
                    <button type="button" class="action-card" onclick="openModal()">
                        <span class="action-top"><span class="action-icon">@include('partials.dashboard-icon-chart')</span><span class="arrow">&gt;</span></span>
                        <span><strong>Monthly Report</strong><span>Download Excel</span></span>
                    </button>
                </div>
            </section>

            <section aria-labelledby="overviewTitle">
                <div class="section-title">
                    <h2 id="overviewTitle">Overview</h2>
                    <span>Menu based</span>
                </div>

                <div class="insight-grid">
                    <div class="insight"><strong>Products</strong><p>Create, upload, and review barcode inventory from the menu.</p></div>
                    <div class="insight"><strong>Challans</strong><p>Generate dispatch entries and export monthly reports quickly.</p></div>
                    <div class="insight"><strong>Masters</strong><p>Maintain party and agent records from one slide-out menu.</p></div>
                </div>
            </section>
        </main>
    </div>

    <nav class="bottom-nav" aria-label="Quick mobile actions">
        <button type="button" onclick="openMenu()">Menu</button>
        <a href="/create-challan">Challan</a>
        <button type="button" onclick="openModal()">Report</button>
    </nav>

    <div id="reportModal" class="report-modal" role="dialog" aria-modal="true" aria-labelledby="reportTitle">
        <div class="report-modal__content">
            <h3 id="reportTitle" class="report-modal__title">Challan Report</h3>
            <p class="report-modal__hint">Choose date range to download the Excel report.</p>

            <form method="POST" action="{{ url('/challan-Monthly-report') }}">
                @csrf
                <input id="reportTheme" type="hidden" name="theme" value="light">
                <label class="report-modal__label" for="from_date">From Date</label>
                <input id="from_date" type="date" name="from_date" required class="report-modal__input">

                <label class="report-modal__label" for="to_date">To Date</label>
                <input id="to_date" type="date" name="to_date" required class="report-modal__input">

                <div class="report-modal__actions">
                    <button type="submit" class="modal-btn primary">Download</button>
                    <button type="button" onclick="closeModal()" class="modal-btn cancel">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const themeLabels = { light: 'Light', dark: 'Dark', blue: 'Blue', custom: 'Custom' };
        const defaultCustomColor = '#22c55e';

        function hexToRgb(hex) {
            const clean = hex.replace('#', '');
            return {
                r: parseInt(clean.substring(0, 2), 16),
                g: parseInt(clean.substring(2, 4), 16),
                b: parseInt(clean.substring(4, 6), 16),
            };
        }

        function rgbToHex(r, g, b) {
            return '#' + [r, g, b].map((value) => Math.max(0, Math.min(255, Math.round(value))).toString(16).padStart(2, '0')).join('');
        }

        function mix(hex, target, amount) {
            const color = hexToRgb(hex);
            const targetColor = hexToRgb(target);
            return rgbToHex(
                color.r + (targetColor.r - color.r) * amount,
                color.g + (targetColor.g - color.g) * amount,
                color.b + (targetColor.b - color.b) * amount
            );
        }

        function paletteFromColor(color) {
            return {
                bg: mix(color, '#000000', 0.76),
                surface: mix(color, '#000000', 0.62),
                surface2: mix(color, '#000000', 0.48),
                ink: '#ffffff',
                muted: mix(color, '#ffffff', 0.68),
                line: mix(color, '#ffffff', 0.18),
                brand: color,
                brand2: mix(color, '#ffffff', 0.22),
            };
        }

        function openMenu() {
            document.body.classList.add('menu-open');
        }

        function closeMenu() {
            document.body.classList.remove('menu-open');
        }

        function getCustomTheme() {
            try {
                return { ...paletteFromColor(defaultCustomColor), ...JSON.parse(localStorage.getItem('barcodeCustomTheme') || '{}') };
            } catch (error) {
                return paletteFromColor(defaultCustomColor);
            }
        }

        function saveCustomThemeFromColor(color) {
            const custom = { ...paletteFromColor(color), color };
            localStorage.setItem('barcodeCustomTheme', JSON.stringify(custom));
            return custom;
        }

        function hydrateCustomInputs() {
            const custom = getCustomTheme();
            const input = document.getElementById('customThemeColor');
            if (input) {
                input.value = custom.color || custom.brand || defaultCustomColor;
            }
        }

        function applyCustomVars() {
            const custom = getCustomTheme();
            const mapping = {
                bg: '--custom-bg',
                surface: '--custom-surface',
                surface2: '--custom-surface-2',
                ink: '--custom-ink',
                muted: '--custom-muted',
                line: '--custom-line',
                brand: '--custom-brand',
                brand2: '--custom-brand-2',
            };

            Object.keys(mapping).forEach((key) => {
                document.body.style.setProperty(mapping[key], custom[key]);
            });
        }

        function syncReportTheme(theme) {
            const reportTheme = document.getElementById('reportTheme');
            if (reportTheme) {
                reportTheme.value = theme;
            }

            const reportForm = reportTheme?.closest('form');
            if (reportForm && theme === 'custom') {
                const custom = getCustomTheme();
                Object.keys(custom).forEach((key) => {
                    let input = reportForm.querySelector(`input[name="theme_${key}"]`);
                    if (!input) {
                        input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'theme_' + key;
                        reportForm.appendChild(input);
                    }
                    input.value = custom[key];
                });
            }
        }

        function syncCustomPanel(theme) {
            const panel = document.getElementById('customThemePanel');
            if (panel) {
                panel.classList.toggle('is-open', theme === 'custom');
            }
        }

        function applyTheme(theme) {
            const selectedTheme = themeLabels[theme] ? theme : 'light';
            if (selectedTheme === 'custom') {
                applyCustomVars();
            }
            document.body.dataset.theme = selectedTheme;
            localStorage.setItem('barcodeDashboardTheme', selectedTheme);
            syncReportTheme(selectedTheme);
            syncCustomPanel(selectedTheme);

            document.querySelectorAll('[data-theme-option]').forEach((button) => {
                button.classList.toggle('is-active', button.dataset.themeOption === selectedTheme);
            });
        }

        function openModal() {
            closeMenu();
            document.getElementById('reportModal').classList.add('is-open');
        }

        function closeModal() {
            document.getElementById('reportModal').classList.remove('is-open');
        }

        document.querySelectorAll('[data-theme-option]').forEach((button) => {
            button.addEventListener('click', () => applyTheme(button.dataset.themeOption));
        });

        document.getElementById('customThemeColor')?.addEventListener('input', (event) => {
            saveCustomThemeFromColor(event.target.value);
            applyTheme('custom');
        });

        document.querySelectorAll('[data-palette-color]').forEach((button) => {
            button.addEventListener('click', () => {
                saveCustomThemeFromColor(button.dataset.paletteColor);
                hydrateCustomInputs();
                applyTheme('custom');
            });
        });

        document.querySelector('[data-theme-option="custom"]')?.addEventListener('click', () => {
            const input = document.getElementById('customThemeColor');
            saveCustomThemeFromColor(input?.value || defaultCustomColor);
            hydrateCustomInputs();
            applyTheme('custom');
        });

        document.getElementById('reportModal').addEventListener('click', (event) => {
            if (event.target.id === 'reportModal') {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModal();
                closeMenu();
            }
        });

        hydrateCustomInputs();
        applyCustomVars();
        applyTheme(localStorage.getItem('barcodeDashboardTheme') || 'light');
    </script>
</body>
</html>
