{{-- resources/views/partials/resume-feedback-styles.blade.php --}}
<style>
html { scroll-behavior: smooth; }
#recent-requests { scroll-margin-top: 90px; }
html, body { overflow-x: hidden; max-width: 100%; }

.resume-feedback-page { max-width: 1420px; margin: 0 auto; padding: 28px 24px 56px; background: #f8faff; color: #182230; font-size: 15px; overflow-x: hidden; }
.resume-feedback-page * { box-sizing: border-box; }
.resume-feedback-page a { text-decoration: none; }
.resume-feedback-page button, .resume-feedback-page a { -webkit-tap-highlight-color: transparent; }
.resume-feedback-page button { font-family: inherit; }

/* ================= HERO ================= */
.resume-hero { position: relative; overflow: hidden; padding: 44px 46px; margin-bottom: 28px; border: 1px solid #e5edfa; border-radius: 24px; background: #fff; box-shadow: 0 8px 28px rgba(31,41,55,.07); }
.hero-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 40px; align-items: center; }
.hero-eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 18px; padding: 7px 15px 7px 12px; border-radius: 999px; background: #EAF1FF; border: 1px solid #D9E6FF; color: #3378e5; font-size: 12.5px; font-weight: 700; letter-spacing: .3px; }
.hero-title { margin: 0 0 14px; color: #17243a; font-size: 36px; line-height: 1.18; font-weight: 800; letter-spacing: -.6px; }
.hero-title span { display: block; background: linear-gradient(90deg, #3378e5, #8a64df); -webkit-background-clip: text; background-clip: text; color: transparent; }
.hero-description { max-width: 480px; margin: 0 0 26px; color: #5a687c; font-size: 15px; line-height: 1.75; }
.hero-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.hero-btn-primary, .hero-btn-outline { display: inline-flex; align-items: center; gap: 8px; padding: 13px 22px; border-radius: 12px; font-size: 14px; font-weight: 700; border: 1px solid transparent; transition: .2s ease; }
.hero-btn-primary { background: #3378e5; color: #fff !important; box-shadow: 0 10px 22px rgba(51,120,229,.24); }
.hero-btn-primary:hover { background: #2468d3; transform: translateY(-1px); }
.hero-btn-outline { background: #fff; color: #17243a !important; border-color: #DDE3EC; }
.hero-btn-outline:hover { border-color: #3378e5; color: #3378e5 !important; }

.hero-features { display: flex; flex-direction: column; gap: 18px; }
.hero-feature { display: flex; align-items: flex-start; gap: 12px; }
.hero-feature-icon { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
.hero-feature-icon.blue { background: #EAF1FF; color: #3378e5; }
.hero-feature-icon.purple { background: #F3EEFF; color: #8a64df; }
.hero-feature-icon.orange { background: #fff2df; color: #ec9a31; }
.hero-feature-title { font-size: 13.5px; font-weight: 700; color: #17243a; margin-bottom: 2px; }
.hero-feature-text { font-size: 12px; color: #667085; line-height: 1.5; }

/* ================= MAIN GRID ================= */
.resume-main-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; align-items: stretch; }
.side-area { grid-column: span 2; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; grid-template-rows: auto auto 1fr; min-width: 0; }
.mentor-column, .requests-column { display: contents; }

.resume-panel { min-width: 0; border: 1px solid #e4eaf2; border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(32,52,80,.04); }
.mentor-panel, .requests-panel { aspect-ratio: 1 / 1; display: flex; flex-direction: column; overflow: hidden; }
.submit-panel { overflow: hidden; display: flex; flex-direction: column; }

.panel-header { flex-shrink: 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 64px; padding: 18px 20px; border-bottom: 1px solid #edf0f5; }
.panel-header h2 { display: flex; align-items: center; gap: 8px; margin: 0; color: #25344a; font-size: 17px; font-weight: 800; }
.panel-header h2 i { color: #3478df; font-size: 17px; }
.panel-header p { margin: 6px 0 0; color: #8a95a5; font-size: 13px; }

/* ================= FORM ================= */
.step-number { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; margin-right: 3px; border-radius: 50%; background: #3378e5; color: #fff; font-size: 12px; font-weight: 800; }
.resume-request-form { flex: 1 1 auto; display: flex; flex-direction: column; padding: 20px 22px 22px; }
.resume-request-form .form-group { margin-bottom: 20px; }
.resume-request-form .form-group > label { display: block; margin-bottom: 9px; color: #344258; font-size: 13px; font-weight: 700; }
.resume-request-form .required, .required { color: #ef5350; font-size: 14px; }

.resume-upload-box { position: relative; overflow: hidden; border: 1px dashed #cbd9ee; border-radius: 9px; background: #f8fbff; transition: .2s; }
.resume-upload-box:hover, .resume-upload-box.drag-over { border-color: #3378e5; background: #f2f7ff; }
.upload-label { display: flex !important; align-items: center; gap: 12px; margin: 0 !important; padding: 20px 18px; cursor: pointer; }
.upload-icon { display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; flex: 0 0 42px; border-radius: 8px; background: #e8f2ff; color: #3378e5; font-size: 16px; }
.upload-content strong, .upload-content span { display: block; }
.upload-content strong { color: #405069; font-size: 13px; }
.upload-content span { margin-top: 4px; color: #9aa4b3; font-size: 11.5px; }

.selected-file { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-top: 1px solid #e7edf6; background: #fff; }
.selected-file-icon { display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 7px; background: #fff0f0; color: #e74c3c; font-size: 15px; }
.selected-file-info { min-width: 0; flex: 1; }
.selected-file-info strong, .selected-file-info span { display: block; }
.selected-file-info strong { overflow: hidden; color: #39475c; font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
.selected-file-info span { margin-top: 3px; color: #929baa; font-size: 11px; }
.remove-file { width: 32px; height: 32px; padding: 0; border: 0; border-radius: 6px; background: #fff2f2; color: #e25454; font-size: 14px; cursor: pointer; }

.resume-request-form input[type="text"], .resume-request-form select { width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dce4ef; border-radius: 7px; outline: none; background: #fff; color: #4a586d; font-family: inherit; font-size: 14px; transition: .15s; }
.resume-request-form input[type="text"]:focus, .resume-request-form select:focus { border-color: #79a7e8; box-shadow: 0 0 0 3px rgba(51,120,229,.1); }

.feedback-select { display: flex; gap: 9px; flex-wrap: wrap; }
.checkbox-option { display: inline-flex !important; align-items: center; gap: 6px; padding: 9px 14px; margin: 0 !important; border: 1px solid #e0e6ef; border-radius: 7px; background: #fafbfd; color: #667386 !important; font-size: 12.5px !important; font-weight: 500 !important; cursor: pointer; }
.checkbox-option input { width: 15px; height: 15px; margin: 0; accent-color: #3378e5; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

.submit-request-btn { display: flex; align-items: center; justify-content: center; gap: 9px; width: 100%; height: 48px; margin-top: auto; padding: 0 12px; border: 0; border-radius: 7px; background: #3378e5; color: #fff; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 5px 12px rgba(51,120,229,.15); transition: .2s; }
.submit-request-btn:hover { background: #246bd7; transform: translateY(-1px); }
.submit-request-btn:disabled { opacity: .65; cursor: not-allowed; transform: none; }
.secure-note { display: flex; align-items: center; gap: 6px; margin-top: 12px; color: #8994a3; font-size: 12px; }
.secure-note i { color: #35a66f; font-size: 14px; }
.form-error { display: block; margin-top: 6px; color: #e05252; font-size: 12px; }

/* ================= REQUESTS ================= */
.request-list { padding: 10px; flex: 1 1 auto; min-height: 0; overflow-y: auto; }
.request-item { appearance: none; -webkit-appearance: none; width: 100%; display: flex; align-items: center; gap: 14px; padding: 16px 12px; border: 0; border-bottom: 1px solid #f1f3f7; background: transparent; text-align: left; cursor: pointer; transition: .15s; }
.request-item:last-child { border-bottom: 0; }
.request-item:hover { border-radius: 8px; background: #f7faff; }
.request-item-icon { display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; flex: 0 0 42px; border-radius: 8px; color: #3979dc; background: #edf4ff; font-size: 15px; }
.request-item-content { min-width: 0; flex: 1; }
.request-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.request-title-row strong { color: #314057; font-size: 14px; }
.status-pill { display: inline-flex; align-items: center; gap: 4px; padding: 5px 11px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.status-completed { color: #15945f; background: #e9f8f0; }
.status-progress { color: #357bdc; background: #eaf3ff; }
.status-pending { color: #d88a19; background: #fff4df; }
.request-meta { display: flex; gap: 9px; margin-top: 5px; color: #98a1af; font-size: 12px; }
.request-meta span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.request-arrow { color: #bbc3ce; font-size: 12px; }

.empty-request { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 42px 20px; text-align: center; }
.empty-icon { display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 14px; color: #6e94d0; background: #edf4ff; font-size: 22px; }
.empty-request h3 { margin: 0 0 6px; color: #36445a; font-size: 15px; font-weight: 800; }
.empty-request p { max-width: 240px; margin: 0 auto 16px; color: #8b96a6; font-size: 13px; line-height: 1.6; }
.small-primary-btn { display: inline-flex; padding: 11px 15px; border-radius: 7px; background: #3378e5; color: #fff !important; font-size: 12px; font-weight: 700; }
.request-pagination { padding: 16px 14px; border-top: 1px solid #edf0f5; }

/* ================= MENTORS ================= */
.mentor-list { flex: 1 1 auto; min-height: 0; padding: 8px 12px; overflow-y: auto; }
.mentor-item { display: flex; align-items: center; gap: 12px; padding: 12px 8px; border-bottom: 1px solid #f0f2f6; transition: all .3s ease; }
.mentor-item:last-child { border-bottom: 0; }
.mentor-avatar { width: 40px; height: 40px; flex: 0 0 40px; border-radius: 50%; object-fit: cover; border: 2px solid #edf4ff; }
.mentor-info { min-width: 0; flex: 1; }
.mentor-info strong, .mentor-info span, .mentor-info small { display: block; }
.mentor-info strong { color: #2e3d53; font-size: 14px; }
.mentor-info span { margin-top: 3px; color: #7e8999; font-size: 12.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.mentor-info small { margin-top: 4px; color: #1b9a67; font-size: 11px; font-weight: 600; }
.select-mentor-btn { padding: 9px 16px; border: 1px solid #cbdcf6; border-radius: 6px; color: #3478dc !important; background: #f8fbff; font-size: 12px; font-weight: 700; cursor: pointer; transition: .15s; }
.select-mentor-btn:hover { color: #fff !important; background: #3478dc; border-color: #3478dc; }
.view-link { color: #3378df !important; font-size: 12.5px; font-weight: 700; white-space: nowrap; }
.mentor-note { flex-shrink: 0; display: flex; align-items: flex-start; gap: 9px; margin: 10px 16px 14px; padding: 12px 14px; border-radius: 8px; background: #f6f9fd; color: #7d8999; font-size: 12px; line-height: 1.55; }
.empty-mentor { padding: 40px; text-align: center; color: #9aa4b2; font-size: 14px; }

/* ================= HOW IT WORKS ================= */
.how-it-works-section { grid-column: 1 / -1; display: flex; flex-direction: column; }
.steps-grid { flex: 1 1 auto; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); grid-auto-rows: 1fr; gap: 16px; padding: 20px 22px 24px; }
.step-icon { display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; flex: 0 0 42px; border-radius: 50%; font-size: 14px; }
.step-blue { color: #3679dd; background: #e9f2ff; }
.step-purple { color: #8762dc; background: #f0eaff; }
.step-green { color: #18a36a; background: #e8f8f0; }
.step-orange { color: #e4942b; background: #fff2df; }
.step-row-item { min-width: 0; padding: 22px 16px; text-align: center; border: 1px solid #edf0f5; border-radius: 11px; background: #fbfcfe; transition: .15s; }
.step-row-item:hover { border-color: #cfe0f7; background: #f7faff; }
.step-row-item .step-icon { margin: 0 auto 14px; }
.step-row-item strong { display: block; color: #344258; font-size: 14px; font-weight: 700; }
.step-row-item p { margin: 8px 0 0; color: #8a95a4; font-size: 12px; line-height: 1.6; }

/* ================= STATUS ================= */
.status-section { grid-column: 1 / -1; padding: 24px 22px 26px; }
.status-section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.section-label { display: block; margin-bottom: 4px; color: #4381dc; font-size: 11px; font-weight: 800; letter-spacing: .8px; }
.status-section-header h2 { margin: 0; color: #27364b; font-size: 17px; font-weight: 800; }
.status-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
.status-card { display: flex; align-items: center; gap: 13px; min-height: 84px; padding: 16px 18px; border: 1px solid #edf0f5; border-radius: 10px; background: #fbfcfe; }
.status-card-icon { display: flex; align-items: center; justify-content: center; border-radius: 9px; width: 46px; height: 46px; flex: 0 0 46px; font-size: 16px; }
.status-card-icon.blue { color: #3378df; background: #eaf2ff; }
.status-card-icon.orange { color: #e39a31; background: #fff3e1; }
.status-card-icon.purple { color: #8863dc; background: #f0eaff; }
.status-card-icon.green { color: #16a267; background: #e8f8f0; }
.status-card strong { display: block; color: #2d3b51; font-size: 20px; line-height: 1; }
.status-card span { display: block; margin-top: 5px; color: #8792a1; font-size: 12px; }

/* ================= MODAL ================= */
.modern-modal { overflow: hidden; border: 0; border-radius: 16px; box-shadow: 0 24px 64px rgba(25,49,83,.16); }
.modern-modal .modal-header { padding: 24px 26px; border-bottom: 1px solid #edf0f5; background: #f8fbff; }
.modal-label { display: block; margin-bottom: 5px; color: #3679dc; font-size: 11px; font-weight: 800; letter-spacing: .8px; }
.modern-modal .modal-title { margin-bottom: 9px; color: #26364d; font-size: 22px; font-weight: 800; }
.modern-modal .modal-body { padding: 26px; }
.modal-info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 24px; }
.modal-info-grid span, .modal-content-block > span { display: block; margin-bottom: 6px; color: #8b96a6; font-size: 12.5px; }
.modal-info-grid strong, .modal-info-grid a { color: #344258; font-size: 14.5px; font-weight: 600; }
.modal-info-grid a { color: #3378df; }
.modal-content-block { margin-bottom: 20px; }
.modal-content-block p { margin: 0; color: #59677b; font-size: 14px; line-height: 1.65; }
.focus-tags { display: flex; flex-wrap: wrap; gap: 7px; }
.focus-tags span { display: inline-flex; padding: 8px 14px; border: 1px solid #e1e7ef; border-radius: 20px; background: #f8fafc; color: #647184; font-size: 12px; }
.feedback-heading h5 { margin: 0 0 16px; color: #334258; font-size: 19px; font-weight: 800; }
.rating-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
.rating-box { padding: 14px 12px; border: 1px solid #edf0f5; border-radius: 9px; background: #fafbfd; }
.rating-box span { display: block; color: #8b96a5; font-size: 12px; }
.rating-box strong { display: block; margin-top: 6px; color: #334258; font-size: 17px; }
.rating-box i { color: #f5b52e; font-size: 14px; }
.feedback-block { display: flex; gap: 12px; margin-bottom: 14px; padding: 16px 18px; border-radius: 10px; background: #f7f9fc; }
.feedback-block.success { background: #effaf5; }
.feedback-block.warning { background: #fff8eb; }
.feedback-icon { color: #4380d9; font-size: 17px; }
.feedback-block.success .feedback-icon { color: #18a167; }
.feedback-block.warning .feedback-icon { color: #dc941f; }
.feedback-block strong { display: block; margin-bottom: 5px; color: #39475b; font-size: 14px; }
.feedback-block p { margin: 0; color: #697689; font-size: 13px; line-height: 1.65; }
.waiting-feedback { padding: 42px 20px; text-align: center; }
.waiting-icon { display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 50%; color: #d89426; background: #fff4df; font-size: 24px; }
.waiting-feedback h4 { margin-bottom: 8px; color: #344258; font-size: 19px; }
.waiting-feedback p { max-width: 400px; margin: auto; color: #8a95a4; font-size: 13px; line-height: 1.6; }
.modern-modal .modal-footer { padding: 16px 26px; border-top: 1px solid #edf0f5; }
.modal-close-btn { padding: 11px 20px; border: 1px solid #dfe5ed; border-radius: 7px; background: #fff; color: #657184; font-size: 13px; cursor: pointer; }

/* ================= RESPONSIVE ================= */
@media (max-width: 1100px) {
    .resume-main-grid { grid-template-columns: 1fr; }
    .side-area { grid-column: auto; }
    .status-grid, .steps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hero-grid { grid-template-columns: 1fr; text-align: center; }
    .hero-description { margin-left: auto; margin-right: auto; }
    .hero-actions { justify-content: center; }
    .hero-features { align-items: center; }
    .hero-feature { max-width: 320px; }
}

@media (max-width: 768px) {
    .resume-hero { padding: 30px 24px; border-radius: 19px; }
    .form-row { grid-template-columns: 1fr; gap: 0; }
    .resume-feedback-page { padding: 18px 14px 36px; font-size: 14px; }
    .hero-title { font-size: 28px; }
    .hero-description { font-size: 13.5px; }
    .resume-main-grid { grid-template-columns: 1fr; gap: 22px; }
    .side-area { grid-template-columns: 1fr; }
    .steps-grid { grid-template-columns: 1fr; }
    .mentor-panel, .requests-panel { aspect-ratio: auto; height: 480px; }
    .panel-header h2 { font-size: 16px; }
    .rating-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 480px) {
    .resume-feedback-page { font-size: 13px; padding: 14px 10px 22px; }
    .hero-title { font-size: 24px; }
    .hero-description { font-size: 12.5px; }
    .hero-btn-primary, .hero-btn-outline { font-size: 13px; padding: 12px 20px; }
    .panel-header { align-items: flex-start; }
    .panel-header h2 { font-size: 15px; }
    .view-link { display: none; }
    .status-grid { gap: 10px; }
    .step-row-item { padding: 14px 12px; }
    .status-section-header { align-items: flex-start; gap: 10px; flex-direction: column; }
    .status-section-header h2 { font-size: 15px; }
    .request-meta { flex-direction: column; gap: 3px; }
    .modal-info-grid { grid-template-columns: 1fr; }
    .rating-grid { gap: 8px; }
    .modern-modal .modal-title { font-size: 18px; }
    .resume-request-form input[type="text"], .resume-request-form select { height: 40px; font-size: 13px; }
    .submit-request-btn { height: 42px; font-size: 13px; }
    .checkbox-option { font-size: 11px !important; padding: 7px 11px; }
    .status-card { padding: 10px 8px; gap: 8px; }
    .status-card strong { font-size: 16px; }
    .status-card span { font-size: 10px; }
    .status-card-icon { width: 36px; height: 36px; flex: 0 0 36px; font-size: 13px; }
    .upload-label { padding: 14px 12px; }
    .upload-icon { width: 34px; height: 34px; flex: 0 0 34px; font-size: 13px; }
    .upload-content strong { font-size: 12px; }
    .upload-content span { font-size: 10px; }
}
</style>