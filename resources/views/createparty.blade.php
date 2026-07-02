<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Party Master - Barcode Scanner</title>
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
        input {
            font: inherit;
        }

        .party-page {
            width: min(100%, 980px);
            height: calc(100vh - 64px);
            margin: 0 auto;
            padding: 18px 14px 34px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-hero,
        .form-card,
        .guide-card {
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

        .form-card {
            min-height: 0;
            padding: 16px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .guide-card {
            padding: 16px;
            overflow-y: auto;
        }

        .notice {
            margin: 0 0 14px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
            font-size: 14px;
            line-height: 1.4;
        }

        .notice ul {
            margin: 0;
            padding-left: 18px;
        }

        .field {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            color: #101828;
            background: #ffffff;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        .hint {
            display: block;
            margin-top: 5px;
            color: #667085;
            font-size: 12px;
            line-height: 1.35;
        }

        .actions {
            display: grid;
            gap: 10px;
            margin-top: 18px;
        }

        .btn {
            min-height: 50px;
            border: 0;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            cursor: pointer;
            font-size: 15px;
            font-weight: 900;
            text-decoration: none;
        }

        .btn.secondary {
            color: #344054;
            background: #ffffff;
            border: 1px solid #d0d5dd;
        }

        .guide-card h2 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .guide-list {
            display: grid;
            gap: 9px;
        }

        .guide-step {
            min-height: 48px;
            padding: 10px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f7faf9;
        }

        .step-no {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            font-size: 12px;
            font-weight: 900;
        }

        .guide-step strong {
            display: block;
            font-size: 14px;
        }

        .guide-step span {
            display: block;
            color: #667085;
            font-size: 12px;
            margin-top: 2px;
        }

        @media (min-width: 760px) {
            .party-page {
                padding: 24px;
            }

            .content-grid {
                grid-template-columns: minmax(0, 1fr) 320px;
                align-items: start;
            }

            .actions {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 759px) {
            .content-grid {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .form-card,
            .guide-card {
                overflow: visible;
            }
        }
    </style>
</head>

<body>
    @section('page-title', 'Party Master')
    @section('page-subtitle', 'Create party details')
    @include('partials.app-menu')

    <main class="party-page">
        <section class="page-hero">
            <p class="eyebrow">Party master</p>
            <h1>Create party profile.</h1>
            <p>Add party name, city, and GST number so challans can pull the correct customer details.</p>
        </section>

        <section class="content-grid">
            <div class="form-card">
                @if ($errors->any())
                    <div class="notice">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('parties.store') }}">
                    @csrf

                    <div class="field">
                        <label for="name">Party Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter party name" required>
                        <span class="hint">Party name must be unique.</span>
                    </div>

                    <div class="field">
                        <label for="city">City</label>
                        <input id="city" type="text" name="city" value="{{ old('city') }}" placeholder="Enter city">
                    </div>

                    <div class="field">
                        <label for="gst_no">GST No</label>
                        <input id="gst_no" type="text" name="gst_no" value="{{ old('gst_no') }}" placeholder="Enter GST number">
                        <span class="hint">GST number is optional, but unique when entered.</span>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn">Save Party</button>
                        <a href="{{ route('parties.list') }}" class="btn secondary">Party List</a>
                    </div>
                </form>
            </div>

            <aside class="guide-card">
                <h2>Setup Flow</h2>
                <div class="guide-list">
                    <div class="guide-step"><span class="step-no">1</span><strong>Create party<span>Use exact billing party name.</span></strong></div>
                    <div class="guide-step"><span class="step-no">2</span><strong>Add GST<span>Auto-fills on challan selection.</span></strong></div>
                    <div class="guide-step"><span class="step-no">3</span><strong>Use in challan<span>Select party while dispatching.</span></strong></div>
                </div>
                <div class="actions">
                    <a href="{{ route('party.upload') }}" class="btn">Upload Parties</a>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>
