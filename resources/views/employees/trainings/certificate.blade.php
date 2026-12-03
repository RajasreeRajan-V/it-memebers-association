{{-- resources/views/employees/trainings/certificate.blade.php --}}
@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'Certificate')

@section('content')

@php
    $employeeName = auth()->user()->name;
    $mentorName  = $training->mentor->name ?? null;
    $issuedOn    = optional($certificate->issued_at)->format('d F Y');
@endphp

<style>
    :root {
        --ct-ink: #1B2437;
        --ct-muted: #6B7280;
        --ct-line: #D9DEE7;
        --ct-accent: #3376F2;
        --ct-bg: #F6F8FC;
    }

    .ct-page,
    .ct-page * { box-sizing: border-box; -webkit-text-size-adjust: 100%; }

    .ct-page {
        background: var(--ct-bg);
        min-height: 100vh;
        padding: 30px 28px 50px;
        overflow-x: hidden;
        color: var(--ct-ink);
    }

    .ct-wrap { max-width: 980px; margin: 0 auto; }

    /* toolbar */
    .ct-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; flex-wrap: wrap; margin-bottom: 18px;
    }
    .ct-back {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--ct-muted); text-decoration: none; font-size: 13.5px; font-weight: 600;
    }
    .ct-back:hover { color: var(--ct-accent); }

    .ct-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        height: 42px; padding: 0 20px; border: 0; border-radius: 10px;
        background: var(--ct-accent); color: #fff; cursor: pointer;
        font-family: inherit; font-size: 13.5px; font-weight: 700;
        box-shadow: 0 8px 18px rgba(51,118,242,.22); transition: .2s ease;
    }
    .ct-btn:hover { background: #245ED1; }
    .ct-btn:disabled { opacity: .7; cursor: wait; }

    /* certificate */
    .ct-paper {
        background: #fff;
        border: 1px solid #E4E8F0;
        border-radius: 6px;
        box-shadow: 0 10px 34px rgba(31,41,55,.08);
        padding: 14px;
    }

    .ct-frame {
        border: 1px solid var(--ct-line);
        padding: clamp(32px, 6vw, 64px) clamp(20px, 6vw, 70px);
        text-align: center;
        position: relative;
    }

    /* thin accent corners */
    .ct-frame::before,
    .ct-frame::after {
        content: ""; position: absolute; width: 46px; height: 46px; pointer-events: none;
    }
    .ct-frame::before { top: -1px; left: -1px; border-top: 3px solid var(--ct-accent); border-left: 3px solid var(--ct-accent); }
    .ct-frame::after  { bottom: -1px; right: -1px; border-bottom: 3px solid var(--ct-accent); border-right: 3px solid var(--ct-accent); }

    .ct-org {
        font-size: clamp(11px, 1.6vw, 13px);
        font-weight: 700; letter-spacing: 3px; text-transform: uppercase;
        color: var(--ct-muted);
    }

    .ct-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(26px, 5.4vw, 46px);
        font-weight: 700; letter-spacing: .5px; line-height: 1.15;
        margin: 16px 0 6px; color: var(--ct-ink);
    }

    .ct-sub {
        font-size: clamp(10.5px, 1.5vw, 12.5px);
        letter-spacing: 3px; text-transform: uppercase; color: var(--ct-muted);
    }

    .ct-rule { width: 54px; height: 2px; background: var(--ct-accent); border: 0; margin: 26px auto; opacity: 1; }

    .ct-text { font-size: clamp(13px, 1.9vw, 15px); color: var(--ct-muted); margin: 0; }

    .ct-name {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(26px, 5vw, 42px);
        font-weight: 600; font-style: italic; color: var(--ct-ink);
        margin: 12px auto 14px; padding-bottom: 10px;
        border-bottom: 1px solid var(--ct-line);
        max-width: 640px; word-break: break-word; line-height: 1.25;
    }

    .ct-training {
        font-size: clamp(17px, 3vw, 24px);
        font-weight: 700; color: var(--ct-ink);
        margin: 12px auto 0; max-width: 640px; line-height: 1.4; word-break: break-word;
    }

    /* footer */
    .ct-footer {
        display: grid; grid-template-columns: 1fr auto 1fr; align-items: end;
        gap: 20px; margin-top: clamp(32px, 5vw, 54px);
    }
    .ct-sign { text-align: center; }
    .ct-sign-line { border-top: 1px solid var(--ct-ink); padding-top: 8px; max-width: 220px; margin: 0 auto; }
    .ct-sign-value { font-size: 14px; font-weight: 700; word-break: break-word; }
    .ct-sign-label { font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase; color: var(--ct-muted); margin-top: 2px; }

    .ct-seal {
        width: 74px; height: 74px; border-radius: 50%;
        border: 1.5px solid var(--ct-accent); color: var(--ct-accent);
        display: flex; align-items: center; justify-content: center;
        position: relative; margin: 0 auto;
    }
    .ct-seal::after {
        content: ""; position: absolute; inset: 5px;
        border: 1px dashed rgba(51,118,242,.45); border-radius: 50%;
    }

    .ct-number {
        margin-top: 28px; font-size: 11px; letter-spacing: .8px;
        color: #9AA3B2; word-break: break-all;
    }
    .ct-number strong { color: var(--ct-muted); font-weight: 700; }

    /* mobile */
    @media (max-width: 768px) {
        .ct-page { padding: 18px 12px 32px; }
        .ct-toolbar { flex-direction: column-reverse; align-items: stretch; }
        .ct-back { justify-content: center; }
        .ct-btn { width: 100%; height: 46px; }
        .ct-paper { padding: 8px; }
        .ct-footer { grid-template-columns: 1fr; gap: 22px; }
        .ct-seal { order: -1; }
        .ct-rule { margin: 20px auto; }
    }

    @media (max-width: 380px) {
        .ct-page { padding: 14px 8px 28px; }
        .ct-org, .ct-sub { letter-spacing: 2px; }
    }

    /* fixed-size A4 landscape layout used only while generating the PDF */
    .ct-export {
        position: fixed; top: 0; left: 0; z-index: -1; pointer-events: none;
        width: 1123px; height: 794px; overflow: hidden;
        border: 0; border-radius: 0; box-shadow: none; padding: 20px; background: #fff;
    }
    .ct-export .ct-frame {
        height: 100%; display: flex; flex-direction: column; justify-content: center;
        padding: 40px 100px;
    }
    .ct-export .ct-org { font-size: 13px; }
    .ct-export .ct-title { font-size: 50px; }
    .ct-export .ct-sub { font-size: 13px; }
    .ct-export .ct-text { font-size: 16px; }
    .ct-export .ct-name { font-size: 44px; }
    .ct-export .ct-training { font-size: 26px; }
    .ct-export .ct-rule { margin: 26px auto; }
    .ct-export .ct-footer { grid-template-columns: 1fr auto 1fr; gap: 20px; margin-top: 50px; }
    .ct-export .ct-seal { order: 0; }
</style>

<div class="ct-page">
<div class="ct-wrap">

    <div class="ct-toolbar">
        <a href="{{ route('employee.trainings.my-trainings') }}" class="ct-back">
            <i class="bi bi-arrow-left"></i> Back to My Trainings
        </a>

        <button type="button" class="ct-btn" id="ctDownload">
            <i class="bi bi-download"></i> Download Certificate (PDF)
        </button>
    </div>

    <div class="ct-paper" id="ctPaper">
        <div class="ct-frame">

            <div class="ct-org">Tech Leaders Network</div>

            <h1 class="ct-title">Certificate</h1>
            <div class="ct-sub">of Completion</div>

            <hr class="ct-rule">

            <p class="ct-text">This is to certify that</p>

            <div class="ct-name">{{ $employeeName }}</div>

            <p class="ct-text">has successfully completed the training program</p>

            <div class="ct-training">{{ $training->title }}</div>

            <div class="ct-footer">

                <div class="ct-sign">
                    <div class="ct-sign-line">
                        <div class="ct-sign-value">{{ $issuedOn ?: '—' }}</div>
                        <div class="ct-sign-label">Date Issued</div>
                    </div>
                </div>

                <div class="ct-seal">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l2.4 1.9 3-.2 1 2.8 2.6 1.6-.9 2.9.9 2.9-2.6 1.6-1 2.8-3-.2L12 22l-2.4-1.9-3 .2-1-2.8-2.6-1.6.9-2.9-.9-2.9 2.6-1.6 1-2.8 3 .2z"/>
                        <path d="M8.5 12.2l2.4 2.4 4.6-4.8"/>
                    </svg>
                </div>

                <div class="ct-sign">
                    <div class="ct-sign-line">
                        <div class="ct-sign-value">{{ $mentorName ?: '—' }}</div>
                        <div class="ct-sign-label">Mentor</div>
                    </div>
                </div>

            </div>

            <div class="ct-number">
                Certificate No: <strong>{{ $certificate->certificate_number }}</strong>
            </div>

        </div>
    </div>

</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    var btn      = document.getElementById('ctDownload');
    var fileName = @json('Certificate-' . \Illuminate\Support\Str::slug($training->title) . '.pdf');

    btn.addEventListener('click', async function () {

        var label = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Preparing PDF...';

        var clone = document.getElementById('ctPaper').cloneNode(true);
        clone.removeAttribute('id');
        clone.classList.add('ct-export');
        document.body.appendChild(clone);

        try {
            if (document.fonts && document.fonts.ready) { await document.fonts.ready; }

            var canvas = await html2canvas(clone, {
                scale: 2,
                backgroundColor: '#ffffff',
                width: 1123,
                height: 794,
                windowWidth: 1123,
                useCORS: true
            });

            var pdf = new window.jspdf.jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
            pdf.addImage(canvas.toDataURL('image/png'), 'PNG', 0, 0, 297, 210);
            pdf.save(fileName);
        } catch (e) {
            alert('Could not generate the PDF. Please try again.');
        } finally {
            clone.remove();
            btn.disabled = false;
            btn.innerHTML = label;
        }
    });
});
</script>

@endsection