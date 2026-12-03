<style>
    .schedule-page { width: 100%; padding: 5px 0 40px; }

    .schedule-card {
        max-width: 760px; margin: 0 auto; background: #fff;
        border: 1px solid #E8ECF5; border-radius: 20px;
        box-shadow: 0 12px 35px rgba(40,64,120,.07); overflow: hidden;
    }

    /* HEADER */
    .schedule-header {
        position: relative; padding: 26px 30px;
        background: linear-gradient(135deg, #3376F2 0%, #526EF3 55%, #7C4DFF 100%);
        color: #fff; overflow: hidden;
    }
    .schedule-header::before {
        content: ""; position: absolute; width: 190px; height: 190px; border-radius: 50%;
        right: -70px; top: -100px; background: rgba(255,255,255,.08);
    }
    .schedule-header::after {
        content: ""; position: absolute; width: 130px; height: 130px; border-radius: 50%;
        left: 45%; bottom: -90px; background: rgba(255,255,255,.06);
    }
    .schedule-header-content { position: relative; z-index: 2; display: flex; align-items: center; gap: 15px; }
    .schedule-icon {
        width: 52px; height: 52px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 15px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.2); font-size: 20px;
    }
    .schedule-title { margin: 0; color: #fff; font-size: 21px; font-weight: 800; }
    .schedule-subtitle { margin-top: 5px; color: rgba(255,255,255,.78); font-size: 12px; }

    /* FORM */
    .schedule-form { padding: 30px; }
    .schedule-section-title {
        display: flex; align-items: center; gap: 9px; margin-bottom: 20px;
        color: #172033; font-size: 14px; font-weight: 800;
    }
    .schedule-section-title i { color: #3376F2; }
    .form-group { margin-bottom: 19px; }
    .schedule-form label { display: block; margin-bottom: 7px; color: #354157; font-size: 11px; font-weight: 800; }
    .required { color: #E5484D; }
    .optional { color: #9AA4B6; font-size: 9px; font-weight: 500; }
    .form-control {
        width: 100%; min-height: 43px; padding: 10px 13px; border: 1px solid #DDE3EF;
        border-radius: 10px; background: #FBFCFF; color: #172033; font-size: 12px;
        outline: none; box-sizing: border-box; transition: .2s ease;
    }
    .form-control:focus { border-color: #3376F2; background: #fff; box-shadow: 0 0 0 3px rgba(51,118,242,.10); }
    textarea.form-control { min-height: 105px; resize: vertical; line-height: 1.6; }
    .schedule-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }

    /* MEETING LINK */
    .meeting-link-field { position: relative; }
    .meeting-link-field .form-control { padding-left: 38px; }
    .meeting-link-icon { position: absolute; left: 13px; top: 38px; color: #3376F2; font-size: 13px; pointer-events: none; }
    .meeting-link-hint { margin-top: 6px; color: #9AA4B6; font-size: 9px; line-height: 1.5; }

    /* INFO */
    .schedule-info {
        display: flex; align-items: flex-start; gap: 11px; margin: 5px 0 23px; padding: 13px 15px;
        border: 1px solid #E1E8F7; border-radius: 12px; background: linear-gradient(135deg, #F3F7FF, #F8F5FF);
    }
    .schedule-info-icon {
        width: 30px; height: 30px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 9px; background: #fff; color: #3376F2;
    }
    .schedule-info-title { margin-bottom: 3px; color: #26334A; font-size: 11px; font-weight: 800; }
    .schedule-info-text { color: #718096; font-size: 10px; line-height: 1.55; }

    /* ACTIONS */
    .schedule-actions { display: flex; align-items: center; gap: 10px; padding-top: 5px; }
    .schedule-btn {
        min-height: 41px; padding: 10px 17px; border-radius: 9px; display: inline-flex;
        align-items: center; justify-content: center; gap: 7px; font-size: 11px; font-weight: 800;
        text-decoration: none; cursor: pointer; transition: .2s ease;
    }
    .schedule-btn-primary { border: 1px solid #3376F2; background: #3376F2; color: #fff; }
    .schedule-btn-primary:hover { background: #245ED1; color: #fff; }
    .schedule-btn-outline { border: 1px solid #DDE3EF; background: #fff; color: #536176; }
    .schedule-btn-outline:hover { background: #F5F8FF; color: #3376F2; }

    /* ERRORS */
    .field-error { display: block; margin-top: 5px; color: #E5484D; font-size: 10px; }
    .slot-error-banner {
        display: flex; align-items: flex-start; gap: 11px; margin: 0 0 22px; padding: 13px 15px;
        border: 1px solid #FFD6D6; border-radius: 12px; background: #FFF5F5;
    }
    .slot-error-icon {
        width: 30px; height: 30px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 9px; background: #fff; color: #E5484D;
    }
    .slot-error-title { margin-bottom: 3px; color: #B42318; font-size: 11px; font-weight: 800; }
    .slot-error-text { color: #C9494F; font-size: 10px; line-height: 1.55; }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .schedule-row { grid-template-columns: 1fr; gap: 0; }
        .schedule-header { padding: 22px; }
        .schedule-form { padding: 22px; }
    }
    @media (max-width: 480px) {
        .schedule-card { border-radius: 16px; }
        .schedule-actions { flex-direction: column; align-items: stretch; }
        .schedule-btn { width: 100%; }
    }
</style>
