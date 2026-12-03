{{-- resources/views/profile/partials/header.blade.php --}}
<style>
    .profile-header {
        --ph-primary: #3376f2;
        --ph-primary-dark: #245ed0;
        --ph-soft: #eff6ff;
        --ph-text: #172b4d;
        --ph-muted: #687b95;
        --ph-border: #e5edf7;
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        padding: 28px 30px;
        overflow: hidden;
        background: linear-gradient(115deg, #ffffff 0%, #fbfdff 68%, #f2f7ff 100%);
        border: 1px solid var(--ph-border);
        border-radius: 20px;
        box-shadow: 0 8px 28px rgba(35, 72, 125, .055);
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }
    .profile-header::before {
        content: "";
        position: absolute;
        z-index: -1;
        inset: 0 auto 0 0;
        width: 4px;
        background: linear-gradient(180deg, #3376f2, #7c4dff);
    }
    .profile-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        top: -105px;
        right: -65px;
        width: 245px;
        height: 245px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(51,118,242,.10), transparent 70%);
        pointer-events: none;
    }
    .profile-header__content { position: relative; z-index: 1; min-width: 0; }
    .profile-header .eyebrow {
        display: inline-flex; align-items: center; gap: 7px;
        margin: 0 0 12px; padding: 6px 11px;
        color: #2867d9; background: #edf4ff; border: 1px solid #dce9ff;
        border-radius: 999px; font-size: 11px; font-weight: 700;
        letter-spacing: .07em; text-transform: uppercase;
    }
    .profile-header h2 {
        margin: 0 0 7px; color: var(--ph-text);
        font-size: clamp(22px, 2.2vw, 28px); line-height: 1.25;
        font-weight: 700; letter-spacing: -.035em;
    }
    .profile-header .subheading {
        margin: 0 0 16px; color: var(--ph-muted);
        font-size: 14px; line-height: 1.65;
    }
    .profile-header .disclaimer {
        display: inline-flex; align-items: flex-start; gap: 9px;
        max-width: 100%; margin: 0; padding: 10px 12px;
        color: #526782; background: #f7faff;
        border: 1px solid #e5edf9; border-radius: 10px;
        font-size: 12px; line-height: 1.55;
    }
    .profile-header .disclaimer i { margin-top: 2px; color: var(--ph-primary); }
    .profile-header .disclaimer strong { color: #234d91; font-weight: 700; }
    .profile-toggles {
        position: relative; z-index: 1; display: flex; flex-direction: column;
        gap: 10px; flex: 0 0 285px; min-width: 0;
    }
    .profile-header .toggle-item {
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; padding: 13px 14px; min-height: 54px;
        background: rgba(255,255,255,.9); border: 1px solid var(--ph-border);
        border-radius: 13px; transition: border-color .2s, box-shadow .2s, transform .2s;
    }
    .profile-header .toggle-item:hover {
        border-color: #c8dcff; box-shadow: 0 5px 16px rgba(51,118,242,.08);
        transform: translateY(-1px);
    }
    .profile-header .toggle-label {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--ph-text); font-size: 13px; font-weight: 600; line-height: 1.4;
    }
    .profile-header .toggle-label i { color: #9aabc1; font-size: 12px; cursor: help; }
    .profile-header .toggle-label i:hover { color: var(--ph-primary); }
    .profile-header .toggle-switch {
        position: relative; display: inline-block; flex: 0 0 42px;
        width: 42px; height: 24px; margin: 0; cursor: pointer;
    }
    .profile-header .toggle-switch input {
        position: absolute; width: 1px; height: 1px; opacity: 0;
    }
    .profile-header .toggle-slider {
        position: absolute; inset: 0; background: #cbd5e1;
        border-radius: 999px; transition: background .22s ease;
    }
    .profile-header .toggle-slider::before {
        content: ""; position: absolute; top: 3px; left: 3px;
        width: 18px; height: 18px; background: #fff; border-radius: 50%;
        box-shadow: 0 1px 4px rgba(15,23,42,.2); transition: transform .22s ease;
    }
    .profile-header .toggle-switch input:checked + .toggle-slider { background: var(--ph-primary); }
    .profile-header .toggle-switch input:checked + .toggle-slider::before { transform: translateX(18px); }
    .profile-header .toggle-switch input:focus-visible + .toggle-slider {
        outline: 3px solid rgba(51,118,242,.25); outline-offset: 3px;
    }
    @media (max-width: 820px) {
        .profile-header { flex-direction: column; align-items: stretch; gap: 20px; padding: 23px 18px 20px 22px; }
        .profile-header h2 { font-size: 23px; }
        .profile-toggles { flex: 1 1 auto; width: 100%; }
    }
    @media (max-width: 480px) {
        .profile-header { padding: 20px 14px 16px 18px; border-radius: 15px; gap: 17px; }
        .profile-header .subheading { font-size: 13px; margin-bottom: 13px; }
        .profile-header .disclaimer { font-size: 11px; padding: 9px 10px; }
        .profile-header .toggle-item { padding: 11px 12px; min-height: 50px; }
        .profile-header .toggle-label { font-size: 12px; }
    }
</style>

<div class="profile-header">
    <div class="profile-header__content">
        <p class="eyebrow"><i class="fa-solid fa-sparkles"></i> Let's get started</p>
        <h2>Complete your profile</h2>
        <p class="subheading">Add the required details to build a complete professional profile.</p>
        <p class="disclaimer">
            <i class="fa-solid fa-circle-info"></i>
            <span>To update your existing details, select <strong>Edit Profile</strong>.</span>
        </p>
    </div>

    <div class="profile-toggles">
        <div class="toggle-item">
            <span class="toggle-label">Show to Corporates
                <i class="fa-solid fa-circle-info" title="Corporates can view your profile" aria-label="Corporates can view your profile"></i>
            </span>
            <label class="toggle-switch" aria-label="Show profile to corporates">
                <input type="checkbox" id="showToCorporates" name="show_to_corporates"
                    {{ ($user->show_to_corporates ?? true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </label>
        </div>
        <div class="toggle-item">
            <span class="toggle-label">Looking for Jobs
                <i class="fa-solid fa-circle-info" title="Let recruiters know you are open to opportunities" aria-label="Let recruiters know you are open to opportunities"></i>
            </span>
            <label class="toggle-switch" aria-label="Looking for jobs">
                <input type="checkbox" id="lookingForJobs" name="looking_for_jobs"
                    {{ ($user->looking_for_jobs ?? true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </label>
        </div>
    </div>
</div>
