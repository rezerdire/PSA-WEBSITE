<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $psa_id }} - PSA MIDYEAR 2026 CERTIFICATE</title>
    <style>
        @page { size: letter portrait; margin: 0; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; width: 215.9mm; height: 279.4mm; }
        body { color: #000; font-family: Times, 'Times New Roman', serif; }
        .page {
            position: relative;
            width: 215.9mm;
            height: 279.4mm;
            overflow: hidden;
            background: #fff;
        }
        .artwork {
            position: absolute;
            z-index: 0;
            top: 7mm;
            left: 7mm;
            width: 201.9mm;
            height: 265.4mm;
        }
        .text-layer,
        .signature-layer { position: absolute; z-index: 1; inset: 0; }
        .centered { position: absolute; left: 10mm; width: 195.9mm; text-align: center; }
        .organization { top: 41mm; font-size: 6.6mm; font-weight: 700; letter-spacing: .12mm; white-space: nowrap; }
        .presents { top: 52mm; left: 0; width: 215.9mm; font-size: 4.9mm; line-height: 1; font-style: italic; text-align: center; }
        .title { top: 63mm; font-family: Times, 'Times New Roman', serif; font-size: 15mm; line-height: 1; font-weight: 400; font-style: italic; letter-spacing: .7mm; }
        .to { top: 82.5mm; left: 0; width: 215.9mm; font-size: 4.8mm; line-height: 1; font-style: italic; text-align: center; }
        .recipient { top: 91mm; font-size: 8.1mm; line-height: 1; font-weight: 700; white-space: nowrap; }
        .attendance { top: 103mm; font-size: 4.8mm; font-style: italic; }
        .convention-name { top: 113mm; font-size: 8mm; line-height: 1; }
        .theme-intro { top: 126mm; font-size: 4.8mm; font-style: italic; }
        .theme { top: 136mm; font-size: 7.3mm; line-height: 1.03; font-style: italic; }
        .theme strong { font-size: 7.5mm; font-weight: 700; font-style: italic; }
        .theme-subtitle { font-style: normal; }
        .venue { top: 163mm; font-size: 5mm; line-height: 1.12; font-style: italic; }
        .sig-table { position: absolute; left: 0; width: 215.9mm; border-collapse: collapse; table-layout: fixed; text-align: center; }
        .top-signatures { top: 211mm; }
        .bottom-signature { top: 239mm; }
        .certificate-details { top: 255mm; }
        .sig-cell { width: 50%; vertical-align: top; text-align: center; }
        .sig-name { font-size: 4.8mm; line-height: 1.05; white-space: nowrap; }
        .sig-title { font-size: 4.5mm; line-height: 1.1; }
        .cpd { font-size: 3.2mm; line-height: 1.1; font-weight: 700; }
    </style>
</head>
<body>
    <div class="page">
        <img class="artwork" src="data:image/jpeg;base64,{{ $template }}" alt="">

        <div class="text-layer">
            <div class="centered organization">PHILIPPINE SOCIETY OF ANESTHESIOLOGISTS, INC.</div>
            <div class="centered presents">presents this</div>
            <div class="centered title">Certificate of Attendance</div>
            <div class="centered to">to</div>
            <div class="centered recipient">{{ strtoupper(trim($first_name.' '.$middle_name.' '.$last_name)) }}, MD</div>
            <div class="centered attendance">for having attended the</div>
            <div class="centered convention-name">PSA MIDYEAR CONVENTION {{ $convention['year'] }}</div>
            <div class="centered theme-intro">with the theme</div>
            <div class="centered theme"><strong>BREAKING BARRIERS:</strong><br><span class="theme-subtitle">ADVANCING ANESTHESIA<br>IN A RESOURCE - LIMITED ENVIRONMENT</span></div>
            <div class="centered venue">held at KCC Events and Convention Center, {{ $convention['location'] }}<br>on {{ $convention['dates'] }}</div>
        </div>

        <div class="signature-layer">
            <table class="sig-table top-signatures">
                <tr>
                    <td class="sig-cell">
                        <div class="sig-name">JOSELITO T. MORETE, MD, FPSA</div>
                        <div class="sig-title">Secretary, PSA, Inc.</div>
                    </td>
                    <td class="sig-cell">
                        <div class="sig-name">MA. JANETH B. SERRANO, MD, FPSA</div>
                        <div class="sig-title">Vice President, PSA, Inc.</div>
                        <div class="sig-title">Chairperson, Committee on CPD</div>
                    </td>
                </tr>
            </table>
            <table class="sig-table bottom-signature">
                <tr>
                    <td class="sig-cell">
                        <div class="sig-name">FRANCIS B. MAYUGA, MD, FPSA</div>
                        <div class="sig-title">President, PSA, Inc.</div>
                    </td>
                </tr>
            </table>
            <table class="sig-table certificate-details">
                <tr>
                    <td class="sig-cell">
                        <div class="cpd">PROFESSIONAL REGULATION COMMISSION</div>
                        <div class="cpd">Program Accreditation Number : {{ $convention['accreditation_number'] }}</div>
                        <div class="cpd">CPD CREDIT : {{ $convention['cpd_units'] }} Units | Refno: {{ $ref_no }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
