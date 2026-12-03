<style>
    .inv-scope{--brand:#3364d7;--brand-dark:#2f57c9;--soft:#eef3ff;--ink:#111827;--mute:#6b7280;--line:#e5e7eb;--ok:#15803d;--warn:#b45309;--bad:#b91c1c;color:var(--ink);font-size:15px;line-height:1.5}
    .inv-scope, .inv-scope *{box-sizing:border-box}
    .inv-scope .inv-wrap{max-width:1180px;margin:0 auto;padding:28px 20px 60px}
    .inv-scope .inv-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:22px}
    .inv-scope .inv-head h1{margin:0;font-size:1.55rem}
    .inv-scope .inv-head p{margin:4px 0 0;color:var(--mute)}
    .inv-scope .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(17,24,39,.04)}
    .inv-scope .card + .card{margin-top:18px}
    .inv-scope .card h2{margin:0 0 12px;font-size:1.05rem}
    .inv-scope .grid{display:grid;gap:18px}
    .inv-scope .grid-3{grid-template-columns:repeat(auto-fill,minmax(300px,1fr))}
    .inv-scope .grid-2{grid-template-columns:repeat(auto-fit,minmax(280px,1fr))}
    .inv-scope .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:9px;border:1px solid var(--brand);background:var(--brand);color:#fff;font:inherit;font-weight:600;font-size:.88rem;cursor:pointer;text-decoration:none}
    .inv-scope .btn:hover{background:var(--brand-dark)}
    .inv-scope .btn-ghost{background:#fff;color:var(--brand)}
    .inv-scope .btn-ghost:hover{background:var(--soft)}
    .inv-scope .btn-danger{background:#fff;color:var(--bad);border-color:#fecaca}
    .inv-scope .btn-danger:hover{background:#fef2f2}
    .inv-scope .btn-ok{background:var(--ok);border-color:var(--ok)}
    .inv-scope .btn-sm{padding:6px 11px;font-size:.8rem}
    .inv-scope .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.74rem;font-weight:700;background:#e5e7eb;color:#374151}
    .inv-scope .b-draft{background:#e5e7eb;color:#374151}
    .inv-scope .b-pending,.inv-scope .b-requested,.inv-scope .b-interested{background:#fef3c7;color:var(--warn)}
    .inv-scope .b-approved,.inv-scope .b-accepted,.inv-scope .b-confirmed{background:#dcfce7;color:var(--ok)}
    .inv-scope .b-rejected,.inv-scope .b-declined,.inv-scope .b-denied{background:#fee2e2;color:var(--bad)}
    .inv-scope .b-closed{background:#e0e7ff;color:#3730a3}
    .inv-scope .b-match{background:#dbeafe;color:#1d4ed8}
    .inv-scope .alert{padding:12px 16px;border-radius:10px;margin-bottom:18px;font-weight:500}
    .inv-scope .alert-success{background:#dcfce7;color:#166534}
    .inv-scope .alert-error{background:#fee2e2;color:#991b1b}
    .inv-scope .alert-info{background:#e0f2fe;color:#075985}
    .inv-scope label{display:block;font-weight:600;font-size:.86rem;margin:0 0 5px}
    .inv-scope input[type=text],.inv-scope input[type=number],.inv-scope input[type=url],.inv-scope input[type=datetime-local],.inv-scope select,.inv-scope textarea,.inv-scope input[type=file]{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:9px;font:inherit;background:#fff}
    .inv-scope textarea{min-height:90px;resize:vertical}
    .inv-scope .field{margin-bottom:16px}
    .inv-scope .hint{color:var(--mute);font-size:.8rem;margin-top:4px}
    .inv-scope .err{color:var(--bad);font-size:.82rem;margin-top:4px}
    .inv-scope .checks{display:flex;flex-wrap:wrap;gap:8px 18px}
    .inv-scope .checks label{font-weight:500;display:flex;gap:6px;align-items:center;margin:0}
    .inv-scope .meta{color:var(--mute);font-size:.84rem}
    .inv-scope .kv{display:grid;grid-template-columns:170px 1fr;gap:8px 14px}
    .inv-scope .kv dt{color:var(--mute);font-weight:600}
    .inv-scope .kv dd{margin:0;white-space:pre-line}
    .inv-scope table{width:100%;border-collapse:collapse}
    .inv-scope th,.inv-scope td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line);vertical-align:top;font-size:.88rem}
    .inv-scope th{color:var(--mute);font-weight:600}
    .inv-scope .row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
    .inv-scope .filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
    .inv-scope .filters input,.inv-scope .filters select{width:auto;min-width:150px}
    .inv-scope .pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
    .inv-scope .pill{padding:7px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none;font-weight:600;font-size:.84rem}
    .inv-scope .pill.active{background:var(--brand);border-color:var(--brand);color:#fff}
    .inv-scope .opp h3{margin:6px 0 4px;font-size:1.05rem}
    .inv-scope .opp .amt{font-weight:700;color:var(--brand);margin:8px 0}
    .inv-scope .empty{text-align:center;color:var(--mute);padding:38px 10px}
    .inv-scope details.inline{margin-top:8px}
    .inv-scope details.inline summary{cursor:pointer;color:var(--brand);font-weight:600;font-size:.84rem}
    .inv-scope .disclaimer{font-size:.78rem;color:var(--mute);margin-top:18px}
    @media(max-width:640px){.inv-scope .kv{grid-template-columns:1fr}.inv-scope .inv-head h1{font-size:1.3rem}}
</style>