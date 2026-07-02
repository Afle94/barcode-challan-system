<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Scanning System - Login</title>
    <link rel="icon" href="/favicon.ico">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --ink: #101828;
            --muted: #667085;
            --line: #d0d5dd;
            --brand: #0f766e;
            --brand-dark: #115e59;
            --accent: #2563eb;
            --surface: #ffffff;
            --soft: #f7faf9;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #eef5f3;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(380px, 0.92fr);
            background:
                linear-gradient(90deg, rgba(11, 36, 38, 0.2), rgba(238, 245, 243, 0.96) 54%, #eef5f3 100%),
                url('/images/barcode-bg.png') left center / cover no-repeat;
        }

        .brand-panel {
            min-height: 100vh;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            background: linear-gradient(90deg, rgba(5, 24, 27, 0.72), rgba(5, 24, 27, 0.18));
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            letter-spacing: 0;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.18);
        }

        .barcode-symbol {
            width: 24px;
            height: 24px;
            display: grid;
            grid-template-columns: 3px 1px 4px 2px 1px 5px 2px;
            gap: 2px;
            align-items: stretch;
        }

        .barcode-symbol span {
            background: var(--ink);
            border-radius: 1px;
        }

        .brand-copy {
            max-width: 560px;
            padding-bottom: 64px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 18px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 34px;
            height: 2px;
            background: #38dca8;
            border-radius: 999px;
        }

        h1 {
            margin: 0;
            max-width: 520px;
            font-size: clamp(42px, 5vw, 72px);
            line-height: 0.96;
            letter-spacing: 0;
        }

        .brand-copy p {
            margin: 22px 0 0;
            max-width: 500px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 18px;
            line-height: 1.6;
        }

        .login-panel {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .login-card {
            width: min(100%, 430px);
            background: var(--surface);
            border: 1px solid rgba(16, 24, 40, 0.08);
            border-radius: 8px;
            box-shadow: 0 28px 80px rgba(16, 24, 40, 0.16);
            overflow: hidden;
        }

        .card-header {
            padding: 34px 34px 22px;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.1), rgba(37, 99, 235, 0.08)),
                var(--soft);
            border-bottom: 1px solid rgba(16, 24, 40, 0.08);
        }

        .card-header h2 {
            margin: 16px 0 8px;
            font-size: 28px;
            line-height: 1.2;
            letter-spacing: 0;
        }

        .card-header p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .mini-symbol {
            width: 46px;
            height: 46px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f766e;
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.28);
        }

        .mini-symbol .barcode-symbol {
            width: 24px;
            height: 22px;
        }

        .mini-symbol .barcode-symbol span {
            background: #ffffff;
        }

        .card-body {
            padding: 30px 34px 34px;
        }

        .notice {
            margin: 0 0 18px;
            padding: 11px 13px;
            border-radius: 6px;
            font-size: 14px;
            line-height: 1.4;
        }

        .notice.error {
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
        }

        .notice.success {
            color: #027a48;
            background: #ecfdf3;
            border: 1px solid #abefc6;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 14px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--ink);
            background: #ffffff;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        button {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 6px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand), var(--accent));
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(15, 118, 110, 0.27);
        }

        button:active {
            transform: translateY(0);
        }

        .footer-text {
            margin: 22px 0 0;
            color: var(--muted);
            font-size: 14px;
            text-align: center;
        }

        a {
            color: var(--brand-dark);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .login-page {
                grid-template-columns: 1fr;
                background:
                    linear-gradient(180deg, rgba(5, 24, 27, 0.76), rgba(238, 245, 243, 0.96) 44%, #eef5f3 100%),
                    url('/images/barcode-bg.png') center top / cover no-repeat;
            }

            .brand-panel {
                min-height: auto;
                padding: 28px 24px 16px;
                background: transparent;
            }

            .brand-copy {
                padding: 46px 0 14px;
            }

            h1 {
                font-size: clamp(34px, 11vw, 52px);
            }

            .brand-copy p {
                font-size: 16px;
            }

            .login-panel {
                min-height: auto;
                align-items: flex-start;
                padding: 18px 18px 34px;
            }
        }

        @media (max-width: 480px) {
            .brand-panel {
                padding: 22px 18px 8px;
            }

            .brand-copy {
                padding-top: 34px;
            }

            .login-card {
                border-radius: 8px;
            }

            .card-header,
            .card-body {
                padding-left: 22px;
                padding-right: 22px;
            }

            .card-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="brand-panel" aria-label="Barcode system">
            <div class="brand-mark">
                <span class="brand-icon" aria-hidden="true">
                    <span class="barcode-symbol">
                        <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                    </span>
                </span>
                Barcode Scanning System
            </div>

            <div class="brand-copy">
                <p class="eyebrow">Inventory and challan control</p>
                <h1>Scan. Track. Dispatch.</h1>
                <p>Manage product barcodes, bale details, challans, parties, and reports from one focused workspace.</p>
            </div>
        </section>

        <section class="login-panel" aria-label="Login form">
            <div class="login-card">
                <div class="card-header">
                    <div class="mini-symbol" aria-hidden="true">
                        <span class="barcode-symbol">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </span>
                    </div>
                    <h2>Welcome Back</h2>
                    <p>Sign in to continue managing barcode operations.</p>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <p class="notice error">{{ session('error') }}</p>
                    @endif

                    @if(session('success'))
                        <p class="notice success">{{ session('success') }}</p>
                    @endif

                    <form method="POST" action="/login">
                        @csrf
                        <div class="field">
                            <label for="email">Email Address</label>
                            <input id="email" type="email" name="email" placeholder="Enter email address" required autocomplete="email">
                        </div>

                        <div class="field">
                            <label for="password">Password</label>
                            <input id="password" type="password" name="password" placeholder="Enter password" required autocomplete="current-password">
                        </div>

                        <button type="submit">Login</button>
                    </form>

                    <p class="footer-text">Don't have an account? <a href="/register">Sign Up</a></p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
