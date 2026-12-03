<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Certificate – {{ $webinar->title }}</title>
<style>
    @page { size: A4 landscape; margin: 0; }
    html, body { margin: 0; padding: 0; }
    body { font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif; color: #1f2937; background: #eef1f6; }

    .toolbar { text-align: center; padding: 14px; font-family: Arial, sans-serif; }
    .toolbar button, .toolbar a {
        display: inline-block; margin: 0 4px; padding: 9px 18px; border-radius: 8px; border: 0;
        background: #3376F2; color: #fff; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer;
    }
    .toolbar a.alt { background: #fff; color: #3376F2; border: 1px solid #3376F2; }

    .scroll { overflow-x: auto; padding-bottom: 20px; }
    .sheet { width: 842pt; height: 595pt; margin: 0 auto; background: #fff; position: relative; }

    .outer { position: absolute; top: 22pt; left: 22pt; width: 782pt; height: 539pt; border: 4pt solid #1d4ed8; }
    .inner { position: absolute; top: 10pt; left: 10pt; width: 758pt; height: 515pt; border: 1pt solid #93b4f5; text-align: center; }

    .brand    { margin-top: 34pt; font-size: 11pt; letter-spacing: 4pt; color: #1d4ed8; text-transform: uppercase; font-weight: bold; }
    .title    { margin-top: 14pt; font-size: 40pt; letter-spacing: 6pt; color: #111827; font-weight: bold; }
    .subtitle { margin-top: 2pt; font-size: 14pt; letter-spacing: 7pt; color: #6b7280; }
    .certify  { margin-top: 26pt; font-size: 12pt; color: #6b7280; font-style: italic; }
    .name     { display: inline-block; margin-top: 12pt; padding: 0 40pt 6pt; font-size: 30pt; font-style: italic; color: #1d4ed8; border-bottom: 1pt solid #9ca3af; }
    .body     { margin-top: 20pt; font-size: 12pt; color: #374151; line-height: 1.7; }
    .event    { margin-top: 6pt; font-size: 19pt; font-weight: bold; color: #111827; padding: 0 60pt; }
    .meta     { margin-top: 10pt; font-size: 11pt; color: #6b7280; }

    .foot { position: absolute; bottom: 30pt; left: 50pt; width: 658pt; }
    .foot table { width: 100%; border-collapse: collapse; }
    .foot td { text-align: center; vertical-align: bottom; font-size: 10pt; color: #4b5563; width: 33%; }
    .line { border-top: 1pt solid #9ca3af; margin: 0 20pt; padding-top: 5pt; }
    .seal { display: inline-block; width: 62pt; height: 62pt; border: 3pt double #1d4ed8; border-radius: 50%; color: #1d4ed8; font-size: 9pt; font-weight: bold; line-height: 62pt; letter-spacing: 1pt; }
    .certno { position: absolute; bottom: 8pt; width: 100%; text-align: center; font-size: 8pt; color: #9ca3af; letter-spacing: 1pt; }

    @media print {
        body { background: #fff; }
        .toolbar { display: none; }
        .scroll { overflow: visible; padding: 0; }
    }
</style>
</head>
<body>

@unless($isPdf)
    <div class="toolbar">
        <button onclick="window.print()">🖨 Print / Save as PDF</button>
        <a class="alt" href="javascript:history.back()">← Back</a>
    </div>
@endunless

<div class="scroll">
<div class="sheet">
    <div class="outer">
        <div class="inner">

            <div class="brand">{{ $appName }}</div>
            <div class="title">CERTIFICATE</div>
            <div class="subtitle">OF ATTENDANCE</div>

            <div class="certify">This is to certify that</div>
            <div class="name">{{ $studentName }}</div>

            <div class="body">has successfully attended the {{ $webinar->type }}</div>
            <div class="event">{{ $webinar->title }}</div>

            <div class="meta">
                @if($webinar->category) {{ $webinar->category }} &nbsp;•&nbsp; @endif
                {{ $webinar->scheduled_date->format('d F Y') }}
                @if($webinar->duration) &nbsp;•&nbsp; {{ $webinar->duration }} @endif
            </div>

            <div class="foot">
                <table>
                    <tr>
                        <td>
                            <div class="line">{{ $webinar->scheduled_date->format('d M Y') }}<br>Date</div>
                        </td>
                        <td><span class="seal">VERIFIED</span></td>
                        <td>
                            <div class="line">{{ $mentorName }}<br>Mentor</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="certno">CERTIFICATE NO. {{ $certificateNo }}</div>
        </div>
    </div>
</div>
</div>

</body>
</html>
