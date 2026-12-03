@extends('layouts.app')

@section('content')

<style>
    :root {
        --sd-blue: #3376F2;
        --sd-blue-dark: #245ed0;
        --sd-indigo: #6c5ce7;
        --sd-bg: #f4f7fd;
        --sd-card: #ffffff;
        --sd-text: #131c31;
        --sd-muted: #6b7690;
        --sd-border: #e6ecf6;
        --sd-shadow: 0 8px 24px rgba(35, 66, 120, .07);
    }

    .sd-page { background: var(--sd-bg); padding: 20px 0 52px; }
    .sd-page .container { max-width: 1240px; }

    /* ================= HERO (RESUME-FEEDBACK STYLE) ================= */
    .sd-hero {
        position: relative; overflow: hidden;
        margin-bottom: 22px; padding: 40px 46px;
        border: 1px solid #DCE7FB; border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: 0 8px 28px rgba(31, 41, 55, .06);
    }
    .sd-hero::after {
        content: ""; position: absolute; right: -90px; top: 40px;
        width: 260px; height: 260px; border-radius: 50%;
        background: rgba(124, 77, 255, .07); z-index: 0; pointer-events: none;
    }
    .sd-hero-grid {
        position: relative; z-index: 2;
        display: grid; grid-template-columns: auto minmax(0, 1fr) auto;
        gap: 40px; align-items: center;
    }
    .sd-hero-content { min-width: 0; }

    .sd-hero-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        margin-bottom: 18px; padding: 6px 14px;
        border: 1px solid #D9E6FF; border-radius: 999px; background: #fff;
        color: var(--sd-blue); font-size: 12px; font-weight: 700;
    }
    .sd-hero-title {
        margin: 0 0 14px; color: #172033;
        font-size: 38px; line-height: 1.15; font-weight: 800; letter-spacing: -0.6px;
    }
    .sd-hero-title .blue {
        display: block;
        background: linear-gradient(90deg, #3376F2, #7C4DFF);
        -webkit-background-clip: text; background-clip: text;
        -webkit-text-fill-color: transparent; color: transparent;
    }
    .sd-hero-description {
        max-width: 460px; margin: 0 0 22px;
        color: #667085; font-size: 14.5px; line-height: 1.75;
    }
    .sd-hero-description p { margin: 0; }

    /* buttons always stay in ONE row */
    .sd-hero-actions { display: flex; flex-direction: row; align-items: center; flex-wrap: nowrap; gap: 12px; }
    .sd-hero-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 12px 20px; border: 1px solid transparent; border-radius: 11px;
        font-size: 13.5px; font-weight: 700; white-space: nowrap; text-decoration: none;
        transition: .2s ease; cursor: pointer;
    }
    .sd-hero-btn-primary { background: var(--sd-blue); color: #fff; box-shadow: 0 10px 22px rgba(51, 118, 242, .24); }
    .sd-hero-btn-primary:hover { background: var(--sd-blue-dark); color: #fff; transform: translateY(-1px); }
    .sd-hero-btn-light { background: #fff; border-color: var(--sd-blue); color: var(--sd-blue); }
    .sd-hero-btn-light:hover { background: var(--sd-blue); color: #fff; transform: translateY(-1px); }

    /* hero image (no border, centered) */
    .sd-hero-visual { display: flex; justify-content: center; align-items: center; align-self: center; justify-self: center; width: 100%; }
    .sd-hero-photo {
        display: block; height: 240px; width: auto; max-width: 100%;
        margin: 0 auto; border: 0; border-radius: 0; box-shadow: none;
        object-fit: contain; object-position: center;
        mix-blend-mode: multiply;
    }

    /* hero features */
    .sd-hero-features { justify-self: end; display: flex; flex-direction: column; gap: 22px; }
    .sd-hero-feature { display: flex; align-items: center; gap: 14px; }
    .sd-hero-feature-icon {
        display: flex; align-items: center; justify-content: center;
        width: 44px; height: 44px; flex-shrink: 0; border-radius: 50%;
    }
    .sd-hero-feature-icon svg { width: 18px; height: 18px; }
    .sd-hero-feature-icon.blue   { background: #DDE9FF; color: var(--sd-blue); }
    .sd-hero-feature-icon.purple { background: #E9E1FF; color: #7C4DFF; }
    .sd-hero-feature-icon.amber  { background: #FFF2DF; color: #EC9A31; }
    .sd-hero-feature-title { margin-bottom: 2px; color: #172033; font-size: 13.5px; font-weight: 700; }
    .sd-hero-feature-text { color: #667085; font-size: 12px; line-height: 1.5; }

    /* stats row (below hero) */
    .sd-hero-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
    .sd-mini-stat {
        display: flex; align-items: center; gap: 14px; min-width: 0;
        padding: 18px 20px; border: 1px solid #E5EAF2; border-radius: 14px;
        background: #fff; box-shadow: 0 8px 28px rgba(31, 41, 55, .06);
    }
    .sd-mini-icon {
        display: flex; align-items: center; justify-content: center;
        width: 46px; height: 46px; flex-shrink: 0; border-radius: 12px;
    }
    .sd-mini-icon svg { width: 20px; height: 20px; }
    .sd-mini-icon.blue   { background: #EAF1FF; color: var(--sd-blue); }
    .sd-mini-icon.orange { background: #FFF7E8; color: #B77908; }
    .sd-mini-icon.green  { background: #DDF5E6; color: #16A34A; }
    .sd-mini-value { margin: 0 0 3px; font-size: 22px; line-height: 1; font-weight: 700; color: #172033; }
    .sd-mini-label { margin: 0; font-size: 12.5px; font-weight: 500; color: #667085; }

    /* ---------- HERO RESPONSIVE ---------- */
    @media (max-width: 1100px) {
        .sd-hero { padding: 34px 28px; }
        .sd-hero-grid { grid-template-columns: 1fr; gap: 20px; text-align: center; }
        .sd-hero-description { margin-left: auto; margin-right: auto; }
        .sd-hero-actions { justify-content: center; }
        .sd-hero-visual { order: 3; margin-top: 6px; }
        .sd-hero-features { order: 2; justify-self: stretch; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .sd-hero-feature {
            flex-direction: column; justify-content: flex-start; gap: 10px; padding: 16px 12px;
            border: 1px solid #E1EAFA; border-radius: 16px; background: rgba(255,255,255,.7); text-align: center;
        }
    }
    @media (max-width: 768px) {
        .sd-hero { padding: 28px 20px; border-radius: 19px; margin-bottom: 18px; }
        .sd-hero-title { font-size: 27px; }
        .sd-hero-description { font-size: 14px; max-width: 100%; }
        .sd-hero-photo { height: 200px; }
        .sd-hero-stats { gap: 12px; margin-bottom: 18px; }
    }
    @media (max-width: 600px) {
        .sd-hero-actions { flex-direction: row; flex-wrap: nowrap; align-items: stretch; gap: 8px; }
        .sd-hero-actions .sd-hero-btn { flex: 1 1 0; min-width: 0; width: auto; padding: 12px 8px; gap: 6px; font-size: 12px; }
        .sd-hero-features { grid-template-columns: 1fr; gap: 10px; }
        .sd-hero-feature { padding: 14px 16px; }
        .sd-hero-visual { display: none; }
        .sd-hero-stats { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .sd-hero { padding: 24px 18px; }
        .sd-hero-title { font-size: 24px; }
        .sd-hero-description { font-size: 13px; margin-bottom: 20px; }
        .sd-hero-actions .sd-hero-btn { font-size: 11.5px; padding: 11px 6px; }
    }
    @media (max-width: 360px) {
        .sd-hero-actions .sd-hero-btn { font-size: 10.5px; gap: 4px; }
    }

    /* ================= SECTIONS ================= */
    .sd-section { margin-top: 30px; }
    .sd-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .sd-head h2 { margin: 0; font-size: 18px; font-weight: 800; color: var(--sd-text); letter-spacing: -.3px; }
    .sd-head a { color: var(--sd-blue); font-weight: 700; font-size: 13px; text-decoration: none; }
    .sd-head a:hover { color: var(--sd-blue-dark); text-decoration: underline; }
    .sd-head a[hidden] { display: none; }

    .sd-mini {
        display: inline-flex; align-items: center; justify-content: center; height: 34px; padding: 0 15px; border-radius: 9px;
        border: 1px solid #d5e2f7; background: #fff; color: var(--sd-blue); font-weight: 700; font-size: 13px;
        text-decoration: none; transition: .15s ease; white-space: nowrap; cursor: pointer;
    }
    .sd-mini:hover { background: #eef4ff; color: var(--sd-blue-dark); }
    .sd-mini-primary { background: var(--sd-blue); border-color: var(--sd-blue); color: #fff; }
    .sd-mini-primary:hover { background: var(--sd-blue-dark); color: #fff; }

    /* ---------- quick actions ---------- */
   /* ---------- quick actions ---------- */
.sd-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }

.sd-action {
    --ac: #3376F2; --acbg: #eaf1ff;
    position: relative; overflow: hidden; min-height: 176px;
    display: flex; flex-direction: column; gap: 18px;
    padding: 20px; text-decoration: none;
    background: #fff; border: 1px solid var(--sd-border); border-radius: 20px;
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
}
.sd-action.ac-purple { --ac: #7657e8; --acbg: #f0ebff; }
.sd-action.ac-green  { --ac: #12a879; --acbg: #e6faf3; }
.sd-action.ac-pink   { --ac: #e84e9a; --acbg: #ffeaf4; }

/* colored top line that grows on hover */
.sd-action::before {
    content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px;
    background: var(--ac); transform: scaleX(0); transform-origin: left; transition: transform .25s ease;
}
/* soft decorative circle in the corner */
.sd-action::after {
    content: ""; position: absolute; right: -38px; bottom: -44px; width: 130px; height: 130px;
    border-radius: 50%; background: var(--acbg); opacity: .8; transition: transform .3s ease; pointer-events: none;
}
.sd-action:hover { transform: translateY(-5px); box-shadow: 0 18px 36px rgba(35,66,120,.14); border-color: var(--acbg); }
.sd-action:hover::before { transform: scaleX(1); }
.sd-action:hover::after { transform: scale(1.25); }

.sd-action > * { position: relative; z-index: 1; }

.sd-action-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.sd-action-icon {
    width: 54px; height: 54px; border-radius: 17px; display: flex; align-items: center; justify-content: center;
    background: var(--acbg); color: var(--ac); transition: background .18s ease, color .18s ease, transform .18s ease;
}
.sd-action-icon svg { width: 25px; height: 25px; }
.sd-action:hover .sd-action-icon { background: var(--ac); color: #fff; transform: rotate(-6deg) scale(1.05); }

.sd-action-badge {
    padding: 4px 10px; border-radius: 999px; background: var(--acbg); color: var(--ac);
    font-size: 11px; font-weight: 800; white-space: nowrap;
}

.sd-action-body { flex: 1; min-width: 0; }
.sd-action-body strong { display: block; margin-bottom: 4px; color: var(--sd-text); font-size: 16px; font-weight: 800; letter-spacing: -.2px; }
.sd-action-body span { display: block; color: var(--sd-muted); font-size: 13px; line-height: 1.5; }

.sd-action-foot { display: flex; align-items: center; justify-content: space-between; color: var(--ac); font-size: 12.5px; font-weight: 800; }
.sd-action-go {
    width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    background: var(--acbg); color: var(--ac); transition: background .18s ease, color .18s ease, transform .18s ease;
}
.sd-action-go svg { width: 15px; height: 15px; }
.sd-action:hover .sd-action-go { background: var(--ac); color: #fff; transform: translateX(4px); }

    /* ---------- upcoming sessions ---------- */
    .sd-sessions { background: #fff; border: 1px solid var(--sd-border); border-radius: 16px; overflow: hidden; }
    .sd-session { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr) auto; align-items: center; gap: 24px; padding: 18px 22px; }
    .sd-session + .sd-session { border-top: 1px solid var(--sd-border); }
    .sd-session-mentor { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .sd-avatar {
        width: 50px; height: 50px; flex: 0 0 50px; border-radius: 50%; background: linear-gradient(145deg, #dfe8ff, #ece6ff);
        color: var(--sd-blue); font-size: 18px; font-weight: 800; display: flex; align-items: center; justify-content: center;
    }
    .sd-badge-green { display: inline-block; background: #e6faf3; color: #0e8f66; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 999px; margin-bottom: 5px; }
    .sd-session-mentor strong { display: block; font-size: 15px; color: var(--sd-text); }
    .sd-session-mentor small { color: var(--sd-muted); font-size: 12.5px; }
    .sd-session-info { border-left: 1px solid var(--sd-border); padding-left: 24px; min-width: 0; }
    .sd-session-info strong { display: block; font-size: 14.5px; color: var(--sd-text); margin-bottom: 8px; }
    .sd-session-meta { display: flex; flex-wrap: wrap; gap: 6px 16px; color: var(--sd-muted); font-size: 12.5px; }
    .sd-session-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .sd-session-meta svg { width: 14px; height: 14px; }
    .sd-session-actions { display: flex; flex-direction: column; gap: 8px; min-width: 130px; }

    /* ---------- card grids ---------- */
    .sd-grid.sd-panel { display: none; }
    .sd-grid.sd-panel.is-active { display: grid; }
    #sdLearn .sd-seg { margin-bottom: 16px; }

    .sd-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .sd-card {
        background: #fff; border: 1px solid var(--sd-border); border-radius: 18px; overflow: hidden;
        display: flex; flex-direction: column; transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .sd-card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px rgba(35,66,120,.13); border-color: #d3e0f6; }
    .sd-card[data-info] { cursor: pointer; }

    /* cover */
    .sd-cover { height: 168px; position: relative; overflow: hidden; background: linear-gradient(135deg, #1c2f6b, #2c4bb0 55%, #5b6ee8); }
    .sd-cover.purple { background: linear-gradient(135deg, #2a1b63, #5b3fc4 55%, #8b6cf0); }
    .sd-cover.soft { background: linear-gradient(135deg, #e6f0ff, #cfe0ff); height: 150px; }
    .sd-cover::before, .sd-cover::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); }
    .sd-cover::before { width: 170px; height: 170px; right: -40px; top: -60px; }
    .sd-cover::after { width: 110px; height: 110px; left: -30px; bottom: -50px; }
    .sd-cover.soft::before, .sd-cover.soft::after { background: rgba(255,255,255,.55); }
    .sd-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; transition: transform .35s ease; }
    .sd-card:hover .sd-cover img { transform: scale(1.05); }
    .sd-cover.has-img::after { display: none; }
    .sd-cover-shade { position: absolute; inset: 0; z-index: 1; background: linear-gradient(180deg, rgba(10,18,45,.05) 30%, rgba(10,18,45,.72) 100%); }
    .sd-cover-title {
        position: absolute; left: 18px; right: 18px; bottom: 16px; z-index: 2; color: #fff; font-weight: 800; font-size: 16px; line-height: 1.3;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-shadow: 0 2px 10px rgba(0,0,0,.25);
    }
    .sd-tag {
        position: absolute; top: 12px; left: 12px; z-index: 3; padding: 5px 11px; border-radius: 999px;
        background: rgba(255,255,255,.96); color: var(--sd-blue); font-size: 11px; font-weight: 800;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .sd-tag i { width: 7px; height: 7px; border-radius: 50%; background: #ef4444; display: inline-block; }
    .sd-tag.purple { color: #7657e8; }
    .sd-tag.green { color: #0e8f66; }

    .sd-datebox {
        position: absolute; top: 12px; right: 12px; z-index: 3; width: 52px; text-align: center; background: #fff; border-radius: 13px;
        padding: 6px 0 7px; box-shadow: 0 8px 18px rgba(15,25,60,.22); line-height: 1;
    }
    .sd-datebox small { display: block; font-size: 10px; font-weight: 800; letter-spacing: .08em; color: var(--sd-blue); text-transform: uppercase; }
    .sd-datebox b { display: block; margin-top: 3px; font-size: 20px; font-weight: 800; color: var(--sd-text); }
    .sd-datebox.purple small { color: #7657e8; }

    .sd-card-body { padding: 16px 18px 18px; display: flex; flex-direction: column; flex: 1; }
    .sd-card-title {
        margin: 0 0 10px; font-size: 15px; line-height: 1.4; font-weight: 800; color: var(--sd-text);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .sd-excerpt {
        margin: 0 0 12px; color: var(--sd-muted); font-size: 12.5px; line-height: 1.55;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .sd-person { display: flex; align-items: center; gap: 9px; color: var(--sd-muted); font-size: 12.5px; margin-bottom: 12px; }
    .sd-person b { color: var(--sd-text); font-weight: 700; }
    .sd-mini-av {
        width: 28px; height: 28px; flex: 0 0 28px; border-radius: 50%; background: #e4edff; color: var(--sd-blue);
        font-size: 12px; font-weight: 800; display: flex; align-items: center; justify-content: center;
    }
    .sd-meta { display: flex; flex-wrap: wrap; gap: 7px; }
    .sd-meta span {
        display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; background: #f2f5fb;
        color: #4d5a78; font-size: 11.5px; font-weight: 600;
    }
    .sd-meta svg { width: 13px; height: 13px; }
    .sd-foot { margin-top: auto; padding-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .sd-foot-note { color: var(--sd-muted); font-size: 12px; font-weight: 600; }
    .sd-link { color: var(--sd-blue); font-weight: 700; font-size: 13px; text-decoration: none; background: none; border: 0; padding: 0; cursor: pointer; }
    .sd-link:hover { color: var(--sd-blue-dark); text-decoration: underline; }
    .sd-foot .sd-mini { height: 32px; font-size: 12.5px; }

    /* article likes + comments */
    .sd-stats { display: flex; align-items: center; gap: 14px; margin: 0; padding-top: 4px; }
    .sd-stats span { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 700; color: #4d5a78; }
    .sd-stats svg { width: 16px; height: 16px; }
    .sd-stats .like svg { color: #ef4444; }
    .sd-stats .cmt svg { color: var(--sd-blue); }

    .sd-paper {
        position: absolute; left: 50%; top: 22px; width: 92px; height: 96px; background: #fff; border-radius: 9px; z-index: 0;
        transform: translateX(-50%) rotate(-4deg); box-shadow: 0 8px 20px rgba(40,70,120,.14); padding: 13px 12px;
    }
    .sd-paper i { display: block; height: 5px; border-radius: 3px; background: #dfe7f5; margin-bottom: 8px; }
    .sd-paper i.b { background: #8db5ff; width: 60%; } .sd-paper i.s { width: 45%; }

    .sd-empty { grid-column: 1 / -1; background: #fff; border: 1.5px dashed #cfdcf2; border-radius: 14px; padding: 28px 20px; text-align: center; }
    .sd-empty .sd-feat-icon { margin: 0 auto 10px; width: 42px; height: 42px; flex-basis: 42px; }
    .sd-empty p { margin: 0 0 12px; color: var(--sd-muted); font-size: 14px; }

    /* ---------- OPPORTUNITIES ---------- */
    .sd-opp { display: grid; grid-template-columns: 300px minmax(0, 1fr); border-radius: 22px; overflow: hidden; background: #fff; border: 1px solid var(--sd-border); box-shadow: var(--sd-shadow); }
    .sd-opp-side { position: relative; overflow: hidden; color: #fff; padding: 30px 26px; display: flex; flex-direction: column; background: linear-gradient(160deg, #0f1c45 0%, #1d3a9e 60%, #3d5cf0 100%); }
    .sd-opp-side::before, .sd-opp-side::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; border: 1.5px solid rgba(255,255,255,.14); }
    .sd-opp-side::before { width: 260px; height: 260px; right: -110px; top: -90px; }
    .sd-opp-side::after  { width: 180px; height: 180px; left: -70px; bottom: -60px; background: rgba(255,255,255,.05); }
    .sd-opp-side > * { position: relative; z-index: 1; }
    .sd-opp-side h3 { margin: 0 0 8px; font-size: 22px; line-height: 1.25; font-weight: 800; letter-spacing: -.4px; }
    .sd-opp-side p  { margin: 0; color: rgba(255,255,255,.78); font-size: 13.5px; line-height: 1.6; }
    .sd-opp-count { margin: 26px 0; display: grid; gap: 10px; }
    .sd-opp-count div { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.14); font-size: 13.5px; font-weight: 600; }
    .sd-opp-count b { font-size: 20px; font-weight: 800; }
    .sd-opp-side-links { margin-top: auto; }
    .sd-opp-side-links a { display: flex; align-items: center; justify-content: center; gap: 8px; height: 44px; border-radius: 12px; background: #fff; color: #1f4fd8; font-weight: 800; font-size: 14px; text-decoration: none; transition: transform .15s ease; }
    .sd-opp-side-links a:hover { transform: translateY(-2px); color: #1a43bb; }
    .sd-opp-side-links a[hidden] { display: none; }
    .sd-opp-side-links svg { width: 17px; height: 17px; }

    .sd-opp-main { padding: 22px 26px 12px; min-width: 0; }

    /* segmented switch (Jobs/Internships and Webinars/Trainings) */
    .sd-seg { display: inline-flex; padding: 4px; gap: 4px; border-radius: 999px; background: #eef2fa; margin-bottom: 8px; }
    .sd-segbtn {
        border: 0; background: transparent; cursor: pointer; height: 36px; padding: 0 18px; border-radius: 999px; display: inline-flex; align-items: center; gap: 8px;
        font-weight: 700; font-size: 13.5px; color: var(--sd-muted); transition: background .15s ease, color .15s ease, box-shadow .15s ease;
    }
    .sd-segbtn:hover { color: var(--sd-text); }
    .sd-segbtn em { font-style: normal; min-width: 22px; height: 20px; padding: 0 6px; border-radius: 999px; background: rgba(107,118,144,.15); font-size: 11.5px; line-height: 20px; text-align: center; }
    .sd-segbtn.is-active { background: #fff; color: var(--sd-blue); box-shadow: 0 4px 12px rgba(35,66,120,.12); }
    .sd-segbtn.is-active em { background: var(--sd-blue); color: #fff; }

    .sd-list.sd-panel { display: none; flex-direction: column; }
    .sd-list.sd-panel.is-active { display: flex; }

    .sd-row {
        position: relative; display: grid; align-items: center; gap: 18px; grid-template-columns: 52px minmax(0, 1fr) auto 36px;
        padding: 18px 12px 18px 16px; text-decoration: none; color: inherit; border-bottom: 1px solid var(--sd-border); border-radius: 12px; transition: background .15s ease;
    }
    .sd-row:last-child { border-bottom: 0; }
    .sd-row::before { content: ""; position: absolute; left: 0; top: 18px; bottom: 18px; width: 3px; border-radius: 3px; background: var(--sd-blue); transform: scaleY(0); transition: transform .18s ease; }
    .sd-row.is-intern::before { background: #7657e8; }
    .sd-row:hover { background: #f6f9ff; border-color: transparent; }
    .sd-row:hover::before { transform: scaleY(1); }

    .sd-row-logo { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; background: #eaf1ff; color: var(--sd-blue); position: relative; overflow: hidden; flex: 0 0 auto; }
    .is-intern .sd-row-logo { background: #f0ebff; color: #7657e8; }
    .sd-row-logo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; padding: 6px; background: #fff; border: 1px solid var(--sd-border); border-radius: inherit; box-sizing: border-box; }

    .sd-row-main { min-width: 0; }
    .sd-row-title { margin: 0; font-size: 15.5px; font-weight: 800; color: var(--sd-text); letter-spacing: -.2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sd-row-co { margin: 2px 0 8px; color: var(--sd-muted); font-size: 13px; }
    .sd-row-meta { display: flex; flex-wrap: wrap; gap: 6px 8px; }
    .sd-row-meta span { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #f2f5fb; color: #4d5a78; font-size: 12px; font-weight: 600; }
    .sd-row-meta span svg { width: 13px; height: 13px; }
    .sd-row-meta span.mode { background: #e6faf3; color: #0e8f66; }
    .is-intern .sd-row-meta span.mode { background: #f0ebff; color: #7657e8; }

    .sd-row-side { text-align: right; white-space: nowrap; }
    .sd-row-pay { display: block; font-weight: 800; font-size: 14px; color: var(--sd-text); }
    .sd-row-time { display: block; margin-top: 3px; font-size: 12px; color: var(--sd-muted); }
    .sd-row-go { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #eef4ff; color: var(--sd-blue); transition: background .15s ease, color .15s ease, transform .15s ease; }
    .is-intern .sd-row-go { background: #f0ebff; color: #7657e8; }
    .sd-row-go svg { width: 16px; height: 16px; }
    .sd-row:hover .sd-row-go { background: var(--sd-blue); color: #fff; transform: translateX(3px); }
    .is-intern:hover .sd-row-go { background: #7657e8; color: #fff; }
    .sd-list .sd-empty { margin: 8px 0 14px; }

    /* ---------- HIRED + INTERVIEWS ---------- */
    .sd-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .sd-box { background: #fff; border: 1px solid var(--sd-border); border-radius: 18px; box-shadow: var(--sd-shadow); overflow: hidden; }
    .sd-box-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 22px; border-bottom: 1px solid var(--sd-border); }
    .sd-box-title { display: flex; align-items: center; gap: 12px; }
    .sd-box-title .sd-feat-icon { width: 40px; height: 40px; flex-basis: 40px; border-radius: 12px; }
    .sd-box-title h3 { margin: 0; font-size: 16px; font-weight: 800; color: var(--sd-text); }
    .sd-box-title span { display: block; font-size: 12px; color: var(--sd-muted); margin-top: 1px; }
    .sd-box-head a { color: var(--sd-blue); font-weight: 700; font-size: 13px; text-decoration: none; }
    .sd-box-head a:hover { text-decoration: underline; }
    .sd-item { display: grid; grid-template-columns: 46px minmax(0, 1fr) auto; align-items: center; gap: 14px; padding: 15px 22px; text-decoration: none; color: inherit; transition: background .15s ease; }
    .sd-item + .sd-item { border-top: 1px solid var(--sd-border); }
    .sd-item:hover { background: #f6f9ff; }
    .sd-item .sd-row-logo { width: 46px; height: 46px; border-radius: 14px; font-size: 14px; }
    .sd-item h4 { margin: 0; font-size: 14.5px; font-weight: 800; color: var(--sd-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sd-item p { margin: 2px 0 0; font-size: 12.5px; color: var(--sd-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sd-item-side { text-align: right; }
    .sd-item-side small { display: block; margin-top: 5px; font-size: 11.5px; color: var(--sd-muted); }
    .sd-chip { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; }
    .sd-chip.green { background: #e6faf3; color: #0e8f66; }
    .sd-chip.blue { background: #eaf1ff; color: var(--sd-blue); }
    .sd-box-empty { padding: 34px 22px; text-align: center; color: var(--sd-muted); font-size: 13.5px; }
    .sd-box-empty .sd-feat-icon { margin: 0 auto 10px; width: 42px; height: 42px; flex-basis: 42px; }
    .sd-box-empty p { margin: 0 0 12px; }

    /* ---------- DETAILS MODAL ---------- */
    .sd-modal { position: fixed; inset: 0; z-index: 9999; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.58); backdrop-filter: blur(4px); }
    .sd-modal.is-open { display: flex; }
    .sd-modal-box { width: 100%; max-width: 640px; max-height: 90vh; overflow-y: auto; background: #fff; border-radius: 22px; position: relative; box-shadow: 0 30px 80px rgba(15,23,42,.3); }
    .sd-modal-close {
        position: absolute; top: 14px; right: 14px; z-index: 5; width: 36px; height: 36px; border: 0; border-radius: 50%;
        background: rgba(255,255,255,.95); color: #475569; font-size: 20px; line-height: 1; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,.15);
    }
    .sd-modal-close:hover { background: #fff; color: #111827; }
    .sd-modal-cover { height: 200px; position: relative; overflow: hidden; background: linear-gradient(135deg, #1c2f6b, #2c4bb0 55%, #5b6ee8); }
    .sd-modal-cover.purple { background: linear-gradient(135deg, #2a1b63, #5b3fc4 55%, #8b6cf0); }
    .sd-modal-cover.green { background: linear-gradient(135deg, #0f766e, #14b8a6 60%, #5eead4); }
    .sd-modal-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .sd-modal-body { padding: 24px 28px 26px; }
    .sd-modal-type { display: inline-block; padding: 4px 11px; border-radius: 999px; background: #eaf1ff; color: var(--sd-blue); font-size: 11px; font-weight: 800; margin-bottom: 10px; }
    .sd-modal-body h2 { margin: 0 0 16px; font-size: 22px; line-height: 1.3; font-weight: 800; color: var(--sd-text); }
    .sd-modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px; }
    .sd-modal-grid div { background: #f6f8fc; border: 1px solid #eaeef6; border-radius: 12px; padding: 11px 13px; min-width: 0; }
    .sd-modal-grid small { display: block; font-size: 10px; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; color: #9aa7c0; margin-bottom: 4px; }
    .sd-modal-grid strong { display: block; font-size: 13.5px; color: var(--sd-text); word-break: break-word; }
    .sd-modal-desc { color: var(--sd-muted); font-size: 14px; line-height: 1.75; white-space: pre-line; margin: 0 0 20px; }
    .sd-modal-actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; border-top: 1px solid var(--sd-border); padding-top: 16px; }
    .sd-modal-actions .sd-mini { height: 40px; padding: 0 20px; font-size: 13.5px; }
    .sd-modal-actions [hidden] { display: none; }

    /* ---------- bottom banner ---------- */
    .sd-cta {
        margin-top: 34px; border-radius: 20px; padding: 26px 32px; color: #fff; position: relative; overflow: hidden;
        background: linear-gradient(105deg, #1f4fd8, #3376f2 55%, #5a6cf0);
        display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap;
        box-shadow: 0 12px 32px rgba(31, 79, 216, 0.22);
    }
    .sd-cta::after { content: ""; position: absolute; width: 280px; height: 280px; border-radius: 50%; border: 2px solid rgba(255,255,255,.14); right: 100px; top: -160px; pointer-events: none; }
    .sd-cta-left { display: flex; align-items: center; gap: 16px; position: relative; z-index: 2; min-width: 0; }
    .sd-cta-icon { width: 52px; height: 52px; border-radius: 14px; background: rgba(255,255,255,.18); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; flex: 0 0 52px; }
    .sd-cta-icon svg { width: 26px; height: 26px; }
    .sd-cta h3 { margin: 0 0 4px; font-size: 19px; font-weight: 800; letter-spacing: -.3px; color: #fff; }
    .sd-cta p { margin: 0; color: rgba(255,255,255,.86); font-size: 13.5px; max-width: 480px; }
    .sd-cta-actions { display: flex; align-items: center; gap: 12px; position: relative; z-index: 2; flex-wrap: wrap; }
    .sd-cta .sd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 22px;
        border-radius: 12px;
        font-weight: 750;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .18s ease, box-shadow .18s ease, background .18s ease, border-color .18s ease, color .18s ease;
    }
    .sd-btn-white {
        background: #ffffff;
        color: var(--sd-blue);
        border: 1px solid #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    }
    .sd-btn-white:hover {
        background: #f8faff;
        color: var(--sd-blue-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.2);
    }
    .sd-btn-outline {
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(4px);
    }
    .sd-btn-outline:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: #ffffff;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.16);
    }

    :focus-visible { outline: 3px solid rgba(51,118,242,.45); outline-offset: 2px; }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1200px) {
        .sd-actions { grid-template-columns: repeat(2, 1fr); }
        .sd-grid { grid-template-columns: repeat(2, 1fr); }
        .sd-opp { grid-template-columns: 250px minmax(0, 1fr); }
    }
    @media (max-width: 992px) {
        .sd-opp { grid-template-columns: 1fr; }
        .sd-opp-side { padding: 24px; }
        .sd-opp-count { grid-template-columns: 1fr 1fr; margin: 18px 0; }
        .sd-opp-side-links { margin-top: 0; }
        .sd-two { grid-template-columns: 1fr; }
    }
    @media (max-width: 900px) {
        .sd-session { grid-template-columns: 1fr; gap: 14px; }
        .sd-session-info { border-left: 0; padding-left: 0; border-top: 1px solid var(--sd-border); padding-top: 14px; }
        .sd-session-actions { flex-direction: row; }
    }
    @media (max-width: 820px) {
        .sd-grid { grid-template-columns: 1fr; }
        .sd-cta { padding: 22px; }
    }
    @media (max-width: 640px) {
        .sd-cta { padding: 22px 18px; }
        .sd-cta-actions { width: 100%; flex-direction: column; gap: 10px; }
        .sd-cta .sd-btn { width: 100%; }
        .sd-opp-main { padding: 16px 14px 8px; }
        .sd-row { grid-template-columns: 46px minmax(0, 1fr) 32px; gap: 12px; padding: 16px 8px; }
        .sd-row-logo { width: 46px; height: 46px; border-radius: 14px; }
        .sd-row-side { grid-column: 2 / 3; grid-row: 2; text-align: left; display: flex; gap: 12px; align-items: baseline; }
        .sd-row-time { margin-top: 0; }
        .sd-row-go { grid-column: 3; grid-row: 1; width: 32px; height: 32px; }
        .sd-item { grid-template-columns: 46px minmax(0, 1fr); padding: 14px 16px; }
        .sd-item-side { grid-column: 2; text-align: left; display: flex; gap: 10px; align-items: center; }
        .sd-item-side small { margin-top: 0; }
        .sd-modal-grid { grid-template-columns: 1fr; }
        .sd-modal-body { padding: 20px 18px; }
    }
    @media (max-width: 520px) {
        .sd-actions { grid-template-columns: 1fr; }
        .sd-opp-count { grid-template-columns: 1fr; }
    }
    @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
</style>


@php
    $dashboardWebinars    = collect($latestWebinars ?? []);
    $dashboardTrainings   = !empty($latestTrainings ?? null)   && $latestTrainings->count()   ? $latestTrainings   : ($recentEnrollments ?? collect());
    $dashboardArticles    = !empty($latestArticles ?? null)    && $latestArticles->count()    ? $latestArticles    : collect();
    $dashboardJobs        = !empty($latestJobs ?? null)        && $latestJobs->count()        ? $latestJobs        : collect();
    $dashboardInternships = !empty($latestInternships ?? null) && $latestInternships->count() ? $latestInternships : ($recentInternshipApplications ?? collect());

    $hiredList     = collect($hiredApplications ?? [])->take(3);
    $interviewList = collect($interviewApplications ?? [])->take(3);
    $statusPosts   = collect($statusJobPosts ?? []);

    $fmtDate = function ($value, $format = 'M d, Y') {
        try { return $value ? \Illuminate\Support\Carbon::parse($value)->format($format) : null; }
        catch (\Throwable $e) { return null; }
    };

    $coverUrl = function ($model, array $fields = ['cover_image', 'cover', 'thumbnail', 'banner', 'banner_image', 'image', 'poster', 'featured_image']) {
        foreach ($fields as $f) {
            $v = data_get($model, $f);
            if (empty($v) || !is_string($v)) continue;

            return tln_media_url($v);
        }
        return null;
    };

    // Company logo: EmployerRegistration.profile_photo (via the employer user), cached per employer.
    $companyLogo = function ($post, $employer) use ($coverUrl) {
        static $cache = [];
        $direct = $coverUrl($post, ['company_logo', 'logo']);
        if ($direct) return $direct;
        if (!$employer || empty($employer->id)) return null;
        if (array_key_exists($employer->id, $cache)) return $cache[$employer->id];

        $reg = null;
        foreach (['employerRegistration', 'employer_registration', 'registration', 'employerProfile'] as $rel) {
            if (method_exists($employer, $rel)) { $reg = $employer->$rel; break; }
        }
        if (!$reg) {
            try { $reg = \App\Models\EmployerRegistration::where('user_id', $employer->id)->first(); }
            catch (\Throwable $e) { $reg = null; }
        }
        return $cache[$employer->id] = $reg ? $coverUrl($reg, ['profile_photo', 'company_logo']) : null;
    };

    $calIcon   = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18"/></svg>';
    $clockSvg  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
    $capIcon   = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-5 9 5-9 5-9-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>';
@endphp

<section class="sd-page">
<div class="container">

    {{-- ===================== HERO (RESUME-FEEDBACK STYLE) ===================== --}}
    <section class="sd-hero">

        <div class="sd-hero-grid">

            {{-- CONTENT --}}
            <div class="sd-hero-content">

                <span class="sd-hero-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M3 10l9-5 9 5-9 5-9-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
                    Welcome back, {{ \Illuminate\Support\Str::of(auth()->user()->name ?? 'Student')->before(' ') }}
                </span>

                <h1 class="sd-hero-title">
                    Build Your
                    <span class="blue">Future</span>
                </h1>

                <div class="sd-hero-description">
                    <p>Connect with verified industry leaders and mentors, explore curated jobs, internships and skill trainings, sharpen your resume and land your next role.</p>
                </div>

                <div class="sd-hero-actions">
                    <a href="{{ route('student.jobs.index') }}" class="sd-hero-btn sd-hero-btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        <span>Find a Job</span>
                    </a>
                    <a href="{{ route('student.mentors.index') }}" class="sd-hero-btn sd-hero-btn-light">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c.7-3.3 2.5-5 5.5-5s4.8 1.7 5.5 5"/><path d="M17 8v6M14 11h6"/></svg>
                        <span>Find a Mentor</span>
                    </a>
                </div>

            </div>

            {{-- HERO IMAGE --}}
            <div class="sd-hero-visual">
                <img src="{{ asset('assets/img/gtyu2.webp') }}" alt="Student Career Hub" class="sd-hero-photo" loading="lazy" onerror="this.style.display='none'">
            </div>

            {{-- FEATURES --}}
            <div class="sd-hero-features">

                <div class="sd-hero-feature">
                    <div class="sd-hero-feature-icon blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c.7-3.3 2.5-5 5.5-5s4.8 1.7 5.5 5"/><path d="M16 5.5a3 3 0 0 1 0 5.5M18 15c1.8.6 2.8 2.2 3.2 5"/></svg>
                    </div>
                    <div>
                        <div class="sd-hero-feature-title">Expert Mentors</div>
                        <div class="sd-hero-feature-text">Verified professionals</div>
                    </div>
                </div>

                <div class="sd-hero-feature">
                    <div class="sd-hero-feature-icon purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </div>
                    <div>
                        <div class="sd-hero-feature-title">Jobs &amp; Internships</div>
                        <div class="sd-hero-feature-text">Fresh openings daily</div>
                    </div>
                </div>

                <div class="sd-hero-feature">
                    <div class="sd-hero-feature-icon amber">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3Z"/></svg>
                    </div>
                    <div>
                        <div class="sd-hero-feature-title">Live Sessions</div>
                        <div class="sd-hero-feature-text">Webinars &amp; trainings</div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    {{-- ===================== STATS ===================== --}}
    <div class="sd-hero-stats">

        <div class="sd-mini-stat">
            <div class="sd-mini-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18"/><path d="m9 14 2 2 4-4"/></svg>
            </div>
            <div>
                <p class="sd-mini-value">{{ $stats['upcoming_sessions'] ?? 0 }}</p>
                <p class="sd-mini-label">Upcoming Sessions</p>
            </div>
        </div>

        <div class="sd-mini-stat">
            <div class="sd-mini-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </div>
            <div>
                <p class="sd-mini-value">{{ $stats['applied_jobs'] ?? 0 }}</p>
                <p class="sd-mini-label">Applied Jobs</p>
            </div>
        </div>

        <div class="sd-mini-stat">
            <div class="sd-mini-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-5 9 5-9 5-9-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
            </div>
            <div>
                <p class="sd-mini-value">{{ $stats['trainings'] ?? $dashboardTrainings->count() }}</p>
                <p class="sd-mini-label">Trainings</p>
            </div>
        </div>

    </div>


{{-- ===================== QUICK ACTIONS ===================== --}}
<section class="sd-section">
    <div class="sd-head">
        <h2>Quick actions</h2>
    </div>

    @php
        $goArrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
        $upcomingCount = (int) ($stats['upcoming_sessions'] ?? 0);
    @endphp

    <div class="sd-actions">

        <a href="{{ route('student.sessions.upcoming') }}" class="sd-action">
            <div class="sd-action-top">
                <div class="sd-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h6"/></svg></div>
                @if($upcomingCount > 0)<span class="sd-action-badge">{{ $upcomingCount }} upcoming</span>@endif
            </div>
            <div class="sd-action-body"><strong>My Sessions</strong><span>View and join your upcoming mentor sessions</span></div>
            <div class="sd-action-foot"><span>Open sessions</span><i class="sd-action-go">{!! $goArrow !!}</i></div>
        </a>

        <a href="{{ route('student.mentors.index') }}" class="sd-action ac-purple">
            <div class="sd-action-top">
                <div class="sd-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c.7-3.3 2.5-5 5.5-5s4.8 1.7 5.5 5"/><circle cx="17.5" cy="15.5" r="3.2"/><path d="m19.7 17.7 2 2"/></svg></div>
            </div>
            <div class="sd-action-body"><strong>Find Mentors</strong><span>Connect with verified industry mentors</span></div>
            <div class="sd-action-foot"><span>Browse mentors</span><i class="sd-action-go">{!! $goArrow !!}</i></div>
        </a>

        <a href="{{ route('student.resume-review.create') }}" class="sd-action ac-green">
            <div class="sd-action-top">
                <div class="sd-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg></div>
            </div>
            <div class="sd-action-body"><strong>Resume Review</strong><span>Get expert feedback on your resume</span></div>
            <div class="sd-action-foot"><span>Request review</span><i class="sd-action-go">{!! $goArrow !!}</i></div>
        </a>

        <a href="{{ route('student.mock-interviews.create') }}" class="sd-action ac-pink">
            <div class="sd-action-top">
                <div class="sd-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="3"/><circle cx="9" cy="11" r="2"/><path d="M6.5 16c.6-1.5 1.4-2.2 2.5-2.2s1.9.7 2.5 2.2M14 10h4M14 13h4"/></svg></div>
            </div>
            <div class="sd-action-body"><strong>Mock Interview</strong><span>Practice interviews with real mentors</span></div>
            <div class="sd-action-foot"><span>Book interview</span><i class="sd-action-go">{!! $goArrow !!}</i></div>
        </a>

    </div>
</section>


    {{-- ===================== UPCOMING SESSIONS ===================== --}}
    <section class="sd-section">
        <div class="sd-head">
            <h2>My upcoming sessions</h2>
            <a href="{{ route('student.sessions.upcoming') }}">View all →</a>
        </div>

        @php
            $sessionRows = collect($upcomingSessions ?? [])->take(3);
            if ($sessionRows->isEmpty() && !empty($upcomingSession)) {
                $sessionRows = collect([$upcomingSession]);
            }
        @endphp

        <div class="sd-sessions">
            @forelse($sessionRows as $sess)
                @php
                    $mentorUser = $sess->mentor ?? optional($activeMentorship)->mentor;
                    $mName  = $mentorUser->name ?? 'Your Mentor';
                    $mRole  = optional($mentorUser->mentorRegistration ?? null)->expertise ?? 'Professional Mentor';
                    $join   = $sess->meeting_link ?? $sess->meeting_url ?? $sess->join_url ?? null;
                    $startsAt = $sess->starts_at ? \Illuminate\Support\Carbon::parse($sess->starts_at) : null;
                    $sTitle = $sess->title ?? $sess->topic ?? $sess->agenda ?? 'Mentorship session';
                @endphp
                <div class="sd-session">
                    <div class="sd-session-mentor">
                        <div class="sd-avatar">{{ strtoupper(substr($mName, 0, 1)) }}</div>
                        <div>
                            <span class="sd-badge-green">Active mentor</span>
                            <strong>{{ $mName }}</strong>
                            <small>{{ $mRole }}</small>
                        </div>
                    </div>

                    <div class="sd-session-info">
                        <strong>{{ $sTitle }}</strong>
                        <div class="sd-session-meta">
                            <span>{!! $calIcon !!} {{ $startsAt ? $startsAt->format('M d, Y') : 'Date to be confirmed' }}</span>
                            <span>{!! $clockSvg !!} {{ $startsAt ? $startsAt->format('g:i A') : '—' }}</span>
                            <span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                                Online session
                            </span>
                        </div>
                    </div>

                    <div class="sd-session-actions">
                        @if($join)
                            <a href="{{ $join }}" target="_blank" rel="noopener" class="sd-mini sd-mini-primary">Join session</a>
                        @else
                            <a href="{{ route('student.sessions.upcoming') }}" class="sd-mini sd-mini-primary">Join session</a>
                        @endif
                        <a href="{{ route('student.sessions.upcoming') }}" class="sd-mini">View details</a>
                    </div>
                </div>
            @empty
                @if($activeMentorship)
                    <div class="sd-session">
                        <div class="sd-session-mentor">
                            <div class="sd-avatar">{{ strtoupper(substr($activeMentorship->mentor->name ?? 'M', 0, 1)) }}</div>
                            <div>
                                <span class="sd-badge-green">Active mentor</span>
                                <strong>{{ $activeMentorship->mentor->name ?? 'Your Mentor' }}</strong>
                                <small>{{ optional($activeMentorship->mentor->mentorRegistration)->expertise ?? 'Professional Mentor' }}</small>
                            </div>
                        </div>
                        <div class="sd-session-info">
                            <strong>No upcoming session</strong>
                            <div class="sd-session-meta"><span>Book your next session with your mentor.</span></div>
                        </div>
                        <div class="sd-session-actions">
                            <a href="{{ route('student.sessions.upcoming') }}" class="sd-mini sd-mini-primary">View sessions</a>
                        </div>
                    </div>
                @else
                    <div class="sd-session">
                        <div class="sd-session-mentor">
                            <div class="sd-avatar">+</div>
                            <div>
                                <strong>Start your mentorship journey</strong>
                                <small>Connect with experienced professionals</small>
                            </div>
                        </div>
                        <div class="sd-session-info">
                            <strong>No sessions yet</strong>
                            <div class="sd-session-meta"><span>Your booked sessions will appear here.</span></div>
                        </div>
                        <div class="sd-session-actions">
                            <a href="{{ route('student.mentors.index') }}" class="sd-mini sd-mini-primary">Find a mentor</a>
                        </div>
                    </div>
                @endif
            @endforelse
        </div>
    </section>


    {{-- ===================== WEBINARS / TRAININGS (SWITCH) ===================== --}}
    <section class="sd-section" id="sdLearn" data-switch>
        <div class="sd-head">
            <h2>Latest webinars &amp; trainings</h2>
            <a href="{{ route('student.webinars.index') }}" data-link="webinars">View all →</a>
            <a href="{{ route('student.trainings.index') }}" data-link="trainings" hidden>View all →</a>
        </div>

        <div class="sd-seg" role="tablist" aria-label="Choose content type">
            <button type="button" class="sd-segbtn is-active" role="tab" aria-selected="true" data-target="webinars">Webinars <em>{{ $dashboardWebinars->take(3)->count() }}</em></button>
            <button type="button" class="sd-segbtn" role="tab" aria-selected="false" data-target="trainings">Trainings <em>{{ $dashboardTrainings->take(3)->count() }}</em></button>
        </div>

        {{-- Webinars --}}
        <div class="sd-grid sd-panel is-active" data-panel="webinars" role="tabpanel">
            @forelse($dashboardWebinars->take(3) as $item)
                @php
                    $webinar = isset($item->webinar) ? $item->webinar : $item;
                    $wTitle  = $webinar->title ?? 'Upcoming Career Webinar';
                    $wImg    = $coverUrl($webinar);
                    $wMentor = $webinar->mentor->name ?? 'Expert Mentor';
                    $wTime   = $fmtDate($webinar->scheduled_time ?? $webinar->start_time ?? null, 'g:i A');
                    $wDateRaw = $webinar->scheduled_date ?? null;
                    $wDate   = $fmtDate($wDateRaw);
                    $wMon    = $fmtDate($wDateRaw, 'M');
                    $wDay    = $fmtDate($wDateRaw, 'd');
                    $wDesc   = strip_tags($webinar->description ?? $webinar->about ?? $webinar->agenda ?? '');
                    $wLink   = $webinar->meeting_link ?? $webinar->join_url ?? $webinar->link ?? null;
                    $wInfo   = [
                        'type'   => 'Webinar',
                        'theme'  => '',
                        'title'  => $wTitle,
                        'image'  => $wImg,
                        'desc'   => $wDesc,
                        'rows'   => array_filter([
                            'Mentor' => $wMentor,
                            'Date'   => $wDate,
                            'Time'   => $wTime,
                            'Format' => 'Live session',
                        ]),
                        'link'   => $wLink,
                        'linkText' => 'Join webinar',
                        'page'   => route('student.webinars.index'),
                        'pageText' => 'Open webinars',
                    ];
                @endphp
                <div class="sd-card" data-info="{{ json_encode($wInfo) }}">
                    <div class="sd-cover {{ $wImg ? 'has-img' : '' }}">
                        @if($wImg)<img src="{{ $wImg }}" alt="{{ $wTitle }}" loading="lazy" onerror="this.remove()">@endif
                        <div class="sd-cover-shade"></div>
                        <span class="sd-tag"><i></i> Live webinar</span>
                        @if($wDay)
                            <div class="sd-datebox"><small>{{ $wMon }}</small><b>{{ $wDay }}</b></div>
                        @endif
                        <span class="sd-cover-title">{{ $wTitle }}</span>
                    </div>
                    <div class="sd-card-body">
                        <h3 class="sd-card-title">{{ $wTitle }}</h3>
                        <div class="sd-person">
                            <span class="sd-mini-av">{{ strtoupper(substr($wMentor, 0, 1)) }}</span>
                            <span>Hosted by <b>{{ $wMentor }}</b></span>
                        </div>
                        <div class="sd-meta">
                            <span>{!! $calIcon !!} {{ $wDate ?? 'Upcoming' }}</span>
                            @if($wTime)<span>{!! $clockSvg !!} {{ $wTime }}</span>@endif
                        </div>
                        <div class="sd-foot">
                            <span class="sd-foot-note">Free to attend</span>
                            <button type="button" class="sd-mini sd-mini-primary" data-open>View details</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sd-empty">
                    <div class="sd-feat-icon ic-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M10 9l5 3-5 3V9Z" fill="currentColor"/></svg></div>
                    <p>No webinars scheduled right now. Check back soon.</p>
                    <a href="{{ route('student.webinars.index') }}" class="sd-mini">Explore webinars</a>
                </div>
            @endforelse
        </div>

        {{-- Trainings --}}
        <div class="sd-grid sd-panel" data-panel="trainings" role="tabpanel">
            @forelse($dashboardTrainings->take(3) as $item)
                @php
                    $training = isset($item->training) ? $item->training : $item;
                    $tTitle   = $training->title ?? 'Professional Skill Training';
                    $tImg     = $coverUrl($training);
                    $tMentor  = $training->mentor->name ?? 'Expert Mentor';
                    $tLevel   = $training->level ?? 'All levels';
                    $tDur     = $training->duration ?? null;
                    $tDesc    = strip_tags($training->description ?? $training->about ?? $training->overview ?? '');
                    $tInfo    = [
                        'type'   => 'Training',
                        'theme'  => 'purple',
                        'title'  => $tTitle,
                        'image'  => $tImg,
                        'desc'   => $tDesc,
                        'rows'   => array_filter([
                            'Mentor'   => $tMentor,
                            'Level'    => $tLevel,
                            'Duration' => $tDur,
                            'Format'   => 'Skill training',
                        ]),
                        'link'   => null,
                        'linkText' => '',
                        'page'   => route('student.trainings.index'),
                        'pageText' => 'Open trainings',
                    ];
                @endphp
                <div class="sd-card" data-info="{{ json_encode($tInfo) }}">
                    <div class="sd-cover purple {{ $tImg ? 'has-img' : '' }}">
                        @if($tImg)<img src="{{ $tImg }}" alt="{{ $tTitle }}" loading="lazy" onerror="this.remove()">@endif
                        <div class="sd-cover-shade"></div>
                        <span class="sd-tag purple">Training</span>
                        @if($tDur)
                            <div class="sd-datebox purple"><small>Time</small><b style="font-size:13px;margin-top:5px">{{ \Illuminate\Support\Str::limit($tDur, 8, '') }}</b></div>
                        @endif
                        <span class="sd-cover-title">{{ $tTitle }}</span>
                    </div>
                    <div class="sd-card-body">
                        <h3 class="sd-card-title">{{ $tTitle }}</h3>
                        <div class="sd-person">
                            <span class="sd-mini-av">{{ strtoupper(substr($tMentor, 0, 1)) }}</span>
                            <span>Trainer <b>{{ $tMentor }}</b></span>
                        </div>
                        <div class="sd-meta">
                            <span>{!! $capIcon !!} {{ $tLevel }}</span>
                            @if($tDur)<span>{!! $clockSvg !!} {{ $tDur }}</span>@endif
                        </div>
                        <div class="sd-foot">
                            <span class="sd-foot-note">Learn and grow</span>
                            <button type="button" class="sd-mini sd-mini-primary" data-open>View details</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sd-empty">
                    <div class="sd-feat-icon ic-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h6"/></svg></div>
                    <p>No trainings are open yet. New courses will show up here.</p>
                    <a href="{{ route('student.trainings.index') }}" class="sd-mini">Explore trainings</a>
                </div>
            @endforelse
        </div>
    </section>


    {{-- ===================== ARTICLES (3) ===================== --}}
    <section class="sd-section">
        <div class="sd-head">
            <h2>Latest articles</h2>
            <a href="{{ route('student.articles.index') }}">View all →</a>
        </div>

        <div class="sd-grid">
            @forelse($dashboardArticles->take(3) as $article)
                @php
                    $aImg    = $coverUrl($article);
                    $aCat    = data_get($article, 'category.name') ?: (is_string(data_get($article, 'category')) ? data_get($article, 'category') : 'Career insights');
                    $aBody   = strip_tags($article->content ?? $article->body ?? '');
                    $aText   = $article->excerpt ?? $article->summary ?? \Illuminate\Support\Str::limit($aBody, 90);
                    $aAuthor = $article->author->name ?? $article->user->name ?? 'IT Members Association';
                    $aRead   = max(1, (int) ceil(str_word_count($aBody) / 200));
                    $aDate   = $fmtDate($article->published_at ?? $article->created_at ?? null);
                    $aTitle  = $article->title ?? 'Career & Technology Article';
                    $aLikes    = (int) ($article->likes_count ?? 0);
                    $aComments = (int) ($article->comments_count ?? 0);
                    $aInfo   = [
                        'type'   => $aCat,
                        'theme'  => 'green',
                        'title'  => $aTitle,
                        'image'  => $aImg,
                        'desc'   => \Illuminate\Support\Str::limit($aBody, 1200),
                        'rows'   => array_filter([
                            'Author'    => $aAuthor,
                            'Published' => $aDate,
                            'Read time' => $aRead . ' min read',
                            'Category'  => $aCat,
                            'Likes'     => $aLikes . ' likes',
                            'Comments'  => $aComments . ' comments',
                        ]),
                        'link'   => null,
                        'linkText' => '',
                        'page'   => route('student.articles.index', ['article' => $article->id]),
                        'pageText' => 'Read full article',
                    ];
                @endphp
                <div class="sd-card" data-info="{{ json_encode($aInfo) }}">
                    <div class="sd-cover soft {{ $aImg ? 'has-img' : '' }}">
                        <span class="sd-tag green">{{ \Illuminate\Support\Str::limit($aCat, 20) }}</span>
                        @if($aImg)
                            <img src="{{ $aImg }}" alt="{{ $aTitle }}" loading="lazy" onerror="this.remove()">
                        @else
                            <div class="sd-paper"><i class="b"></i><i></i><i class="s"></i><i></i><i class="s"></i></div>
                        @endif
                    </div>
                    <div class="sd-card-body">
                        <h3 class="sd-card-title">{{ $aTitle }}</h3>
                        @if($aText)<p class="sd-excerpt">{{ $aText }}</p>@endif

                        <div class="sd-stats">
                            <span class="like">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 2.6 5 5.9 5c2 0 3.3 1.1 4.1 2.3C10.8 6.1 12.1 5 14.1 5c3.3 0 5 3.4 3.5 6.8C19.5 16.4 12 21 12 21Z" transform="translate(1 0)"/></svg>
                                {{ $aLikes }}
                            </span>
                            <span class="cmt">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/></svg>
                                {{ $aComments }}
                            </span>
                        </div>

                        <div class="sd-foot">
                            <div class="sd-person" style="margin:0">
                                <span class="sd-mini-av">{{ strtoupper(substr($aAuthor, 0, 1)) }}</span>
                                <span><b>{{ \Illuminate\Support\Str::limit($aAuthor, 14) }}</b><br><small>{{ $aDate ? $aDate . ' · ' : '' }}{{ $aRead }} min</small></span>
                            </div>
                            <button type="button" class="sd-mini" data-open>Read</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sd-empty">
                    <div class="sd-feat-icon ic-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 4h14v16H5z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></div>
                    <p>No articles published yet. Fresh career reads are on the way.</p>
                    <a href="{{ route('student.articles.index') }}" class="sd-mini">Read articles</a>
                </div>
            @endforelse
        </div>
    </section>


    {{-- ===================== JOBS / INTERNSHIPS (SWITCH) ===================== --}}
    @php
        $jobList    = $dashboardJobs->take(4);
        $internList = $dashboardInternships->take(4);
        $rowArrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
        $pinIcon  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>';
        $bagIcon  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
        $clockIcon = $clockSvg;
    @endphp

    <section class="sd-section" id="sdOpp" data-switch>
        <div class="sd-head">
            <h2>Latest jobs &amp; internships</h2>
        </div>

        <div class="sd-opp">

            <aside class="sd-opp-side">
                <h3>Your next role starts here</h3>
                <p>Fresh openings from employers, picked for students and early-career talent.</p>

                <div class="sd-opp-count">
                    <div><span>New jobs</span><b>{{ $jobList->count() }}</b></div>
                    <div><span>New internships</span><b>{{ $internList->count() }}</b></div>
                </div>

                <div class="sd-opp-side-links">
                    <a href="{{ route('student.jobs.index') }}" data-link="jobs">Browse all jobs {!! $rowArrow !!}</a>
                    <a href="{{ route('student.internships.index') }}" data-link="internships" hidden>Browse all internships {!! $rowArrow !!}</a>
                </div>
            </aside>

            <div class="sd-opp-main">
                <div class="sd-seg" role="tablist" aria-label="Choose opportunity type">
                    <button type="button" class="sd-segbtn is-active" role="tab" aria-selected="true" data-target="jobs">Jobs <em>{{ $jobList->count() }}</em></button>
                    <button type="button" class="sd-segbtn" role="tab" aria-selected="false" data-target="internships">Internships <em>{{ $internList->count() }}</em></button>
                </div>

                {{-- Jobs --}}
                <div class="sd-list sd-panel is-active" data-panel="jobs" role="tabpanel">
                    @forelse($jobList as $jobItem)
                        @php
                            $jCompany = optional(optional($jobItem->employer)->employerRegistration)->company_name
                                ?? $jobItem->employer->name
                                ?? 'IT Members Association';
                            $sMin = $jobItem->salary_min ?? null;
                            $sMax = $jobItem->salary_max ?? null;
                            $salary = $jobItem->salary ?? (($sMin && $sMax) ? number_format($sMin) . ' - ' . number_format($sMax) : null);
                        @endphp
                        <a href="{{ route('student.jobs.index') }}" class="sd-row">
                            @php $jLogo = $companyLogo($jobItem, $jobItem->employer ?? null); @endphp
                            <div class="sd-row-logo">
                                {{ strtoupper(substr($jCompany, 0, 2)) }}
                                @if($jLogo)<img src="{{ $jLogo }}" alt="{{ $jCompany }}" loading="lazy" onerror="this.remove()">@endif
                            </div>
                            <div class="sd-row-main">
                                <h3 class="sd-row-title">{{ $jobItem->title ?? 'Software Developer' }}</h3>
                                <p class="sd-row-co">{{ $jCompany }}</p>
                                <div class="sd-row-meta">
                                    <span class="mode">{{ ucfirst($jobItem->work_mode ?? 'Open') }}</span>
                                    <span>{!! $pinIcon !!} {{ $jobItem->city ?? $jobItem->location ?? 'Remote' }}</span>
                                    <span>{!! $bagIcon !!} {{ ucfirst(str_replace(['-', '_'], ' ', $jobItem->employment_type ?? 'Full Time')) }}</span>
                                </div>
                            </div>
                            <div class="sd-row-side">
                                @if($salary)<span class="sd-row-pay">{{ $salary }}</span>@endif
                                <span class="sd-row-time">{{ optional($jobItem->created_at)->diffForHumans() }}</span>
                            </div>
                            <span class="sd-row-go">{!! $rowArrow !!}</span>
                        </a>
                    @empty
                        <div class="sd-empty">
                            <div class="sd-feat-icon ic-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M4 7h16v13H4z"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
                            <p>No jobs posted yet. New openings will appear here.</p>
                            <a href="{{ route('student.jobs.index') }}" class="sd-mini">Browse jobs</a>
                        </div>
                    @endforelse
                </div>

                {{-- Internships --}}
                <div class="sd-list sd-panel" data-panel="internships" role="tabpanel">
                    @forelse($internList as $item)
                        @php
                            $internship = isset($item->internship) ? $item->internship : $item;
                            $iCompany = optional(optional($internship->employer)->employerRegistration)->company_name
                                ?? $internship->employer->name
                                ?? 'IT Members Association';
                            $iStipend = $internship->stipend ?? null;
                        @endphp
                        <a href="{{ route('student.internships.index') }}" class="sd-row is-intern">
                            @php $iLogo = $companyLogo($internship, $internship->employer ?? null); @endphp
                            <div class="sd-row-logo">
                                {{ strtoupper(substr($iCompany, 0, 2)) }}
                                @if($iLogo)<img src="{{ $iLogo }}" alt="{{ $iCompany }}" loading="lazy" onerror="this.remove()">@endif
                            </div>
                            <div class="sd-row-main">
                                <h3 class="sd-row-title">{{ $internship->title ?? 'Software Development Internship' }}</h3>
                                <p class="sd-row-co">{{ $iCompany }}</p>
                                <div class="sd-row-meta">
                                    <span class="mode">Internship</span>
                                    <span>{!! $pinIcon !!} {{ $internship->city ?? $internship->location ?? 'Remote' }}</span>
                                    @if(!empty($internship->duration))
                                        <span>{!! $clockIcon !!} {{ $internship->duration }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="sd-row-side">
                                @if($iStipend)<span class="sd-row-pay">{{ $iStipend }}</span>@endif
                                <span class="sd-row-time">{{ optional($internship->created_at)->diffForHumans() }}</span>
                            </div>
                            <span class="sd-row-go">{!! $rowArrow !!}</span>
                        </a>
                    @empty
                        <div class="sd-empty">
                            <div class="sd-feat-icon ic-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-5 9 5-9 5-9-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></div>
                            <p>No internships listed yet. Check back soon.</p>
                            <a href="{{ route('student.internships.index') }}" class="sd-mini">Find internships</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>


    {{-- ===================== HIRED + LATEST INTERVIEWS ===================== --}}
    <section class="sd-section">
        <div class="sd-two">

            {{-- Hired --}}
            <div class="sd-box">
                <div class="sd-box-head">
                    <div class="sd-box-title">
                        <div class="sd-feat-icon ic-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.4 1.7 2.9-.2 1 2.8 2.4 1.7-.9 2.8.9 2.8-2.4 1.7-1 2.8-2.9-.2L12 21l-2.4-1.7-2.9.2-1-2.8L3.3 15l.9-2.8-.9-2.8 2.4-1.7 1-2.8 2.9.2L12 3Z"/><path d="M8.8 12.2l2.2 2.2 4.2-4.4"/></svg></div>
                        <div><h3>Hired</h3><span>Jobs you were selected for</span></div>
                    </div>
                    <a href="{{ route('student.jobs.hired') }}">View all →</a>
                </div>

                @forelse($hiredList as $app)
                    @php
                        $hp   = $statusPosts->get($app->job_post_id);
                        $hCo  = optional(optional(optional($hp)->employer)->employerRegistration)->company_name
                                ?? optional(optional($hp)->employer)->name ?? 'Company';
                        $hLogo = $hp ? $companyLogo($hp, $hp->employer ?? null) : null;
                        $hDate = $fmtDate($app->status_updated_at ?? $app->updated_at ?? null);
                    @endphp
                    <a href="{{ route('student.jobs.hired') }}" class="sd-item">
                        <div class="sd-row-logo">
                            {{ strtoupper(substr($hCo, 0, 2)) }}
                            @if($hLogo)<img src="{{ $hLogo }}" alt="{{ $hCo }}" loading="lazy" onerror="this.remove()">@endif
                        </div>
                        <div style="min-width:0">
                            <h4>{{ $hp->title ?? 'Job position' }}</h4>
                            <p>{{ $hCo }}</p>
                        </div>
                        <div class="sd-item-side">
                            <span class="sd-chip green">Hired</span>
                            @if($hDate)<small>{{ $hDate }}</small>@endif
                        </div>
                    </a>
                @empty
                    <div class="sd-box-empty">
                        <div class="sd-feat-icon ic-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
                        <p>You haven't been hired yet. Keep applying, your offer is coming.</p>
                        <a href="{{ route('student.jobs.index') }}" class="sd-mini">Find jobs</a>
                    </div>
                @endforelse
            </div>

            {{-- Latest interviews --}}
            <div class="sd-box">
                <div class="sd-box-head">
                    <div class="sd-box-title">
                        <div class="sd-feat-icon ic-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h6"/></svg></div>
                        <div><h3>Latest interviews</h3><span>Your scheduled interviews</span></div>
                    </div>
                    <a href="{{ route('student.jobs.interviews') }}">View all →</a>
                </div>

                @forelse($interviewList as $app)
                    @php
                        $ip    = $statusPosts->get($app->job_post_id);
                        $iCo   = optional(optional(optional($ip)->employer)->employerRegistration)->company_name
                                 ?? optional(optional($ip)->employer)->name ?? 'Company';
                        $ivLogo = $ip ? $companyLogo($ip, $ip->employer ?? null) : null;
                        $iv    = $app->interview ?? null;
                        $ivWhen = data_get($iv, 'scheduled_at') ?? data_get($iv, 'interview_date') ?? data_get($iv, 'starts_at') ?? data_get($iv, 'date');
                        $ivDate = $fmtDate($ivWhen, 'M d, Y');
                        $ivTime = $fmtDate($ivWhen, 'g:i A');
                        $ivLink = data_get($iv, 'meeting_link') ?? data_get($iv, 'meeting_url') ?? data_get($iv, 'link');
                    @endphp
                    <a href="{{ $ivLink ?: route('student.jobs.interviews') }}" @if($ivLink) target="_blank" rel="noopener" @endif class="sd-item">
                        <div class="sd-row-logo">
                            {{ strtoupper(substr($iCo, 0, 2)) }}
                            @if($ivLogo)<img src="{{ $ivLogo }}" alt="{{ $iCo }}" loading="lazy" onerror="this.remove()">@endif
                        </div>
                        <div style="min-width:0">
                            <h4>{{ $ip->title ?? 'Interview' }}</h4>
                            <p>{{ $iCo }}@if($ivDate) · {{ $ivDate }}@endif @if($ivTime && $ivWhen) · {{ $ivTime }}@endif</p>
                        </div>
                        <div class="sd-item-side">
                            <span class="sd-chip blue">{{ $ivLink ? 'Join' : 'Interview' }}</span>
                            <small>{{ $ivWhen ? '' : 'Time to be confirmed' }}</small>
                        </div>
                    </a>
                @empty
                    <div class="sd-box-empty">
                        <div class="sd-feat-icon ic-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18"/></svg></div>
                        <p>No interviews scheduled yet. They will appear here.</p>
                        <a href="{{ route('student.jobs.index') }}" class="sd-mini">Apply to jobs</a>
                    </div>
                @endforelse
            </div>

        </div>
    </section>


    {{-- ===================== BOTTOM BANNER ===================== --}}
    <div class="sd-cta">
        <div class="sd-cta-left">
            <div class="sd-cta-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 15c-1.5 1-2 4-2 6 2 0 5-.5 6-2"/><path d="M12 15l-3-3a14 14 0 0 1 4-7c2-2 5-3 8-3 0 3-1 6-3 8a14 14 0 0 1-7 4l-3-3"/><circle cx="15.5" cy="8.5" r="1.5"/></svg>
            </div>
            <div>
                <h3>Ready to take the next step in your career?</h3>
                <p>Explore opportunities, learn new skills and connect with the right people.</p>
            </div>
        </div>
        <div class="sd-cta-actions">
            <a href="{{ route('student.jobs.index') }}" class="sd-btn sd-btn-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                <span>Find a Job</span>
            </a>
            <a href="{{ route('student.mentors.index') }}" class="sd-btn sd-btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c.7-3.3 2.5-5 5.5-5s4.8 1.7 5.5 5"/><path d="M17 8v6M14 11h6"/></svg>
                <span>Find a Mentor</span>
            </a>
        </div>
    </div>

</div>
</section>


{{-- ===================== DETAILS MODAL (webinar / training / article) ===================== --}}
<div class="sd-modal" id="sdModal" aria-hidden="true">
    <div class="sd-modal-box" role="dialog" aria-modal="true" aria-labelledby="sdModalTitle">
        <button type="button" class="sd-modal-close" id="sdModalClose" aria-label="Close">&times;</button>
        <div class="sd-modal-cover" id="sdModalCover"></div>
        <div class="sd-modal-body">
            <span class="sd-modal-type" id="sdModalType"></span>
            <h2 id="sdModalTitle"></h2>
            <div class="sd-modal-grid" id="sdModalRows"></div>
            <p class="sd-modal-desc" id="sdModalDesc"></p>
            <div class="sd-modal-actions">
                <a href="#" target="_blank" rel="noopener" class="sd-mini sd-mini-primary" id="sdModalLink" hidden></a>
                <a href="#" class="sd-mini" id="sdModalPage"></a>
                <button type="button" class="sd-mini" id="sdModalCancel">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
    /* Switches: webinars/trainings and jobs/internships */
    (function () {
        document.querySelectorAll('[data-switch]').forEach(function (root) {
            var tabs   = root.querySelectorAll('[data-target]');
            var panels = root.querySelectorAll('[data-panel]');
            var links  = root.querySelectorAll('[data-link]');

            function show(target) {
                tabs.forEach(function (b) {
                    var on = b.dataset.target === target;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                panels.forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === target); });
                links.forEach(function (l) { l.hidden = l.dataset.link !== target; });
            }
            tabs.forEach(function (b) {
                b.addEventListener('click', function () { show(b.dataset.target); });
            });
        });
    })();

    /* Details modal */
    (function () {
        var modal   = document.getElementById('sdModal');
        var cover   = document.getElementById('sdModalCover');
        var typeEl  = document.getElementById('sdModalType');
        var titleEl = document.getElementById('sdModalTitle');
        var rowsEl  = document.getElementById('sdModalRows');
        var descEl  = document.getElementById('sdModalDesc');
        var linkEl  = document.getElementById('sdModalLink');
        var pageEl  = document.getElementById('sdModalPage');

        function open(info) {
            cover.className = 'sd-modal-cover' + (info.theme ? ' ' + info.theme : '');
            cover.innerHTML = '';
            if (info.image) {
                var img = document.createElement('img');
                img.src = info.image;
                img.alt = '';
                img.onerror = function () { img.remove(); };
                cover.appendChild(img);
            }

            typeEl.textContent = info.type || '';
            titleEl.textContent = info.title || '';

            rowsEl.innerHTML = '';
            Object.keys(info.rows || {}).forEach(function (k) {
                var d = document.createElement('div');
                var s = document.createElement('small');
                var b = document.createElement('strong');
                s.textContent = k;
                b.textContent = info.rows[k];
                d.appendChild(s); d.appendChild(b);
                rowsEl.appendChild(d);
            });

            descEl.textContent = info.desc || 'More details are available on the full page.';

            if (info.link) {
                linkEl.href = info.link;
                linkEl.textContent = info.linkText || 'Open link';
                linkEl.hidden = false;
            } else {
                linkEl.hidden = true;
            }

            pageEl.href = info.page || '#';
            pageEl.textContent = info.pageText || 'Open';

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.sd-card[data-info]').forEach(function (card) {
            card.addEventListener('click', function (e) {
                if (e.target.closest('a')) return;
                try { open(JSON.parse(card.dataset.info)); } catch (err) {}
            });
        });

        document.getElementById('sdModalClose').addEventListener('click', close);
        document.getElementById('sdModalCancel').addEventListener('click', close);
        modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();
</script>

@endsection