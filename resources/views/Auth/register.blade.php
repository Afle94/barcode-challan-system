<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Scanning System - Register</title>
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

        .register-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(380px, 0.92fr) minmax(0, 1.08fr);
            background:
                linear-gradient(270deg, rgba(11, 36, 38, 0.24), rgba(238, 245, 243, 0.96) 54%, #eef5f3 100%),
                url('/images/barcode-bg.png') right center / cover no-repeat;
        }

        .form-panel {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .register-card {
            width: min(100%, 450px);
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

        .card-body {
            padding: 30px 34px 34px;
        }

        .notice {
            margin: 0 0 18px;
            padding: 11px 13px;
            border-radius: 6px;
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
            font-size: 14px;
            line-height: 1.45;
        }

        .notice ul {
            margin: 0;
            padding-left: 18px;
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

        .brand-panel {
            min-height: 100vh;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            background: linear-gradient(270deg, rgba(5, 24, 27, 0.72), rgba(5, 24, 27, 0.18));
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

        .brand-icon .barcode-symbol span {
            background: var(--ink);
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

        @media (max-width: 900px) {
            .register-page {
                grid-template-columns: 1fr;
                background:
                    linear-gradient(180deg, rgba(5, 24, 27, 0.76), rgba(238, 245, 243, 0.96) 44%, #eef5f3 100%),
                    url('/images/barcode-bg.png') center top / cover no-repeat;
            }

            .form-panel {
                order: 2;
                min-height: auto;
                align-items: flex-start;
                padding: 18px 18px 34px;
            }

            .brand-panel {
                order: 1;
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
        }

        @media (max-width: 480px) {
            .brand-panel {
                padding: 22px 18px 8px;
            }

            .brand-copy {
                padding-top: 34px;
            }

            .register-card {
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
    <main class="register-page">
        <section class="form-panel" aria-label="Registration form">
            <div class="register-card">
                <div class="card-header">
                    <div class="mini-symbol" aria-hidden="true">
                        <span class="barcode-symbol">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </span>
                    </div>
                    <h2>Create Account</h2>
                    <p>Add a user to access barcode, challan, and product workflows.</p>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="notice">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/register">
                        @csrf
                        <div class="field">
                            <label for="name">Full Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter full name" required autocomplete="name">
                        </div>

                        <div class="field">
                            <label for="email">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required autocomplete="email">
                        </div>

                        <div class="field">
                            <label for="password">Password</label>
                            <input id="password" type="password" name="password" placeholder="Create password" required autocomplete="new-password">
                        </div>

                        <button type="submit">Create Account</button>
                    </form>

                    <p class="footer-text">Already have an account? <a href="/login">Login</a></p>
                </div>
            </div>
        </section>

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
                <p class="eyebrow">Fast setup for operations</p>
                <h1>Bring every scan into order.</h1>
                <p>Create access for the team and keep product movement, party details, and challan reporting connected.</p>
            </div>
        </section>
    </main>
</body>
</html>
