<style>
.ws-page{--brand:#3364d7;--brand-dark:#2f57c9;--soft:#e9f0ff;--ink:#111827;--ink-soft:#4b5563;--line:rgba(17,24,39,.1);
  max-width:1240px;margin:0 auto;padding:28px 32px 60px;font-family:"Inter","Segoe UI",system-ui,sans-serif;color:var(--ink)}
.ws-page *{box-sizing:border-box}
.ws-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.ws-head h1{font-size:1.6rem;margin:0}
.ws-head p{margin:4px 0 0;color:var(--ink-soft);font-size:.92rem}
.ws-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border:0;border-radius:10px;background:var(--brand);color:#fff;font:600 .88rem inherit;text-decoration:none;cursor:pointer}
.ws-btn:hover{background:var(--brand-dark)}
.ws-btn.ghost{background:var(--soft);color:var(--brand)}
.ws-btn.danger{background:#fee2e2;color:#b91c1c}
.ws-btn.sm{padding:7px 12px;font-size:.8rem}
.ws-btn[disabled]{opacity:.5;cursor:not-allowed}
.ws-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 2px 12px rgba(17,24,39,.04)}
.ws-badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600;background:var(--soft);color:var(--brand)}
.ws-badge.green{background:#dcfce7;color:#15803d}.ws-badge.amber{background:#fef3c7;color:#b45309}
.ws-badge.red{background:#fee2e2;color:#b91c1c}.ws-badge.gray{background:#f3f4f6;color:#4b5563}
.ws-alert{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.9rem}
.ws-alert.ok{background:#dcfce7;color:#166534}.ws-alert.err{background:#fee2e2;color:#991b1b}
.ws-field{margin-bottom:16px}
.ws-field label{display:block;font-weight:600;font-size:.84rem;margin-bottom:6px}
.ws-field label .req{color:#dc2626}
.ws-field input[type=text],.ws-field input[type=url],.ws-field input[type=date],.ws-field input[type=time],
.ws-field input[type=number],.ws-field input[type=file],.ws-field select,.ws-field textarea{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:9px;font:inherit;font-size:.9rem;background:#fff}
.ws-field textarea{min-height:90px;resize:vertical}
.ws-field input:focus,.ws-field select:focus,.ws-field textarea:focus{outline:2px solid var(--brand);outline-offset:1px;border-color:var(--brand)}
.ws-hint{font-size:.76rem;color:var(--ink-soft);margin-top:4px}
.ws-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.ws-radio{display:flex;gap:18px;font-size:.9rem}
.ws-section-title{display:flex;align-items:center;gap:12px;margin:0 0 18px;font-size:1.05rem}
.ws-section-title span{width:32px;height:32px;border-radius:50%;background:var(--brand);color:#fff;display:grid;place-items:center;font-size:.8rem}
.ws-table{width:100%;border-collapse:collapse;font-size:.88rem}
.ws-table th{text-align:left;padding:10px 12px;color:var(--ink-soft);font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid var(--line)}
.ws-table td{padding:12px;border-bottom:1px solid var(--line);vertical-align:middle}
.ws-empty{text-align:center;padding:50px 20px;color:var(--ink-soft)}
@media(max-width:768px){.ws-page{padding:20px 16px 50px}}
</style>