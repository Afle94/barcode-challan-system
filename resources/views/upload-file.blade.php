<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel - Barcode Scanner</title>
    <link rel="icon" href="/favicon.ico">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #101828;
            background:
                linear-gradient(180deg, rgba(238, 245, 243, 0.96), #eef5f3 360px),
                url("{{ asset('images/barcode-bg.png') }}") center top / cover no-repeat fixed;
        }

        .upload-page {
            width: min(100%, 980px);
            margin: 0 auto;
            padding: 18px 14px 34px;
        }

        .upload-hero {
            margin-bottom: 14px;
            padding: 18px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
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

        .upload-hero p {
            margin: 10px 0 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.55;
        }

        .upload-grid {
            display: grid;
            gap: 12px;
        }

        .upload-card,
        .guide-card {
            padding: 16px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 34px rgba(16, 24, 40, 0.09);
        }

        .notice {
            margin: 0 0 14px;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.4;
        }

        .notice.success {
            color: #027a48;
            background: #ecfdf3;
            border: 1px solid #abefc6;
        }

        .notice.error {
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
        }

        .drop-zone {
            position: relative;
            min-height: 168px;
            padding: 18px;
            border: 1px dashed #0f766e;
            border-radius: 8px;
            display: grid;
            place-items: center;
            text-align: center;
            background: #f7faf9;
        }

        .drop-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #0f766e;
            background: rgba(15, 118, 110, 0.1);
        }

        .drop-icon svg {
            width: 24px;
            height: 24px;
        }

        .drop-zone strong {
            display: block;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .drop-zone span {
            display: block;
            color: #667085;
            font-size: 13px;
            line-height: 1.4;
        }

        .file-input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .selected-file {
            min-height: 38px;
            margin: 12px 0;
            padding: 10px 12px;
            border-radius: 8px;
            color: #344054;
            background: #f7faf9;
            border: 1px solid #d0d5dd;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .submit-btn {
            width: 100%;
            min-height: 50px;
            border: 0;
            border-radius: 8px;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #2563eb);
            cursor: pointer;
            font-size: 15px;
            font-weight: 900;
            box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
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
            .upload-page {
                padding: 24px;
            }

            .upload-grid {
                grid-template-columns: minmax(0, 1fr) 340px;
                align-items: start;
            }
        }
    </style>
</head>
<body>
    @section('page-title', 'Upload File')
    @section('page-subtitle', 'Import products from Excel')
    @include('partials.app-menu')

    <main class="upload-page">
        <section class="upload-hero">
            <p class="eyebrow">Product import</p>
            <h1>Upload barcode product sheet.</h1>
            <p>Select the Excel file exported from your product workflow. After upload, products will be available for barcode search and challan creation.</p>
        </section>

        <section class="upload-grid">
            <div class="upload-card">
                @if(session('success'))
                    <div class="notice success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="notice error">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('upload.file') }}" enctype="multipart/form-data">
                    @csrf

                    <label class="drop-zone" for="file">
                        <span>
                            <span class="drop-icon">
                                @include('partials.dashboard-icon-upload')
                            </span>
                            <strong>Choose Excel file</strong>
                            <span>Tap here to select `.xlsx`, `.xls`, or compatible import file.</span>
                        </span>
                        <input id="file" class="file-input" type="file" name="file" required onchange="showSelectedFile(this)">
                    </label>

                    <div id="selectedFile" class="selected-file">No file selected</div>

                    <button type="submit" class="submit-btn">Upload Excel</button>
                </form>
            </div>

            <aside class="guide-card">
                <h2>Before Upload</h2>
                <div class="guide-list">
                    <div class="guide-step"><span class="step-no">1</span><strong>Check columns<span>Keep barcode, bale, meter, and party data clean.</span></strong></div>
                    <div class="guide-step"><span class="step-no">2</span><strong>Select file<span>Use the latest product Excel sheet.</span></strong></div>
                    <div class="guide-step"><span class="step-no">3</span><strong>Import<span>Uploaded items become available in product list.</span></strong></div>
                </div>
            </aside>
        </section>
    </main>

    <script>
        function showSelectedFile(input) {
            const label = document.getElementById('selectedFile');
            label.textContent = input.files && input.files.length ? input.files[0].name : 'No file selected';
        }
    </script>
</body>
</html>
