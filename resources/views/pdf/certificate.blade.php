<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AfriSportPro Certificate</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Sora:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Sora', Inter, sans-serif;
            background: #fff;
            padding: 0;
            margin: 0;
            position: relative;
            /* Landscape A4: 297mm x 210mm, with 10mm = ~38px at 96dpi */
            width: 1122px;
            height: 793px;
            box-sizing: border-box;
            border: 10px solid #1a8731;
            /* Deep green border */
            overflow: hidden;
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        .watermark {
            position: absolute;
            opacity: 0.05;
            width: 70%;
            top: 20%;
            left: 15%;
            z-index: 0;
        }

        .logo {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 10px;
            z-index: 2;
            position: relative;
        }

        .title {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            color: #1a8731;
            margin-top: 10px;
            font-family: 'Sora', sans-serif;
            z-index: 2;
            position: relative;
        }

        .subtitle {
            text-align: center;
            font-size: 18px;
            margin-bottom: 24px;
            z-index: 2;
            position: relative;
        }

        .content {
            text-align: center;
            font-size: 17px;
            line-height: 1.5;
            padding: 0 60px;
            margin-top: 16px;
            z-index: 2;
            position: relative;
        }

        .badge {
            margin: 16px auto 0 auto;
            width: 100px;
            display: block;
            z-index: 2;
            position: relative;
        }

        .signature {
            margin-top: 28px;
            text-align: center;
            z-index: 2;
            position: relative;
        }

        .footer {
            position: absolute;
            bottom: 18px;
            width: 100%;
            text-align: center;
            font-size: 13px;
            color: #666;
            z-index: 2;
        }

        .cert-id {
            position: absolute;
            top: 18px;
            right: 28px;
            font-size: 13px;
            color: #888;
            z-index: 2;
        }

        .cert-id-bold {
            position: absolute;
            top: 44px;
            right: 28px;
            font-size: 15px;
            color: #1a8731;
            font-weight: bold;
            z-index: 2;
        }

        .qr-code {
            position: absolute;
            left: 28px;
            bottom: 28px;
            text-align: center;
            z-index: 2;
        }

        .qr-code p {
            margin-bottom: 2px;
            font-size: 11px;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="cert-id">Certificate ID: {{ $certificate->certificate_id }}</div>
    <div class="cert-id-bold">
        Registration ID: {{ $certificate->certificate_id }}
    </div>

    {{-- Logo --}}
    <div class="logo">
        <img src="{{ public_path('logo.png') }}" width="120">
    </div>

    <div class="title">Certificate of Official Registration</div>
    <div class="subtitle">AfriSportPro Youth League</div>

    {{-- Ribbon badge / Golden Seal --}}
    <img src="{{ public_path('images/badge.png') }}" class="badge" alt="Official Seal">

    {{-- Main Content --}}
    <div class="content">
        This Certificate is Proudly Awarded to<br><br>
        <strong style="font-size: 32px; text-transform:uppercase;">{{ $certificate->academy_name }}</strong><br><br>
        for the successful registration and official participation in the<br>
        <strong>AfriSportPro Youth League {{ \Carbon\Carbon::parse($certificate->issue_date)->year }}</strong>.<br><br>
        As a registered club, {{ $certificate->academy_name }} is now recognized as part of the mission to revolutionize
        youth football development in Nigeria — advancing player development, global scouting opportunities, and
        competitive excellence.<br><br>
        <span style="font-size:17px;color:#888;">This is a league membership/registration certificate, not a license to operate a football academy.</span><br><br>
        Welcome to Africa’s leading youth football movement.
    </div>

    {{-- Signature & Stamp Space --}}
    <div class="signature">
        <p>Issued on {{ \Carbon\Carbon::parse($certificate->issue_date)->format('F j, Y') }}</p>
        <p style="margin-top: 60px;"><strong>[Ugwu Chukwuebuka]</strong><br>CEO, AfriSportPro</p>
        <div style="margin-top:30px;min-height:40px;">
            <span style="display:inline-block;border:2px dashed #1a8731;padding:8px 24px;border-radius:8px;color:#1a8731;font-size:15px;">Official Stamp/Signature</span>
        </div>
    </div>

    {{-- Watermark (centered AfriSportPro shield/logo) --}}
    <img src="{{ public_path('logo.png') }}" class="watermark" alt="Watermark">

    {{-- QR Code --}}
    <div class="qr-code">
        <p>Scan to Verify</p>
        <img src="data:image/png;base64,{{ base64_encode( SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate(route('verify', ['certificate_id' => $certificate->certificate_id]))) }}" alt="QR Code">
    </div>

    <div class="footer">
        “Building Africa’s Next Generation of Football Legends”<br>
        www.afrisportpro.com
    </div>

</body>

</html>
{{--
    This Blade template generates a certificate for the AfriSportPro Youth League.
    It is landscape, single-page, and print-ready for A4. It includes a watermark, logo, title, subtitle, badge, main content, signature, and footer.
    The certificate ID is dynamically generated based on the provided data.
--}}
