@extends('layouts.app')

@section('title', 'Privacy Policy | Tech Leaders Network')

@section('content')

<style>
/* ==================================================
   TECH LEADERS NETWORK — PRIVACY POLICY
================================================== */

:root {
    --legal-ink: #181433;
    --legal-muted: #5c5a78;
    --legal-border: #dcdaec;
    --legal-bg: #e7e6f2;
    --legal-navy: #1E1B3A;
    --legal-gold: #E3A028;
}

body {
    background: var(--legal-bg);
}

.legal-hero {
    position: relative;
    background: linear-gradient(
        120deg,
        rgba(30, 27, 58, .93),
        rgba(22, 20, 50, .88)
    );
    padding: 72px 0 60px;
    text-align: center;
    color: #fff;
    overflow: hidden;
}

.legal-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 60px;
    background: linear-gradient(
        to bottom,
        transparent,
        var(--legal-bg)
    );
    pointer-events: none;
}

.legal-hero .eyebrow {
    display: inline-block;
    letter-spacing: .14em;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: 700;
    color: var(--legal-gold);
    background: rgba(255, 255, 255, .06);
    border: 1px solid rgba(255, 255, 255, .25);
    padding: 6px 16px;
    border-radius: 999px;
    margin-bottom: 18px;
}

.legal-hero h1 {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 10px;
    letter-spacing: -.02em;
    color: #fff;
}

.legal-hero p.updated {
    font-size: 13.5px;
    color: #d7d5e8;
    margin: 0;
}

.legal-section {
    padding: 0 0 90px;
    margin-top: -40px;
    position: relative;
    z-index: 2;
}

.legal-card {
    background: #fff;
    border: 1px solid var(--legal-border);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(20, 17, 48, .08);
    padding: 2.75rem 2.5rem;
    max-width: 880px;
    margin: 0 auto;
}

.legal-card h2 {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--legal-ink);
    margin: 2rem 0 .85rem;
    display: flex;
    align-items: center;
    gap: .6rem;
}

.legal-card h2:first-child {
    margin-top: 0;
}

.legal-card h2 .num {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: rgba(227, 160, 40, .14);
    color: var(--legal-gold);
    font-size: .85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.legal-card p {
    color: var(--legal-muted);
    font-size: .94rem;
    line-height: 1.8;
    margin-bottom: .9rem;
}

.legal-card ul {
    color: var(--legal-muted);
    font-size: .94rem;
    line-height: 1.8;
    padding-left: 1.25rem;
    margin-bottom: .9rem;
}

.legal-card ul li {
    margin-bottom: .4rem;
}

.legal-card a {
    color: var(--legal-navy);
    font-weight: 600;
    text-decoration: underline;
}

.legal-toc {
    background: #f6f5fb;
    border: 1px solid var(--legal-border);
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 2rem;
}

.legal-toc h6 {
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--legal-muted);
    margin-bottom: .75rem;
}

.legal-toc ol {
    columns: 2;
    -webkit-columns: 2;
    padding-left: 1.1rem;
    margin: 0;
    font-size: .86rem;
}

.legal-toc ol li {
    margin-bottom: .4rem;
    break-inside: avoid;
}

.legal-toc a {
    color: var(--legal-ink);
    text-decoration: none;
    font-weight: 600;
}

.legal-toc a:hover {
    color: var(--legal-navy);
    text-decoration: underline;
}

@media (max-width: 767px) {
    .legal-hero {
        padding: 60px 15px 55px;
    }

    .legal-hero h1 {
        font-size: 28px;
    }

    .legal-section {
        padding-bottom: 50px;
    }

    .legal-card {
        padding: 1.75rem 1.25rem;
        border-radius: 15px;
    }

    .legal-toc {
        padding: 1rem;
    }

    .legal-toc ol {
        columns: 1;
        -webkit-columns: 1;
    }

    .legal-card h2 {
        font-size: 1.08rem;
    }

    .legal-card p,
    .legal-card ul {
        font-size: .9rem;
    }
}
</style>

{{-- PRIVACY POLICY HERO --}}
<section class="legal-hero">
    <div class="container">
        <h1>Privacy Policy</h1>
        <p class="updated">
            Last updated: {{ now()->format('F j, Y') }}
        </p>
    </div>
</section>

{{-- PRIVACY POLICY CONTENT --}}
<section class="legal-section">
    <div class="container">

        <div class="legal-card">

            {{-- TABLE OF CONTENTS --}}
            <div class="legal-toc">
                <h6>On This Page</h6>

                <ol>
                    <li><a href="#info-we-collect">Information We Collect</a></li>
                    <li><a href="#how-we-use">How We Use Your Information</a></li>
                    <li><a href="#verification">Profile &amp; Listing Verification</a></li>
                    <li><a href="#sharing">How We Share Information</a></li>
                    <li><a href="#security">Data Security</a></li>
                    <li><a href="#retention">Data Retention</a></li>
                    <li><a href="#your-rights">Your Rights &amp; Choices</a></li>
                    <li><a href="#cookies">Cookies</a></li>
                    <li><a href="#children">Children's Privacy</a></li>
                    <li><a href="#changes">Changes to This Policy</a></li>
                    <li><a href="#contact-us">Contact Us</a></li>
                </ol>
            </div>

            {{-- INTRODUCTION --}}
            <p>
                Tech Leaders Network ("Tech Leaders Network,"
                "we," "us," or "our") operates a professional members
                network platform designed to connect members,
                students, employees, employers, freelancers, investors,
                and mentors. This Privacy Policy explains what
                information we collect, how we use it, and the choices
                available to you. By registering for or using
                Tech Leaders Network, you agree to the practices
                described in this policy.
            </p>

            {{-- 1. INFORMATION WE COLLECT --}}
            <h2 id="info-we-collect">
                <span class="num">1</span>
                Information We Collect
            </h2>

            <p>
                We collect information you provide directly,
                information generated through your use of the platform,
                and information needed to verify accounts and listings.
            </p>

            <ul>
                <li>
                    <strong>Account information:</strong>
                    Name, email address, phone number, password, and
                    the role you register under, such as Student,
                    Employee, Employer, Freelancer, Investor, or Mentor.
                </li>

                <li>
                    <strong>Verification documents:</strong>
                    Identity proof, company details, resumes, portfolios,
                    or pitch materials submitted for administrative review.
                </li>

                <li>
                    <strong>Profile content:</strong>
                    Profile photos, biographies, skills, job listings,
                    project bids, startup pitches, and messages sent
                    through the platform.
                </li>

                <li>
                    <strong>Usage data:</strong>
                    Pages visited, features used, device and browser
                    information, and approximate location derived
                    from your IP address.
                </li>

                <li>
                    <strong>Payment information:</strong>
                    Where freelance payouts or other payment services
                    are supported, payment information may be processed
                    through relevant payment partners. Full card details
                    are not stored on our servers where processing is
                    handled by those partners.
                </li>
            </ul>

            {{-- 2. HOW WE USE INFORMATION --}}
            <h2 id="how-we-use">
                <span class="num">2</span>
                How We Use Your Information
            </h2>

            <p>
                We use collected information to operate, maintain,
                secure, and improve the Tech Leaders Network
                platform.
            </p>

            <ul>
                <li>
                    To create, verify, and maintain your account
                    and role-based dashboard.
                </li>

                <li>
                    To review and approve job posts, pitches, bids,
                    and registrations before they become publicly
                    available on the platform.
                </li>

                <li>
                    To connect members, students, freelancers,
                    mentors, employers, and investors with relevant
                    professional opportunities.
                </li>

                <li>
                    To process supported freelance payouts and
                    monitor suspicious or fraudulent activity.
                </li>

                <li>
                    To send account-related, verification,
                    transactional, and important service notifications
                    by email or WhatsApp where applicable.
                </li>

                <li>
                    To improve platform features, protect member
                    accounts, troubleshoot issues, and enhance
                    the overall user experience.
                </li>
            </ul>

            {{-- 3. PROFILE AND LISTING VERIFICATION --}}
            <h2 id="verification">
                <span class="num">3</span>
                Profile &amp; Listing Verification
            </h2>

            <p>
                Registrations, job posts, freelance bids, and investment
                pitches may be reviewed by the Tech Leaders Network
                administration team before they become visible to
                other members.
            </p>

            <p>
                Documents submitted for verification are intended
                to be accessible only to authorized administrators
                and personnel who need them for verification or
                platform operations. Such documents should not be
                displayed publicly on member profiles.
            </p>

            {{-- 4. INFORMATION SHARING --}}
            <h2 id="sharing">
                <span class="num">4</span>
                How We Share Information
            </h2>

            <p>
                Tech Leaders Network does not sell your personal
                information. We may share information in the following
                circumstances:
            </p>

            <ul>
                <li>
                    <strong>With other members:</strong>
                    Profile information you choose to make visible,
                    such as your name, professional role, skills,
                    and listings, may be accessible to other members
                    according to the platform's visibility settings.
                </li>

                <li>
                    <strong>With service providers:</strong>
                    Information may be shared with hosting providers,
                    payment processors, email delivery services,
                    and WhatsApp messaging providers when necessary
                    to deliver platform services.
                </li>

                <li>
                    <strong>For legal reasons:</strong>
                    Information may be disclosed when required by
                    applicable law, regulation, valid legal process,
                    or when reasonably necessary to protect the rights
                    and safety of members and the platform.
                </li>

                <li>
                    <strong>Startup pitch information:</strong>
                    Confidential startup materials may be shared
                    with verified investors only where access has
                    been requested and approved through the platform.
                </li>
            </ul>

            {{-- 5. DATA SECURITY --}}
            <h2 id="security">
                <span class="num">5</span>
                Data Security
            </h2>

            <p>
                Tech Leaders Network takes reasonable measures
                to protect personal information through appropriate
                technical and organizational safeguards, access
                controls, and security reviews.
            </p>

            <p>
                Access to sensitive member information should be
                limited to authorized personnel. Where applicable,
                payment services are handled through designated
                payment providers. However, no method of electronic
                transmission or data storage is completely secure.
                We encourage members to use strong, unique passwords
                and to keep their login credentials confidential.
            </p>

            {{-- 6. DATA RETENTION --}}
            <h2 id="retention">
                <span class="num">6</span>
                Data Retention
            </h2>

            <p>
                We retain account and verification information for
                as long as necessary to provide our services, maintain
                membership records, meet applicable legal obligations,
                resolve disputes, and enforce our agreements.
            </p>

            <p>
                You may request deletion of your account and associated
                personal information, subject to applicable legal,
                regulatory, security, and record-retention requirements.
            </p>

            {{-- 7. MEMBER RIGHTS --}}
            <h2 id="your-rights">
                <span class="num">7</span>
                Your Rights &amp; Choices
            </h2>

            <p>
                Subject to applicable law and the services available
                on the platform, you may have the following choices:
            </p>

            <ul>
                <li>
                    Access, correct, or update your profile information
                    through your account dashboard.
                </li>

                <li>
                    Request a copy of the personal information
                    held about you.
                </li>

                <li>
                    Request deletion of your account and associated
                    personal information, subject to legal
                    retention requirements.
                </li>

                <li>
                    Opt out of non-essential email or WhatsApp
                    communications where an opt-out option is available.
                </li>

                <li>
                    Contact Tech Leaders Network if you have questions
                    about the handling of your personal information.
                </li>
            </ul>

            {{-- 8. COOKIES --}}
            <h2 id="cookies">
                <span class="num">8</span>
                Cookies
            </h2>

            <p>
                The platform may use cookies and similar technologies
                to maintain login sessions, remember preferences,
                improve functionality, and understand how the website
                is used. You can manage cookies through your browser
                settings, although disabling certain cookies may
                affect website functionality.
            </p>

            {{-- 9. CHILDREN'S PRIVACY --}}
            <h2 id="children">
                <span class="num">9</span>
                Children's Privacy
            </h2>

            <p>
                Tech Leaders Network is intended for users who
                meet the minimum age requirements applicable to
                the services they use. Where a minimum age of 16
                is permitted by applicable law, users must still
                satisfy any additional legal requirements that apply
                to them.
            </p>

            <p>
                We do not knowingly collect personal information
                from children in circumstances where such collection
                is prohibited. If you believe that a child has
                provided personal information inappropriately,
                please contact us so that the matter can be reviewed.
            </p>

            {{-- 10. POLICY CHANGES --}}
            <h2 id="changes">
                <span class="num">10</span>
                Changes to This Policy
            </h2>

            <p>
                Tech Leaders Network may update this Privacy
                Policy from time to time to reflect changes in
                platform operations, services, or applicable
                legal requirements.
            </p>

            <p>
                Updated versions will be published on this page
                with a revised update date. Where required by
                applicable law, we will provide notice of material
                changes before they take effect. Please review
                this page periodically to remain informed about
                our privacy practices.
            </p>

            {{-- 11. CONTACT --}}
            <h2 id="contact-us">
                <span class="num">11</span>
                Contact Us
            </h2>

            <p>
                If you have questions about this Privacy Policy
                or how your personal information is handled,
                please contact Tech Leaders Network using
                the official contact details provided on our website.
            </p>

            <p>
                You can also visit our
                <a href="{{ route('contact') }}">Contact Us page</a>
                to reach Tech Leaders Network.
            </p>

        </div>
    </div>
</section>

@endsection
