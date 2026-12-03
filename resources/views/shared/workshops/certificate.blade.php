<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Certificate - {{ $workshop->title }}</title>
<style>
@page{size:A4 landscape;margin:0}
body{margin:0;font-family:Georgia,serif;background:#f3f4f6;display:grid;place-items:center;min-height:100vh}
.cert{width:1000px;max-width:96vw;background:#fff;border:14px solid #3364d7;padding:60px 70px;text-align:center;box-shadow:0 10px 40px rgba(0,0,0,.12)}
.cert h1{font-size:2.6rem;margin:0 0 8px;color:#2f57c9;letter-spacing:.06em}
.cert .name{font-size:2.2rem;margin:18px 0;border-bottom:2px solid #d1d5db;display:inline-block;padding:0 40px 6px}
.cert p{font-size:1.1rem;color:#374151;margin:10px 0}
.row{display:flex;justify-content:space-between;margin-top:60px;font-size:.95rem;color:#4b5563}
button{margin:16px;padding:10px 20px;border:0;border-radius:8px;background:#3364d7;color:#fff;cursor:pointer}
@media print{button{display:none}body{background:#fff}.cert{box-shadow:none}}
</style>
</head>
<body>
<div>
    <div class="cert">
        <p style="letter-spacing:.2em;text-transform:uppercase">Tech Leaders Network</p>
        <h1>CERTIFICATE OF COMPLETION</h1>
        <p>This is to certify that</p>
        <div class="name">{{ $member->name }}</div>
        <p>has successfully participated in the hands-on workshop</p>
        <p style="font-size:1.5rem;color:#111827"><strong>{{ $workshop->title }}</strong></p>
        <p>held on {{ $workshop->workshop_date->format('d F Y') }}, conducted by {{ $workshop->mentor->name ?? 'the mentor' }}.</p>
        <div class="row">
            <span>Issued: {{ $registration->certificate_issued_at->format('d M Y') }}</span>
            <span>Certificate ID: WS-{{ $workshop->id }}-{{ $registration->id }}</span>
        </div>
    </div>
    <div style="text-align:center"><button onclick="window.print()">Print / Save as PDF</button></div>
</div>
</body>
</html>