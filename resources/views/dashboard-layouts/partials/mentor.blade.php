@extends('layouts.app')

@section('content')

@push('styles')
<style>

    :root {
        --mentor-blue: #3376F2;
        --mentor-blue-dark: #245FD0;
        --mentor-blue-soft: #EEF4FF;

        --mentor-purple: #7357E8;
        --mentor-purple-soft: #F3EFFF;

        --mentor-green: #20B77A;
        --mentor-green-soft: #EAF9F2;

        --mentor-orange: #F59E0B;
        --mentor-orange-soft: #FFF6E7;

        --mentor-red: #EF5B65;
        --mentor-red-soft: #FFF0F2;

        --mentor-bg: #F7F9FD;
        --mentor-white: #FFFFFF;
        --mentor-text: #17213A;
        --mentor-muted: #77839A;
        --mentor-border: #E7ECF4;

        --mentor-radius: 20px;
        --mentor-shadow: 0 8px 30px rgba(28, 48, 86, .055);
    }


    /* =========================================================
       PAGE
    ========================================================= */

    .mentor-dashboard {
        min-height: 100vh;
        background: var(--mentor-bg);
        padding: 26px 30px 55px;
        color: var(--mentor-text);
    }

    .mentor-container {
        width: 100%;
        max-width: 1550px;
        margin: 0 auto;
    }


    /* =========================================================
       PROFESSIONAL HERO
    ========================================================= */

    .mentor-hero {
        position: relative;
        overflow: hidden;
        min-height: 365px;

        display: flex;
        align-items: stretch;
        justify-content: space-between;

        border-radius: 28px;

        background:
            radial-gradient(
                circle at 82% 15%,
                rgba(51,118,242,.12),
                transparent 28%
            ),
            radial-gradient(
                circle at 92% 88%,
                rgba(115,87,232,.10),
                transparent 30%
            ),
            linear-gradient(
                120deg,
                #FFFFFF 0%,
                #FBFCFF 52%,
                #F2F6FF 100%
            );

        border: 1px solid #E5EBF5;

        box-shadow:
            0 16px 42px rgba(31,55,95,.065);

        margin-bottom: 28px;
    }


    .mentor-hero::before {
        content: "";

        position: absolute;

        width: 470px;
        height: 470px;

        right: -185px;
        top: -225px;

        border: 1px solid rgba(51,118,242,.075);

        border-radius: 50%;
    }


    .mentor-hero::after {
        content: "";

        position: absolute;

        width: 330px;
        height: 330px;

        right: 125px;
        bottom: -250px;

        border: 1px solid rgba(115,87,232,.07);

        border-radius: 50%;
    }


    /* =========================================================
       HERO CONTENT
       TIGHTER GAP BETWEEN CONTENT + VISUAL
    ========================================================= */

    .mentor-hero-content {
        position: relative;
        z-index: 5;

        width: 54%;

        padding: 48px 10px 44px 50px;

        display: flex;
        flex-direction: column;
        justify-content: center;
    }


    .mentor-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        width: fit-content;

        margin-bottom: 16px;

        color: var(--mentor-blue);

        font-size: 13px;
        font-weight: 700;
        letter-spacing: .15px;
    }


    .mentor-eyebrow span {
        width: 8px;
        height: 8px;

        border-radius: 50%;

        background: var(--mentor-blue);

        box-shadow:
            0 0 0 5px rgba(51,118,242,.09);
    }


    .mentor-hero-title {
        margin: 0;

        max-width: 680px;

        font-size: clamp(35px, 4vw, 51px);

        line-height: 1.08;

        letter-spacing: -1.6px;

        font-weight: 600;

        color: #17233D;
    }


    .mentor-hero-title strong {
        color: var(--mentor-blue);
        font-weight: 600;
    }


    .mentor-hero-description {
        max-width: 620px;

        margin: 17px 0 26px;

        color: #6F7C91;

        font-size: 15.5px;

        line-height: 1.72;
    }


    /* =========================================================
       HERO BUTTONS
    ========================================================= */

    .mentor-hero-actions {
        display: flex !important;
        flex-direction: row !important;
        align-items: center;
        justify-content: flex-start;
        gap: 11px;
        flex-wrap: nowrap !important;
        width: 100%;
        margin-top: 1px;
    }


    .mentor-primary-btn {
        display: inline-flex;
        flex: 0 0 auto;

        align-items: center;
        justify-content: center;
        gap: 9px;

        min-height: 50px;

        padding: 0 21px;

        border-radius: 11px;

        background: var(--mentor-blue);

        color: #fff !important;

        text-decoration: none;

        font-size: 13.5px;
        font-weight: 700;

        white-space: nowrap;

        transition: .2s ease;

        box-shadow:
            0 9px 20px rgba(51,118,242,.18);
    }


    .mentor-primary-btn:hover {
        background: var(--mentor-blue-dark);

        transform: translateY(-1px);

        color: #fff !important;
    }


    .mentor-secondary-btn {
        display: inline-flex;
        flex: 0 0 auto;

        align-items: center;
        justify-content: center;
        gap: 8px;

        min-height: 50px;

        padding: 0 19px;

        border-radius: 11px;

        background: rgba(255,255,255,.82);

        color: #33415C !important;

        border: 1px solid #DDE4EF;

        text-decoration: none;

        font-size: 13.5px;
        font-weight: 600;

        white-space: nowrap;

        transition: .2s ease;
    }


    .mentor-secondary-btn:hover {
        background: #fff;

        border-color: #CBD7E8;

        color: var(--mentor-blue) !important;
    }


    /* =========================================================
       PROFESSIONAL HERO VISUAL
       MOVED CLOSER TO HERO CONTENT
    ========================================================= */

    .mentor-hero-visual {
        position: relative;

        width: 46%;
        min-height: 365px;

        overflow: hidden;

        margin-left: -25px;
    }


    .mentor-visual-glow {
        position: absolute;

        width: 300px;
        height: 300px;

        right: 92px;
        top: 34px;

        border-radius: 50%;

        background:
            radial-gradient(
                circle,
                rgba(51,118,242,.13) 0%,
                rgba(115,87,232,.07) 43%,
                transparent 72%
            );
    }


    .mentor-visual-ring {
        position: absolute;

        width: 270px;
        height: 270px;

        right: 105px;
        top: 45px;

        border: 1px solid rgba(51,118,242,.12);

        border-radius: 50%;
    }


    .mentor-visual-ring::before {
        content: "";

        position: absolute;

        inset: 19px;

        border: 1px dashed rgba(51,118,242,.13);

        border-radius: 50%;
    }


    .mentor-profile-card {
        position: absolute;

        z-index: 4;

        width: 245px;

        right: 125px;
        top: 68px;

        padding: 21px;

        border-radius: 22px;

        background: rgba(255,255,255,.94);

        border: 1px solid rgba(221,228,240,.95);

        box-shadow:
            0 24px 50px rgba(35,55,95,.13);

        backdrop-filter: blur(10px);
    }


    .mentor-profile-top {
        display: flex;

        align-items: center;

        gap: 12px;

        padding-bottom: 17px;

        border-bottom: 1px solid #EDF1F6;
    }


    .mentor-profile-avatar {
        width: 50px;
        height: 50px;

        flex: 0 0 50px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 15px;

        background:
            linear-gradient(
                145deg,
                #EAF2FF,
                #F1ECFF
            );

        color: var(--mentor-blue);

        font-size: 15px;
        font-weight: 800;

        box-shadow:
            inset 0 0 0 1px rgba(51,118,242,.06);
    }


    .mentor-profile-name {
        min-width: 0;
    }


    .mentor-profile-name strong {
        display: block;

        overflow: hidden;

        color: #1C2943;

        font-size: 13px;
        font-weight: 700;

        text-overflow: ellipsis;
        white-space: nowrap;
    }


    .mentor-profile-name span {
        display: block;

        margin-top: 4px;

        color: #8B96A8;

        font-size: 10.5px;
    }


    .mentor-profile-status {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        margin-top: 17px;

        padding: 6px 9px;

        border-radius: 999px;

        background: #EAF9F2;

        color: #159361;

        font-size: 10px;
        font-weight: 700;
    }


    .mentor-profile-status i {
        font-size: 6px;
    }


    .mentor-profile-focus {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 8px;

        margin-top: 13px;
    }


    .mentor-focus-item {
        padding: 10px;

        border-radius: 12px;

        background: #F8FAFD;

        border: 1px solid #EEF2F7;
    }


    .mentor-focus-item i {
        display: block;

        margin-bottom: 6px;

        color: var(--mentor-blue);

        font-size: 11px;
    }


    .mentor-focus-item span {
        display: block;

        color: #66738A;

        font-size: 9.5px;
        line-height: 1.35;
    }


    .mentor-floating-card {
        position: absolute;

        z-index: 6;

        display: flex;

        align-items: center;

        gap: 9px;

        padding: 10px 12px;

        border-radius: 12px;

        background: #fff;

        border: 1px solid #E5EAF2;

        box-shadow:
            0 12px 28px rgba(36,54,90,.10);
    }


    .mentor-floating-icon {
        width: 30px;
        height: 30px;

        flex: 0 0 30px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 9px;

        font-size: 11px;
    }


    .mentor-floating-text small {
        display: block;

        margin-bottom: 2px;

        color: #929CAD;

        font-size: 9px;
    }


    .mentor-floating-text strong {
        display: block;

        color: #26324A;

        font-size: 10.5px;
        font-weight: 700;
    }


    .mentor-floating-card.one {
        left: 8px;
        top: 63px;
    }


    .mentor-floating-card.two {
        right: 14px;
        bottom: 55px;
    }


    .mentor-floating-card.one .mentor-floating-icon {
        background: #EAF2FF;
        color: var(--mentor-blue);
    }


    .mentor-floating-card.two .mentor-floating-icon {
        background: #EAF9F2;
        color: var(--mentor-green);
    }


    .mentor-visual-tag {
        position: absolute;

        z-index: 5;

        right: 267px;
        top: 39px;

        width: 28px;
        height: 28px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #fff;

        border: 1px solid #E5EAF2;

        color: var(--mentor-purple);

        box-shadow:
            0 8px 18px rgba(36,54,90,.08);

        font-size: 10px;
    }


    /* =========================================================
       PROFESSIONAL HERO RESPONSIVE
    ========================================================= */

    @media (max-width: 1250px) {

        .mentor-profile-card {
            right: 75px;
        }

        .mentor-visual-ring,
        .mentor-visual-glow {
            right: 55px;
        }

        .mentor-visual-tag {
            right: 215px;
        }
    }


    @media (max-width: 1000px) {

        .mentor-hero-content {
            width: 65%;
            padding-left: 35px;
            padding-right: 10px;
        }


        .mentor-hero-visual {
            width: 35%;
            margin-left: 0;
        }


        .mentor-profile-card {
            right: 20px;
        }


        .mentor-visual-ring,
        .mentor-visual-glow {
            right: -25px;
        }


        .mentor-floating-card,
        .mentor-visual-tag {
            display: none;
        }
    }


    @media (max-width: 767px) {

        .mentor-hero {
            min-height: auto;
        }


        .mentor-hero-content {
            width: 100%;
            padding: 30px 24px;
        }


        .mentor-hero-visual {
            display: none;
        }


        .mentor-hero-title {
            font-size: 32px;
            letter-spacing: -1px;
        }


        .mentor-hero-description {
            font-size: 14px;
        }


        .mentor-hero-actions {
            flex-direction: row !important;
            flex-wrap: wrap !important;
        }


        .mentor-primary-btn,
        .mentor-secondary-btn {
            min-height: 48px;
            padding: 0 16px;
            font-size: 13px;
        }
    }


    @media (max-width: 480px) {

        .mentor-hero-title {
            font-size: 28px;
        }


        .mentor-hero-actions {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            gap: 8px;
        }


        .mentor-primary-btn,
        .mentor-secondary-btn {
            flex: 0 0 auto;
            min-height: 45px;
            padding: 0 13px;
            font-size: 12px;
        }
    }


    /* =========================================================
       SECTION HEADING
    ========================================================= */

    .mentor-section-heading {
        display: flex;

        align-items: center;

        justify-content: center;

        gap: 20px;

        margin: 0 0 15px;

        text-align: center;
    }


    .mentor-section-heading > div {
        width: 100%;

        text-align: center;
    }


    .mentor-section-heading h2 {
        margin: 0;

        font-size: 22px;

        font-weight: 700;

        letter-spacing: -.4px;

        color: #1B2741;
    }


    .mentor-section-heading p {
        margin: 5px 0 0;

        color: var(--mentor-muted);

        font-size: 13px;
    }


    .mentor-view-all {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        color: var(--mentor-blue);

        text-decoration: none;

        font-size: 12.5px;

        font-weight: 700;
    }


    .mentor-view-all:hover {
        color: var(--mentor-blue-dark);
    }


    /* =========================================================
       QUICK ACTION BENTO
    ========================================================= */

    .mentor-actions-grid {
        display: grid;

        grid-template-columns:
            1.35fr
            .9fr
            .9fr
            1.1fr;

        grid-template-rows:
            125px
            125px;

        gap: 14px;

        margin-bottom: 30px;
    }


    .mentor-action {
        position: relative;

        overflow: hidden;

        display: flex;

        align-items: flex-end;

        padding: 19px;

        text-decoration: none !important;

        border-radius: 18px;

        border: 1px solid var(--mentor-border);

        background: #fff;

        color: var(--mentor-text) !important;

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease;
    }


    .mentor-action:hover {
        transform: translateY(-3px);

        box-shadow:
            0 12px 28px rgba(38,61,100,.09);

        border-color: #D6E0EF;
    }


    .mentor-action-main {
        grid-row: span 2;

        align-items: center;

        padding: 25px;

        background:
            radial-gradient(
                circle at 90% 10%,
                rgba(51,118,242,.12),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #F8FBFF,
                #EEF4FF
            );

        border-color: #DCE7FA;
    }


    .mentor-action-main .action-content {
        max-width: 260px;
    }


    .mentor-action-main .action-icon {
        width: 56px;
        height: 56px;

        margin-bottom: 20px;

        border-radius: 17px;

        background: #fff;

        color: var(--mentor-blue);

        box-shadow:
            0 8px 20px rgba(51,118,242,.11);

        font-size: 22px;

        display: flex;
        align-items: center;
        justify-content: center;
    }


    .mentor-action-main h3 {
        font-size: 21px;

        margin: 0 0 7px;
    }


    .mentor-action-main p {
        max-width: 230px;

        margin: 0;

        color: #738098;

        font-size: 12.5px;

        line-height: 1.6;
    }


    .mentor-action-main .action-arrow {
        position: absolute;

        right: 21px;
        bottom: 21px;

        width: 35px;
        height: 35px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: var(--mentor-blue);

        color: #fff;
    }


    .mentor-action-small {
        align-items: center;

        gap: 13px;

        padding: 17px;
    }


    .mentor-action-small .action-icon {
        width: 43px;
        height: 43px;

        flex: 0 0 43px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 13px;

        font-size: 16px;
    }


    .mentor-action-small h3 {
        margin: 0 0 4px;

        font-size: 14px;

        font-weight: 700;
    }


    .mentor-action-small p {
        margin: 0;

        color: var(--mentor-muted);

        font-size: 11.5px;

        line-height: 1.4;
    }


    .mentor-action-small .action-arrow {
        position: absolute;

        right: 15px;
        top: 15px;

        color: #A1ABBB;

        font-size: 11px;
    }


    .mentor-action-review {
        grid-column: 2 / 4;

        background:
            linear-gradient(
                135deg,
                #FFFDFC,
                #FFF8EE
            );

        border-color: #F5E5C8;
    }


    .mentor-action-webinar {
        background:
            linear-gradient(
                135deg,
                #FCFBFF,
                #F5F1FF
            );

        border-color: #E7E0FA;
    }


    .mentor-action-training {
        background:
            linear-gradient(
                135deg,
                #FBFFFD,
                #EFFAF5
            );

        border-color: #DDEFE6;
    }


    .mentor-action-interview {
        background:
            linear-gradient(
                135deg,
                #FFFDFD,
                #FFF1F3
            );

        border-color: #F5DFE3;
    }


    .mentor-action-article {
        background:
            linear-gradient(
                135deg,
                #FFFFFF,
                #F6F7F9
            );
    }


    .action-blue {
        background: #EAF2FF;
        color: var(--mentor-blue);
    }


    .action-orange {
        background: #FFF0D5;
        color: var(--mentor-orange);
    }


    .action-purple {
        background: #EDE7FF;
        color: var(--mentor-purple);
    }


    .action-green {
        background: #DFF7EB;
        color: var(--mentor-green);
    }


    .action-red {
        background: #FFE3E7;
        color: var(--mentor-red);
    }


    .action-gray {
        background: #EEF0F3;
        color: #677286;
    }


    /* =========================================================
       MAIN CONTENT
    ========================================================= */

    .mentor-content-grid {
        display: grid;

        grid-template-columns:
            minmax(0, 1.65fr)
            minmax(320px, .95fr);

        gap: 20px;

        align-items: start;
    }


    .mentor-left,
    .mentor-right {
        display: flex;

        flex-direction: column;

        gap: 20px;

        min-width: 0;
    }


    /* =========================================================
       PANEL
    ========================================================= */

    .mentor-panel {
        overflow: hidden;

        background: #fff;

        border: 1px solid var(--mentor-border);

        border-radius: var(--mentor-radius);

        box-shadow: var(--mentor-shadow);
    }


    .mentor-panel-head {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        padding: 18px 20px;

        border-bottom: 1px solid #F0F2F6;
    }


    .mentor-panel-title {
        display: flex;

        align-items: center;

        gap: 11px;

        min-width: 0;
    }


    .mentor-panel-icon {
        width: 38px;
        height: 38px;

        flex: 0 0 38px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 11px;

        font-size: 14px;
    }


    .mentor-panel-title h3 {
        margin: 0;

        font-size: 15px;

        font-weight: 700;

        color: #1B2741;
    }


    .mentor-panel-title p {
        margin: 2px 0 0;

        color: #909AAA;

        font-size: 11.5px;
    }


    .mentor-count {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        min-width: 25px;

        height: 25px;

        padding: 0 8px;

        margin-left: 4px;

        border-radius: 999px;

        background: var(--mentor-blue-soft);

        color: var(--mentor-blue);

        font-size: 11px;

        font-weight: 700;
    }


    /* =========================================================
       MOCK INTERVIEWS
    ========================================================= */

    .interview-feature {
        padding: 18px;

        background:
            linear-gradient(
                110deg,
                #F7FAFF 0%,
                #FFFFFF 65%
            );
    }


    .interview-item {
        display: grid;

        grid-template-columns:
            62px
            minmax(0, 1fr)
            auto;

        align-items: center;

        gap: 15px;

        padding: 14px;

        border: 1px solid #E9EEF6;

        border-radius: 15px;

        background: #fff;

        transition: .18s ease;
    }


    .interview-item + .interview-item {
        margin-top: 10px;
    }


    .interview-item:hover {
        border-color: #D7E2F3;

        box-shadow:
            0 7px 18px rgba(40,63,100,.055);
    }


    .interview-date {
        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        width: 62px;
        height: 62px;

        border-radius: 14px;

        background: var(--mentor-purple-soft);

        color: var(--mentor-purple);
    }


    .interview-date strong {
        font-size: 20px;

        line-height: 1;
    }


    .interview-date span {
        margin-top: 4px;

        font-size: 10px;

        font-weight: 700;

        text-transform: uppercase;
    }


    .interview-info {
        min-width: 0;
    }


    .interview-name {
        margin: 0 0 4px;

        color: #1C2943;

        font-size: 14px;

        font-weight: 700;
    }


    .interview-meta {
        margin: 0;

        color: #8994A7;

        font-size: 12px;
    }


    .interview-actions {
        display: flex;

        align-items: center;

        gap: 7px;
    }


    .mentor-small-btn {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 6px;

        padding: 8px 12px;

        border-radius: 9px;

        text-decoration: none !important;

        border: 1px solid #E1E6EE;

        background: #fff;

        color: #465269 !important;

        font-size: 11.5px;

        font-weight: 700;

        white-space: nowrap;

        transition: .18s ease;
    }


    .mentor-small-btn:hover {
        color: var(--mentor-blue) !important;

        border-color: #C9D7ED;

        background: #F8FAFF;
    }


    .mentor-small-btn.primary {
        background: var(--mentor-blue);

        border-color: var(--mentor-blue);

        color: #fff !important;
    }


    .mentor-small-btn.primary:hover {
        background: var(--mentor-blue-dark);

        color: #fff !important;
    }


    /* =========================================================
       RESUME REVIEWS
    ========================================================= */

    .review-list {
        padding: 5px 0;
    }


    .review-item {
        display: flex;

        align-items: center;

        gap: 12px;

        padding: 13px 20px;

        border-bottom: 1px solid #F0F2F6;
    }


    .review-item:last-child {
        border-bottom: 0;
    }


    .review-avatar,
    .request-avatar {
        width: 39px;
        height: 39px;

        flex: 0 0 39px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: var(--mentor-blue-soft);

        color: var(--mentor-blue);

        font-size: 12px;

        font-weight: 700;
    }


    .review-main {
        min-width: 0;

        flex: 1;
    }


    .review-name {
        margin: 0 0 3px;

        color: #253149;

        font-size: 13px;

        font-weight: 700;
    }


    .review-sub {
        margin: 0;

        color: #929CAC;

        font-size: 11.5px;
    }


    .status-pill {
        display: inline-flex;

        align-items: center;

        padding: 5px 9px;

        border-radius: 999px;

        font-size: 10.5px;

        font-weight: 700;

        white-space: nowrap;
    }


    .status-pending {
        background: var(--mentor-orange-soft);

        color: #D88900;
    }


    .status-assigned {
        background: var(--mentor-blue-soft);

        color: var(--mentor-blue);
    }


    .status-review {
        background: var(--mentor-purple-soft);

        color: var(--mentor-purple);
    }


    /* =========================================================
       MENTOR REQUESTS
    ========================================================= */

    .request-feature {
        position: relative;

        padding: 20px;

        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(51,118,242,.11),
                transparent 35%
            ),
            #fff;
    }


    .request-highlight {
        display: flex;

        align-items: center;

        gap: 13px;

        margin-bottom: 15px;

        padding: 12px 14px;

        border-radius: 13px;

        background: #F7FAFF;

        border: 1px solid #E5ECF7;
    }


    .request-highlight-icon {
        width: 40px;
        height: 40px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 11px;

        background: var(--mentor-blue);

        color: #fff;
    }


    .request-highlight strong {
        display: block;

        color: #1B2741;

        font-size: 13px;
    }


    .request-highlight span {
        display: block;

        margin-top: 2px;

        color: #8A95A7;

        font-size: 11px;
    }


    .request-item {
        display: flex;

        align-items: center;

        gap: 11px;

        padding: 11px 0;

        border-bottom: 1px solid #F0F2F6;
    }


    .request-item:last-child {
        border-bottom: 0;
    }


    .request-info {
        flex: 1;

        min-width: 0;
    }


    .request-name {
        margin: 0 0 3px;

        font-size: 12.5px;

        font-weight: 700;

        color: #29354D;
    }


    .request-goal {
        margin: 0;

        overflow: hidden;

        color: #929CAC;

        font-size: 11px;

        text-overflow: ellipsis;

        white-space: nowrap;
    }


    /* =========================================================
       MENTEE SESSIONS
    ========================================================= */

    .session-list {
        padding: 4px 0;
    }


    .session-item {
        display: flex;

        align-items: center;

        gap: 12px;

        padding: 13px 20px;

        border-bottom: 1px solid #F0F2F6;
    }


    .session-item:last-child {
        border-bottom: 0;
    }


    .session-date {
        width: 48px;
        height: 48px;

        flex: 0 0 48px;

        display: flex;

        flex-direction: column;

        align-items: center;
        justify-content: center;

        border-radius: 13px;

        background: var(--mentor-green-soft);

        color: #169661;
    }


    .session-date strong {
        font-size: 16px;

        line-height: 1;
    }


    .session-date span {
        margin-top: 3px;

        font-size: 9px;

        font-weight: 700;

        text-transform: uppercase;
    }


    .session-info {
        flex: 1;

        min-width: 0;
    }


    .session-name {
        margin: 0 0 3px;

        color: #29354D;

        font-size: 13px;

        font-weight: 700;
    }


    .session-meta {
        margin: 0;

        color: #929CAC;

        font-size: 11px;
    }


    /* =========================================================
       WEBINARS
    ========================================================= */

    .webinar-item {
        padding: 15px 20px;

        border-bottom: 1px solid #F0F2F6;
    }


    .webinar-item:last-child {
        border-bottom: 0;
    }


    .webinar-top {
        display: flex;

        justify-content: space-between;

        gap: 10px;
    }


    .webinar-title {
        min-width: 0;
    }


    .webinar-title strong {
        display: block;

        overflow: hidden;

        color: #29354D;

        font-size: 12.5px;

        font-weight: 700;

        text-overflow: ellipsis;

        white-space: nowrap;
    }


    .webinar-title span {
        display: block;

        margin-top: 4px;

        color: #929CAC;

        font-size: 11px;
    }


    .registration-count {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        height: fit-content;

        padding: 6px 9px;

        border-radius: 8px;

        background: var(--mentor-purple-soft);

        color: var(--mentor-purple);

        font-size: 10.5px;

        font-weight: 700;

        white-space: nowrap;
    }


    .registration-progress {
        height: 5px;

        margin-top: 10px;

        overflow: hidden;

        background: #EEF1F6;

        border-radius: 99px;
    }


    .registration-progress span {
        display: block;

        height: 100%;

        background: var(--mentor-purple);

        border-radius: inherit;
    }


    /* =========================================================
       REGISTRATION TABLE
    ========================================================= */

    .registration-table-wrap {
        overflow-x: auto;
    }


    .registration-table {
        width: 100%;

        border-collapse: collapse;

        font-size: 12px;
    }


    .registration-table th {
        padding: 10px 18px;

        background: #FAFBFD;

        color: #8994A7;

        text-align: left;

        font-size: 10.5px;

        font-weight: 700;

        white-space: nowrap;
    }


    .registration-table td {
        padding: 11px 18px;

        border-top: 1px solid #F0F2F6;

        color: #556177;

        vertical-align: middle;
    }


    .registration-person {
        display: flex;

        align-items: center;

        gap: 8px;

        color: #29354D;

        font-weight: 600;

        white-space: nowrap;
    }


    .tiny-avatar {
        width: 28px;
        height: 28px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: var(--mentor-blue-soft);

        color: var(--mentor-blue);

        font-size: 9px;

        font-weight: 700;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .mentor-empty {
        padding: 28px 20px;

        text-align: center;
    }


    .mentor-empty-icon {
        width: 45px;
        height: 45px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin: 0 auto 9px;

        border-radius: 14px;

        background: #F4F6F9;

        color: #A8B2C1;
    }


    .mentor-empty strong {
        display: block;

        margin-bottom: 3px;

        color: #59657A;

        font-size: 12.5px;
    }


    .mentor-empty span {
        display: block;

        color: #9AA4B3;

        font-size: 11px;
    }


    /* =========================================================
       ALERT
    ========================================================= */

    .mentor-alert {
        display: flex;

        align-items: center;

        gap: 9px;

        margin-bottom: 18px;

        padding: 11px 15px;

        border: 1px solid #CBEEDC;

        border-radius: 11px;

        background: #EAF9F1;

        color: #18764E;

        font-size: 12.5px;

        font-weight: 600;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1250px) {

        .mentor-actions-grid {
            grid-template-columns:
                1.2fr
                1fr
                1fr;

            grid-template-rows:
                130px
                130px;
        }


        .mentor-action-main {
            grid-row: span 2;
        }


        .mentor-action-review {
            grid-column: auto;
        }


        .mentor-content-grid {
            grid-template-columns: 1fr;
        }


        .mentor-right {
            display: grid;

            grid-template-columns:
                1fr
                1fr;

            align-items: start;
        }


        .mentor-right .mentor-panel:last-child {
            grid-column: span 2;
        }
    }


    @media (max-width: 1000px) {

        .mentor-hero-content {
            width: 65%;

            padding-left: 35px;
        }


        .mentor-hero-visual {
            width: 35%;
            margin-left: 0;
        }


        .mentor-actions-grid {
            grid-template-columns:
                1fr
                1fr;

            grid-template-rows: auto;
        }


        .mentor-action-main {
            grid-column: span 2;

            grid-row: auto;

            min-height: 190px;
        }


        .mentor-action-review {
            grid-column: auto;
        }


        .mentor-action-small {
            min-height: 115px;
        }
    }


    @media (max-width: 767px) {

        .mentor-dashboard {
            padding: 15px 12px 40px;
        }


        .mentor-hero {
            min-height: auto;
        }


        .mentor-hero-content {
            width: 100%;

            padding: 30px 24px;
        }


        .mentor-hero-visual {
            display: none;
        }


        .mentor-hero-title {
            font-size: 32px;

            letter-spacing: -1px;
        }


        .mentor-hero-description {
            font-size: 14px;
        }


        .mentor-hero-actions {
            flex-direction: row !important;

            flex-wrap: wrap !important;
        }


        .mentor-primary-btn,
        .mentor-secondary-btn {
            min-height: 48px;

            padding: 0 16px;

            font-size: 13px;
        }


        .mentor-section-heading {
            align-items: center;
            justify-content: center;
            text-align: center;
        }


        .mentor-section-heading > div {
            text-align: center;
        }


        .mentor-actions-grid {
            grid-template-columns:
                1fr
                1fr;

            gap: 10px;
        }


        .mentor-action-main {
            grid-column: span 2;
        }


        .mentor-action-small {
            min-height: 125px;
        }


        .mentor-action-small .action-content {
            align-self: flex-end;
        }


        .mentor-right {
            display: flex;
        }


        .mentor-right .mentor-panel:last-child {
            grid-column: auto;
        }


        .interview-item {
            grid-template-columns:
                52px
                minmax(0,1fr);
        }


        .interview-date {
            width: 52px;
            height: 52px;
        }


        .interview-actions {
            grid-column: 2;

            justify-content: flex-start;
        }


        .review-item {
            flex-wrap: wrap;
        }
    }


    @media (max-width: 480px) {

        .mentor-hero-title {
            font-size: 28px;
        }


        .mentor-hero-actions {
            display: flex !important;

            flex-direction: row !important;

            flex-wrap: wrap !important;

            gap: 8px;
        }


        .mentor-primary-btn,
        .mentor-secondary-btn {
            flex: 0 0 auto;

            min-height: 45px;

            padding: 0 13px;

            font-size: 12px;
        }


        .mentor-actions-grid {
            grid-template-columns: 1fr;
        }


        .mentor-action-main {
            grid-column: auto;
        }


        .mentor-action-small {
            min-height: 95px;
        }


        .mentor-action-small .action-content {
            align-self: center;
        }


        .mentor-section-heading h2 {
            font-size: 19px;
        }


        .mentor-panel-head {
            padding: 15px;
        }


        .interview-feature {
            padding: 12px;
        }


        .interview-item {
            padding: 12px;
        }
    }



    /* =========================================================
       FINAL MOBILE RESPONSIVE OVERRIDES
       Keeps desktop design unchanged and makes every dashboard
       section fit small screens without horizontal overflow.
    ========================================================= */

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    .mentor-dashboard,
    .mentor-dashboard * {
        min-width: 0;
    }

    .mentor-dashboard {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .mentor-container {
        width: 100%;
        max-width: 1550px;
        margin: 0 auto;
    }

    /* Tablets */
    @media (max-width: 900px) {

        .mentor-dashboard {
            padding: 18px 14px 40px;
        }

        .mentor-hero {
            min-height: 0;
            margin-bottom: 22px;
        }

        .mentor-hero-content {
            width: 100%;
            padding: 34px 28px;
        }

        .mentor-hero-visual {
            display: none;
        }

        .mentor-hero-title {
            max-width: 100%;
            font-size: clamp(30px, 6vw, 42px);
            letter-spacing: -1px;
        }

        .mentor-hero-description {
            max-width: 100%;
        }

        .mentor-actions-grid {
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto;
            gap: 10px;
        }

        .mentor-action-main {
            grid-column: 1 / -1;
            grid-row: auto;
            min-height: 175px;
        }

        .mentor-action-review {
            grid-column: auto;
        }

        .mentor-action-small {
            min-height: 110px;
        }

        .mentor-content-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .mentor-left,
        .mentor-right {
            width: 100%;
            min-width: 0;
        }

        .mentor-right {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .mentor-right .mentor-panel:last-child {
            grid-column: 1 / -1;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {

        .mentor-dashboard {
            width: 100%;
            max-width: 100%;
            padding: 12px 10px 32px;
            overflow-x: hidden;
        }

        .mentor-container {
            width: 100%;
            max-width: 100%;
        }

        .mentor-alert {
            align-items: flex-start;
            margin-bottom: 12px;
            padding: 10px 12px;
            font-size: 11.5px;
            line-height: 1.45;
        }

        /* Hero */
        .mentor-hero {
            width: 100%;
            border-radius: 20px;
            margin-bottom: 22px;
        }

        .mentor-hero-content {
            width: 100%;
            padding: 27px 20px 25px;
        }

        .mentor-eyebrow {
            margin-bottom: 12px;
            font-size: 11px;
        }

        .mentor-hero-title {
            width: 100%;
            font-size: 29px;
            line-height: 1.15;
            letter-spacing: -.8px;
        }

        .mentor-hero-description {
            width: 100%;
            margin: 13px 0 20px;
            font-size: 13px;
            line-height: 1.65;
        }

        .mentor-hero-actions {
            width: 100%;
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .mentor-primary-btn,
        .mentor-secondary-btn {
            width: 100%;
            min-width: 0;
            min-height: 44px;
            padding: 0 10px;
            gap: 6px;
            border-radius: 10px;
            font-size: 11.5px;
            white-space: normal;
            text-align: center;
        }

        .mentor-primary-btn i:last-child {
            display: none;
        }

        /* Section heading */
        .mentor-section-heading {
            width: 100%;
            margin-bottom: 12px;
            gap: 0;
        }

        .mentor-section-heading > div {
            width: 100%;
        }

        .mentor-section-heading h2 {
            font-size: 19px;
            line-height: 1.25;
        }

        .mentor-section-heading p {
            max-width: 100%;
            margin-top: 4px;
            font-size: 11.5px;
            line-height: 1.45;
        }

        /* Quick actions - one clean card per row */
        .mentor-actions-grid {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
            grid-template-rows: auto;
            gap: 9px;
            margin-bottom: 22px;
        }

        .mentor-action,
        .mentor-action-main,
        .mentor-action-small {
            width: 100%;
            min-width: 0;
            grid-column: auto;
            grid-row: auto;
        }

        .mentor-action-main {
            min-height: 150px;
            padding: 19px;
            align-items: center;
        }

        .mentor-action-main .action-content {
            max-width: calc(100% - 40px);
        }

        .mentor-action-main .action-icon {
            width: 45px;
            height: 45px;
            margin-bottom: 12px;
            border-radius: 13px;
            font-size: 18px;
        }

        .mentor-action-main h3 {
            margin-bottom: 5px;
            font-size: 17px;
        }

        .mentor-action-main p {
            max-width: 100%;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .mentor-action-main .action-arrow {
            right: 14px;
            bottom: 14px;
            width: 30px;
            height: 30px;
            font-size: 11px;
        }

        .mentor-action-small {
            min-height: 82px;
            padding: 13px;
            gap: 10px;
            align-items: center;
        }

        .mentor-action-small .action-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 11px;
            font-size: 14px;
        }

        .mentor-action-small .action-content {
            min-width: 0;
            align-self: center;
        }

        .mentor-action-small h3 {
            margin-bottom: 3px;
            font-size: 13px;
            line-height: 1.25;
        }

        .mentor-action-small p {
            font-size: 10.5px;
            line-height: 1.35;
        }

        .mentor-action-small .action-arrow {
            right: 11px;
            top: 11px;
            font-size: 9px;
        }

        /* Main columns */
        .mentor-content-grid {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .mentor-left,
        .mentor-right {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .mentor-right .mentor-panel:last-child {
            grid-column: auto;
        }

        /* Every panel */
        .mentor-panel {
            width: 100%;
            max-width: 100%;
            border-radius: 16px;
        }

        .mentor-panel-head {
            width: 100%;
            padding: 13px 14px;
            gap: 10px;
            align-items: center;
        }

        .mentor-panel-title {
            flex: 1 1 auto;
            min-width: 0;
            gap: 9px;
        }

        .mentor-panel-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 10px;
            font-size: 12px;
        }

        .mentor-panel-title > div:last-child {
            min-width: 0;
        }

        .mentor-panel-title h3 {
            display: block;
            min-width: 0;
            font-size: 13px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .mentor-panel-title p {
            max-width: 100%;
            margin-top: 2px;
            font-size: 10px;
            line-height: 1.35;
        }

        .mentor-count {
            min-width: 21px;
            height: 21px;
            padding: 0 6px;
            margin-left: 2px;
            font-size: 9px;
            vertical-align: middle;
        }

        .mentor-view-all {
            flex: 0 0 auto;
            font-size: 10px;
            gap: 4px;
            white-space: nowrap;
        }

        /* Mock interviews */
        .interview-feature {
            padding: 10px;
        }

        .interview-item {
            width: 100%;
            grid-template-columns: 46px minmax(0, 1fr);
            gap: 9px;
            padding: 10px;
            border-radius: 12px;
        }

        .interview-date {
            width: 46px;
            height: 46px;
            border-radius: 11px;
        }

        .interview-date strong {
            font-size: 16px;
        }

        .interview-date span {
            font-size: 8px;
        }

        .interview-name {
            margin-bottom: 3px;
            font-size: 12px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .interview-meta {
            font-size: 10px;
            line-height: 1.4;
        }

        .interview-actions {
            grid-column: 2;
            width: 100%;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 1px;
        }

        .mentor-small-btn {
            max-width: 100%;
            padding: 7px 9px;
            border-radius: 8px;
            font-size: 10px;
        }

        /* Resume reviews */
        .review-list {
            padding: 3px 0;
        }

        .review-item {
            width: 100%;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 11px 13px;
        }

        .review-avatar,
        .request-avatar {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            font-size: 10px;
        }

        .review-main {
            flex: 1 1 calc(100% - 50px);
            min-width: 0;
        }

        .review-name {
            font-size: 11.5px;
            overflow-wrap: anywhere;
        }

        .review-sub {
            font-size: 10px;
            line-height: 1.35;
        }

        .status-pill {
            margin-left: 42px;
            font-size: 9.5px;
            padding: 4px 7px;
        }

        /* Mentor requests */
        .request-feature {
            padding: 13px;
        }

        .request-highlight {
            width: 100%;
            gap: 9px;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 11px;
        }

        .request-highlight-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 9px;
            font-size: 12px;
        }

        .request-highlight strong {
            font-size: 11px;
        }

        .request-highlight span {
            font-size: 9.5px;
            line-height: 1.35;
        }

        .request-item {
            width: 100%;
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto;
            align-items: center;
            gap: 8px;
            padding: 10px 0;
        }

        .request-name {
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .request-goal {
            max-width: 100%;
            font-size: 9.5px;
        }

        .request-item .mentor-small-btn {
            justify-self: end;
        }

        /* Sessions */
        .session-list {
            padding: 2px 0;
        }

        .session-item {
            width: 100%;
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr) auto;
            gap: 8px;
            padding: 11px 13px;
        }

        .session-date {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 11px;
        }

        .session-date strong {
            font-size: 14px;
        }

        .session-date span {
            font-size: 8px;
        }

        .session-name {
            font-size: 11.5px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .session-meta {
            font-size: 9.5px;
            line-height: 1.4;
        }

        /* Webinars */
        .webinar-item {
            width: 100%;
            padding: 12px 13px;
        }

        .webinar-top {
            width: 100%;
            align-items: flex-start;
            gap: 8px;
        }

        .webinar-title {
            flex: 1 1 auto;
            min-width: 0;
        }

        .webinar-title strong {
            font-size: 11px;
            line-height: 1.35;
            white-space: normal;
            overflow-wrap: anywhere;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .webinar-title span {
            margin-top: 3px;
            font-size: 9.5px;
            line-height: 1.35;
        }

        .registration-count {
            flex: 0 0 auto;
            padding: 5px 7px;
            border-radius: 7px;
            font-size: 9px;
        }

        .registration-progress {
            height: 4px;
            margin-top: 8px;
        }

        /* Tables: remain usable without breaking the page width */
        .registration-table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .registration-table {
            min-width: 560px;
            font-size: 10px;
        }

        .registration-table th,
        .registration-table td {
            padding: 8px 10px;
        }

        /* Empty states */
        .mentor-empty {
            width: 100%;
            padding: 23px 13px;
        }

        .mentor-empty-icon {
            width: 40px;
            height: 40px;
            margin-bottom: 8px;
            border-radius: 12px;
        }

        .mentor-empty strong {
            font-size: 11.5px;
        }

        .mentor-empty span {
            max-width: 100%;
            font-size: 9.5px;
            line-height: 1.45;
        }
    }

    /* Small phones */
    @media (max-width: 480px) {

        .mentor-dashboard {
            padding: 10px 8px 28px;
        }

        .mentor-hero {
            border-radius: 17px;
        }

        .mentor-hero-content {
            padding: 23px 16px 21px;
        }

        .mentor-hero-title {
            font-size: 25px;
            letter-spacing: -.55px;
        }

        .mentor-hero-description {
            font-size: 12px;
            margin-top: 11px;
            margin-bottom: 16px;
        }

        .mentor-hero-actions {
            grid-template-columns: 1fr;
        }

        .mentor-primary-btn,
        .mentor-secondary-btn {
            min-height: 42px;
            font-size: 11px;
        }

        .mentor-section-heading h2 {
            font-size: 18px;
        }

        .mentor-section-heading p {
            font-size: 10.5px;
        }

        .mentor-action-main {
            min-height: 138px;
            padding: 16px;
        }

        .mentor-action-main .action-content {
            max-width: calc(100% - 28px);
        }

        .mentor-action-main h3 {
            font-size: 16px;
        }

        .mentor-action-main p {
            font-size: 10.5px;
        }

        .mentor-action-small {
            min-height: 78px;
            padding: 11px;
        }

        .mentor-action-small .action-icon {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
            font-size: 12px;
        }

        .mentor-action-small h3 {
            font-size: 12px;
        }

        .mentor-action-small p {
            font-size: 9.5px;
        }

        .mentor-panel-head {
            padding: 12px;
        }

        .mentor-panel-title {
            gap: 7px;
        }

        .mentor-panel-icon {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
            font-size: 11px;
        }

        .mentor-panel-title h3 {
            font-size: 12px;
        }

        .mentor-panel-title p {
            font-size: 9px;
        }

        .mentor-view-all {
            font-size: 9px;
        }

        .request-item {
            grid-template-columns: 32px minmax(0, 1fr);
        }

        .request-item .mentor-small-btn {
            grid-column: 2;
            justify-self: start;
            margin-top: 2px;
        }

        .session-item {
            grid-template-columns: 40px minmax(0, 1fr);
        }

        .session-item .mentor-small-btn {
            grid-column: 2;
            justify-self: start;
            margin-top: 2px;
        }

        .interview-item {
            grid-template-columns: 44px minmax(0, 1fr);
        }

        .interview-actions {
            grid-column: 2;
        }

        .status-pill {
            margin-left: 0;
        }
    }

    @media (max-width: 360px) {

        .mentor-dashboard {
            padding-left: 6px;
            padding-right: 6px;
        }

        .mentor-hero-title {
            font-size: 23px;
        }

        .mentor-hero-description {
            font-size: 11.5px;
        }

        .mentor-action-small {
            min-height: 74px;
        }

        .mentor-panel-title h3 {
            font-size: 11.5px;
        }

        .mentor-view-all {
            font-size: 8.5px;
        }

        .registration-count {
            padding-left: 6px;
            padding-right: 6px;
        }
    }

    /* Prevent the dashboard from creating a viewport-wide scrollbar */
    @media (max-width: 767px) {
        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }
    }

</style>
@endpush


@php

    use Carbon\Carbon;

    /*
    |--------------------------------------------------------------------------
    | Safe Route Helper
    |--------------------------------------------------------------------------
    */

    $r = fn (string $name, array $params = []) =>
        \Illuminate\Support\Facades\Route::has($name)
            ? route($name, $params)
            : '#';


    /*
    |--------------------------------------------------------------------------
    | Initials
    |--------------------------------------------------------------------------
    */

    $initials = function (?string $name) {

        $name = trim($name ?? '');

        if ($name === '') {
            return '?';
        }

        $parts = preg_split('/\s+/', $name);

        return strtoupper(
            mb_substr($parts[0], 0, 1) .
            (
                isset($parts[1])
                    ? mb_substr($parts[1], 0, 1)
                    : ''
            )
        );
    };


    /*
    |--------------------------------------------------------------------------
    | Quick Actions
    |--------------------------------------------------------------------------
    */

    $quickActions = [

        [
            'label' => 'My Mentees',
            'icon' => 'fa-user-graduate',
            'tone' => 'action-blue',
            'url' => $r('mentor.mentees.index'),
            'type' => 'main'
        ],

        [
            'label' => 'Resume Reviews',
            'icon' => 'fa-file-lines',
            'tone' => 'action-orange',
            'url' => $r('mentor.resume-reviews.index'),
            'type' => 'review'
        ],

        [
            'label' => 'Webinars',
            'icon' => 'fa-video',
            'tone' => 'action-purple',
            'url' => $r('mentor.webinars.index'),
            'type' => 'webinar'
        ],

        [
            'label' => 'Trainings',
            'icon' => 'fa-chalkboard-user',
            'tone' => 'action-green',
            'url' => $r('mentor.trainings.index'),
            'type' => 'training'
        ],

        [
            'label' => 'Mock Interviews',
            'icon' => 'fa-headset',
            'tone' => 'action-red',
            'url' => $r('mentor.mock-interviews.index'),
            'type' => 'interview'
        ],

        [
            'label' => 'Articles',
            'icon' => 'fa-newspaper',
            'tone' => 'action-gray',
            'url' => $r('mentor.articles.index'),
            'type' => 'article'
        ],

    ];


    /*
    |--------------------------------------------------------------------------
    | Resume Status
    |--------------------------------------------------------------------------
    */

    $reviewStatus = [

        'pending' => [
            'Pending',
            'status-pending'
        ],

        'assigned' => [
            'Assigned',
            'status-assigned'
        ],

        'in_review' => [
            'In review',
            'status-review'
        ],

    ];

@endphp


<div class="mentor-dashboard">

    <div class="mentor-container">


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if (session('success'))

            <div class="mentor-alert">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif


        {{-- =====================================================
             HERO
        ====================================================== --}}

        <section class="mentor-hero">

            <div class="mentor-hero-content">

                <div class="mentor-eyebrow">
                    <span></span>
                    Mentor Portal
                </div>


                <h1 class="mentor-hero-title">

                    Welcome back,
                    {{ \Illuminate\Support\Str::before($mentor->name, ' ') }}.

                    <br>

                    <strong>Make an impact.</strong>

                </h1>


                <p class="mentor-hero-description">

                    Guide your mentees, review resumes, conduct mock
                    interviews and share your expertise with the next
                    generation of professionals.

                </p>


                <div class="mentor-hero-actions">

                    <a
                        href="{{ $r('mentor.mentees.index') }}"
                        class="mentor-primary-btn"
                    >

                        <i class="fa-solid fa-users"></i>

                        View My Mentees

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>


                    <a
                        href="{{ $r('mentor.mock-interviews.index') }}"
                        class="mentor-secondary-btn"
                    >

                        <i class="fa-solid fa-calendar-check"></i>

                        Manage Sessions

                    </a>

                </div>

            </div>


            {{-- PROFESSIONAL HERO VISUAL --}}

            <div
                class="mentor-hero-visual"
                aria-hidden="true"
            >

                <div class="mentor-visual-glow"></div>

                <div class="mentor-visual-ring"></div>


                <div class="mentor-visual-tag">
                    <i class="fa-solid fa-star"></i>
                </div>


                <div class="mentor-floating-card one">

                    <div class="mentor-floating-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>

                    <div class="mentor-floating-text">

                        <small>Mentorship</small>

                        <strong>Guide &amp; support</strong>

                    </div>

                </div>


                <div class="mentor-floating-card two">

                    <div class="mentor-floating-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div class="mentor-floating-text">

                        <small>Career support</small>

                        <strong>Build future leaders</strong>

                    </div>

                </div>


                <div class="mentor-profile-card">

                    <div class="mentor-profile-top">

                        <div class="mentor-profile-avatar">
                            {{ $initials($mentor->name ?? null) }}
                        </div>

                        <div class="mentor-profile-name">

                            <strong>
                                {{ $mentor->name ?? 'Mentor' }}
                            </strong>

                            <span>
                                Professional Mentor
                            </span>

                        </div>

                    </div>


                    <div class="mentor-profile-status">

                        <i class="fa-solid fa-circle"></i>

                        Available for mentorship

                    </div>


                    <div class="mentor-profile-focus">

                        <div class="mentor-focus-item">

                            <i class="fa-solid fa-user-group"></i>

                            <span>
                                Mentee guidance
                            </span>

                        </div>


                        <div class="mentor-focus-item">

                            <i class="fa-solid fa-file-circle-check"></i>

                            <span>
                                Career review
                            </span>

                        </div>


                        <div class="mentor-focus-item">

                            <i class="fa-solid fa-comments"></i>

                            <span>
                                Expert advice
                            </span>

                        </div>


                        <div class="mentor-focus-item">

                            <i class="fa-solid fa-arrow-trend-up"></i>

                            <span>
                                Career growth
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             QUICK ACTIONS
        ====================================================== --}}

        <div class="mentor-section-heading">

            <div>

                <h2>
                    Quick actions
                </h2>

                <p>
                    Everything you need to guide, review and support your mentees.
                </p>

            </div>

        </div>


        <div class="mentor-actions-grid">


            {{-- MY MENTEES --}}

            <a
                href="{{ $quickActions[0]['url'] }}"
                class="mentor-action mentor-action-main"
            >

                <div class="action-content">

                    <div class="action-icon">

                        <i class="fa-solid fa-user-graduate"></i>

                    </div>


                    <h3>
                        My Mentees
                    </h3>


                    <p>

                        View your active mentees, respond to requests,
                        manage relationships and keep track of their progress.

                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-right"></i>

                </span>

            </a>


            {{-- RESUME REVIEWS --}}

            <a
                href="{{ $quickActions[1]['url'] }}"
                class="mentor-action mentor-action-small mentor-action-review"
            >

                <span class="action-icon action-orange">

                    <i class="fa-solid fa-file-lines"></i>

                </span>


                <div class="action-content">

                    <h3>
                        Resume Reviews
                    </h3>

                    <p>

                        {{ $counts['pending_reviews'] }}

                        {{
                            $counts['pending_reviews'] == 1
                                ? 'resume'
                                : 'resumes'
                        }}

                        waiting for review

                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </span>

            </a>


            {{-- WEBINARS --}}

            <a
                href="{{ $quickActions[2]['url'] }}"
                class="mentor-action mentor-action-small mentor-action-webinar"
            >

                <span class="action-icon action-purple">

                    <i class="fa-solid fa-video"></i>

                </span>


                <div class="action-content">

                    <h3>
                        Webinars
                    </h3>

                    <p>

                        {{ $counts['upcoming_webinars'] }}

                        upcoming

                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </span>

            </a>


            {{-- TRAININGS --}}

            <a
                href="{{ $quickActions[3]['url'] }}"
                class="mentor-action mentor-action-small mentor-action-training"
            >

                <span class="action-icon action-green">

                    <i class="fa-solid fa-chalkboard-user"></i>

                </span>


                <div class="action-content">

                    <h3>
                        Trainings
                    </h3>

                    <p>
                        Create learning programs
                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </span>

            </a>


            {{-- MOCK INTERVIEWS --}}

            <a
                href="{{ $quickActions[4]['url'] }}"
                class="mentor-action mentor-action-small mentor-action-interview"
            >

                <span class="action-icon action-red">

                    <i class="fa-solid fa-headset"></i>

                </span>


                <div class="action-content">

                    <h3>
                        Mock Interviews
                    </h3>

                    <p>

                        {{ $counts['pending_interviews'] }}

                        pending requests

                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </span>

            </a>


            {{-- ARTICLES --}}

            <a
                href="{{ $quickActions[5]['url'] }}"
                class="mentor-action mentor-action-small mentor-action-article"
            >

                <span class="action-icon action-gray">

                    <i class="fa-solid fa-newspaper"></i>

                </span>


                <div class="action-content">

                    <h3>
                        Articles
                    </h3>

                    <p>

                        {{ $counts['articles'] }}

                        published

                    </p>

                </div>


                <span class="action-arrow">

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </span>

            </a>

        </div>


        {{-- =====================================================
             MAIN CONTENT
        ====================================================== --}}

        <div class="mentor-content-grid">


            {{-- =================================================
                 LEFT
            ================================================== --}}

            <div class="mentor-left">


                {{-- UPCOMING MOCK INTERVIEWS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#F0EBFF;color:#7357E8;"
                            >

                                <i class="fa-solid fa-headset"></i>

                            </div>

                            <div>

                                <h3>

                                    Upcoming Mock Interviews

                                    <span class="mentor-count">

                                        {{ $counts['scheduled_interviews'] }}

                                    </span>

                                </h3>

                                <p>
                                    Your next interview sessions
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.mock-interviews.index') }}"
                            class="mentor-view-all"
                        >

                            View all

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="interview-feature">

                        @forelse ($upcomingInterviews as $mi)

                            @php
                                $when = Carbon::parse($mi->scheduled_at);
                            @endphp


                            <div class="interview-item">

                                <div class="interview-date">

                                    <strong>
                                        {{ $when->format('d') }}
                                    </strong>

                                    <span>
                                        {{ $when->format('M') }}
                                    </span>

                                </div>


                                <div class="interview-info">

                                    <p class="interview-name">

                                        {{ $mi->student->name ?? 'Student' }}

                                    </p>

                                    <p class="interview-meta">

                                        <i class="fa-regular fa-clock"></i>

                                        {{ $when->format('h:i A') }}

                                        &nbsp;·&nbsp;

                                        {{ $when->diffForHumans() }}

                                    </p>

                                </div>


                                <div class="interview-actions">

                                    @if (!empty($mi->meeting_link))

                                        <a
                                            href="{{ $mi->meeting_link }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="mentor-small-btn primary"
                                        >

                                            <i class="fa-solid fa-video"></i>

                                            Join

                                        </a>

                                    @endif


                                    <a
                                        href="{{ $r('mentor.mock-interviews.show', [$mi->id]) }}"
                                        class="mentor-small-btn"
                                    >

                                        Details

                                    </a>

                                </div>

                            </div>

                        @empty

                            <div class="mentor-empty">

                                <div class="mentor-empty-icon">

                                    <i class="fa-regular fa-calendar-check"></i>

                                </div>

                                <strong>
                                    No upcoming mock interviews
                                </strong>

                                <span>
                                    Scheduled interviews will appear here.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- PENDING RESUME REVIEWS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#FFF2DC;color:#E79A12;"
                            >

                                <i class="fa-solid fa-file-lines"></i>

                            </div>

                            <div>

                                <h3>

                                    Pending Resume Reviews

                                    <span class="mentor-count">

                                        {{ $counts['pending_reviews'] }}

                                    </span>

                                </h3>

                                <p>
                                    Resumes waiting for your feedback
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.resume-reviews.index') }}"
                            class="mentor-view-all"
                        >

                            View all

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="review-list">

                        @forelse ($pendingReviews as $rev)

                            @php

                                [
                                    $label,
                                    $statusClass
                                ] =
                                $reviewStatus[$rev->status]
                                ??
                                [
                                    ucfirst($rev->status),
                                    'status-pending'
                                ];

                            @endphp


                            <div class="review-item">

                                <div class="review-avatar">

                                    {{
                                        $initials(
                                            $rev->student->name
                                            ?? null
                                        )
                                    }}

                                </div>


                                <div class="review-main">

                                    <p class="review-name">

                                        {{ $rev->student->name ?? 'Student' }}

                                    </p>

                                    <p class="review-sub">

                                        Submitted

                                        {{
                                            optional(
                                                $rev->created_at
                                            )->diffForHumans()
                                        }}

                                    </p>

                                </div>


                                <span class="status-pill {{ $statusClass }}">

                                    {{ $label }}

                                </span>


                                <a
                                    href="{{ $r('mentor.resume-reviews.show', [$rev->id]) }}"
                                    class="mentor-small-btn primary"
                                >

                                    Review

                                </a>

                            </div>

                        @empty

                            <div class="mentor-empty">

                                <div class="mentor-empty-icon">

                                    <i class="fa-regular fa-circle-check"></i>

                                </div>

                                <strong>
                                    You're all caught up
                                </strong>

                                <span>
                                    No resumes are waiting for review.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- WEBINAR REGISTRATIONS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#F1ECFF;color:#7357E8;"
                            >

                                <i class="fa-solid fa-users"></i>

                            </div>

                            <div>

                                <h3>

                                    Webinar Registrations

                                    <span class="mentor-count">

                                        {{ $counts['registrations'] }}

                                    </span>

                                </h3>

                                <p>
                                    People registered for your webinars
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.webinars.index') }}"
                            class="mentor-view-all"
                        >

                            Manage

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    @if ($webinarRegistrations->isEmpty())

                        <div class="mentor-empty">

                            <div class="mentor-empty-icon">

                                <i class="fa-regular fa-user"></i>

                            </div>

                            <strong>
                                No registrations yet
                            </strong>

                            <span>
                                New webinar registrations will appear here.
                            </span>

                        </div>

                    @else

                        <div class="registration-table-wrap">

                            <table class="registration-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Applicant
                                        </th>

                                        <th>
                                            Webinar
                                        </th>

                                        <th>
                                            Registered
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach ($webinarRegistrations as $reg)

                                        @php

                                            $st =
                                                $reg->status
                                                ??
                                                'pending';

                                            $stClass =
                                                match ($st) {

                                                    'approved'
                                                        => 'status-assigned',

                                                    'rejected'
                                                        => 'status-pending',

                                                    default
                                                        => 'status-pending',

                                                };

                                        @endphp


                                        <tr>

                                            <td>

                                                <div class="registration-person">

                                                    <span class="tiny-avatar">

                                                        {{
                                                            $initials(
                                                                $reg->student->name
                                                                ?? null
                                                            )
                                                        }}

                                                    </span>

                                                    {{
                                                        $reg->student->name
                                                        ?? 'Student'
                                                    }}

                                                </div>

                                            </td>


                                            <td>

                                                {{
                                                    \Illuminate\Support\Str::limit(
                                                        $reg->webinar->title
                                                        ?? '-',
                                                        34
                                                    )
                                                }}

                                            </td>


                                            <td>

                                                <span style="color:#8994A7;">

                                                    {{
                                                        $reg->registered_at
                                                            ? Carbon::parse(
                                                                $reg->registered_at
                                                            )->diffForHumans()
                                                            : '-'
                                                    }}

                                                </span>

                                            </td>


                                            <td>

                                                <span
                                                    class="status-pill {{ $stClass }}"
                                                >

                                                    {{ ucfirst($st) }}

                                                </span>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </section>

            </div>


            {{-- =================================================
                 RIGHT
            ================================================== --}}

            <div class="mentor-right">


                {{-- MENTOR REQUESTS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#EAF2FF;color:#3376F2;"
                            >

                                <i class="fa-solid fa-user-plus"></i>

                            </div>

                            <div>

                                <h3>

                                    Mentor Requests

                                    <span class="mentor-count">

                                        {{ $counts['mentor_requests'] }}

                                    </span>

                                </h3>

                                <p>
                                    People waiting for your response
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.mentees.index') }}"
                            class="mentor-view-all"
                        >

                            View all

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="request-feature">

                        @if ($counts['mentor_requests'] > 0)

                            <div class="request-highlight">

                                <div class="request-highlight-icon">

                                    <i class="fa-solid fa-user-clock"></i>

                                </div>

                                <div>

                                    <strong>

                                        {{ $counts['mentor_requests'] }}

                                        new

                                        {{
                                            $counts['mentor_requests'] == 1
                                                ? 'mentorship request'
                                                : 'mentorship requests'
                                        }}

                                    </strong>

                                    <span>
                                        Review and respond to requests.
                                    </span>

                                </div>

                            </div>

                        @endif


                        @forelse ($mentorRequests as $req)

                            <div class="request-item">

                                <div class="request-avatar">

                                    {{
                                        $initials(
                                            $req->student->name
                                            ?? null
                                        )
                                    }}

                                </div>


                                <div class="request-info">

                                    <p class="request-name">

                                        {{
                                            $req->student->name
                                            ?? 'Student'
                                        }}

                                    </p>

                                    <p class="request-goal">

                                        {{
                                            $req->career_goal
                                            ?: 'No career goal shared'
                                        }}

                                    </p>

                                </div>


                                <a
                                    href="{{ $r('mentor.mentees.index') }}#requests"
                                    class="mentor-small-btn"
                                >

                                    Respond

                                </a>

                            </div>

                        @empty

                            <div class="mentor-empty">

                                <div class="mentor-empty-icon">

                                    <i class="fa-regular fa-envelope-open"></i>

                                </div>

                                <strong>
                                    No pending requests
                                </strong>

                                <span>
                                    New mentorship requests will appear here.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- UPCOMING MENTEE SESSIONS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#E8F8F0;color:#20A86D;"
                            >

                                <i class="fa-solid fa-calendar-days"></i>

                            </div>

                            <div>

                                <h3>

                                    Upcoming Mentee Sessions

                                    <span class="mentor-count">

                                        {{ $counts['upcoming_sessions'] }}

                                    </span>

                                </h3>

                                <p>
                                    Your upcoming mentoring sessions
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.mentees.index') }}"
                            class="mentor-view-all"
                        >

                            My mentees

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="session-list">

                        @forelse ($upcomingSessions as $s)

                            @php

                                $start =
                                    Carbon::parse(
                                        $s->starts_at
                                    );

                                $mentee =
                                    $s->mentorship->student
                                    ?? null;

                            @endphp


                            <div class="session-item">

                                <div class="session-date">

                                    <strong>
                                        {{ $start->format('d') }}
                                    </strong>

                                    <span>
                                        {{ $start->format('M') }}
                                    </span>

                                </div>


                                <div class="session-info">

                                    <p class="session-name">

                                        {{
                                            $mentee->name
                                            ?? 'Mentee'
                                        }}

                                    </p>

                                    <p class="session-meta">

                                        <i class="fa-regular fa-clock"></i>

                                        {{ $start->format('h:i A') }}

                                        &nbsp;·&nbsp;

                                        {{ $start->diffForHumans() }}

                                    </p>

                                </div>


                                @if ($s->mentorship)

                                    <a
                                        href="{{ $r('mentor.mentees.show', [$s->mentorship->id]) }}"
                                        class="mentor-small-btn"
                                    >

                                        Open

                                    </a>

                                @endif

                            </div>

                        @empty

                            <div class="mentor-empty">

                                <div class="mentor-empty-icon">

                                    <i class="fa-regular fa-calendar"></i>

                                </div>

                                <strong>
                                    No upcoming sessions
                                </strong>

                                <span>
                                    Your scheduled mentee sessions will appear here.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- UPCOMING WEBINARS --}}

                <section class="mentor-panel">

                    <div class="mentor-panel-head">

                        <div class="mentor-panel-title">

                            <div
                                class="mentor-panel-icon"
                                style="background:#F1ECFF;color:#7357E8;"
                            >

                                <i class="fa-solid fa-video"></i>

                            </div>

                            <div>

                                <h3>

                                    Upcoming Webinars

                                    <span class="mentor-count">

                                        {{ $counts['upcoming_webinars'] }}

                                    </span>

                                </h3>

                                <p>
                                    Your upcoming learning events
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ $r('mentor.webinars.index') }}"
                            class="mentor-view-all"
                        >

                            View all

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                    @forelse ($upcomingWebinars as $w)

                        @php

                            $cap =
                                (int) (
                                    $w->capacity
                                    ?? 0
                                );

                            $pct =
                                $cap > 0
                                    ? min(
                                        100,
                                        round(
                                            (
                                                $w->registrations_count
                                                / $cap
                                            ) * 100
                                        )
                                    )
                                    : 0;

                        @endphp


                        <div class="webinar-item">

                            <div class="webinar-top">

                                <div class="webinar-title">

                                    <strong>

                                        {{ $w->title }}

                                    </strong>


                                    <span>

                                        {{
                                            Carbon::parse(
                                                $w->scheduled_date
                                            )->format('d M Y')
                                        }}

                                        @if ($w->scheduled_time)

                                            &nbsp;·&nbsp;

                                            {{
                                                Carbon::parse(
                                                    $w->scheduled_time
                                                )->format('h:i A')
                                            }}

                                        @endif

                                    </span>

                                </div>


                                <a
                                    href="{{ $r('mentor.webinars.registrations', [$w->id]) }}"
                                    class="registration-count"
                                >

                                    <i class="fa-solid fa-users"></i>

                                    {{ $w->registrations_count }}

                                    @if ($cap)

                                        /{{ $cap }}

                                    @endif

                                </a>

                            </div>


                            @if ($cap)

                                <div class="registration-progress">

                                    <span
                                        style="width: {{ $pct }}%;"
                                    ></span>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="mentor-empty">

                            <div class="mentor-empty-icon">

                                <i class="fa-solid fa-video-slash"></i>

                            </div>

                            <strong>
                                No upcoming webinars
                            </strong>

                            <span>
                                Your next webinar will appear here.
                            </span>

                        </div>

                    @endforelse

                </section>

            </div>

        </div>

    </div>

</div>

@endsection