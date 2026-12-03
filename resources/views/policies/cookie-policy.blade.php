@extends('layouts.app')

@section('title', 'Cookie Policy | Tech Leaders Network')

@section('content')

<style>
/* ==================================================
   TECH LEADERS NETWORK — COOKIE POLICY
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

/* COOKIE TABLE */

.cookie-table {
    width: 100%;
    border-collapse: collapse;
    margin: .5rem 0 1.5rem;
    font-size: .86rem;
}

.cookie-table th {
    text-align: left;
    background: #f6f5fb;
    color: var(--legal-ink);
    font-weight: 800;
    padding: .65rem .85rem;
    border-bottom: 1px solid var(--legal-border);
}

.cookie-table td {
    padding: .65rem .85rem;
    border-bottom: 1px solid var(--legal-border);
    color: var(--legal-muted);
    vertical-align: top;
}

.cookie-table tr:last-child td {
    border-bottom: none;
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

    .cookie-table {
        display: block;
        overflow-x: auto;
        white-space: normal;
    }

    .cookie-table th,
    .cookie-table td {
        min-width: 120px;
        padding: .65rem;
    }
}
</style>

{{-- COOKIE POLICY HERO --}}
<section class="legal-hero">
    <div class="container">
        <h1>Cookie Policy</h1>

        <p class="updated">
            Last updated: {{ now()->format('F j, Y') }}
        </p>
    </div>
</section>

{{-- COOKIE POLICY CONTENT --}}
<section class="legal-section">
    <div class="container">

        <div class="legal-card">

            {{-- TABLE OF CONTENTS --}}
            <div class="legal-toc">
                <h6>On This Page</h6>

                <ol>
                    <li>
                        <a href="#what-are-cookies">
                            What Are Cookies
                        </a>
                    </li>

                    <li>
                        <a href="#how-we-use">
                            How We Use Cookies
                        </a>
                    </li>

                    <li>
                        <a href="#types">
                            Types of Cookies We Use
                        </a>
                    </li>

                    <li>
                        <a href="#third-party">
                            Third-Party Cookies
                        </a>
                    </li>

                    <li>
                        <a href="#managing">
                            Managing Your Cookie Preferences
                        </a>
                    </li>

                    <li>
                        <a href="#changes">
                            Changes to This Policy
                        </a>
                    </li>

                    <li>
                        <a href="#contact-us">
                            Contact Us
                        </a>
                    </li>
                </ol>
            </div>

            {{-- INTRODUCTION --}}
            <p>
                This Cookie Policy explains how Tech Leaders Network
                ("Tech Leaders Network," "we," "us," or "our") uses
                cookies and similar technologies when you visit our
                website and Tech Leaders Network platform. It also
                explains how you can manage your cookie preferences.
            </p>

            {{-- 1. WHAT ARE COOKIES --}}
            <h2 id="what-are-cookies">
                <span class="num">1</span>
                What Are Cookies
            </h2>

            <p>
                Cookies are small text files stored on your device
                when you visit a website. They help websites remember
                certain actions and preferences, maintain login
                sessions, and improve functionality when you return
                or navigate between pages.
            </p>

            {{-- 2. HOW WE USE COOKIES --}}
            <h2 id="how-we-use">
                <span class="num">2</span>
                How We Use Cookies
            </h2>

            <p>
                Tech Leaders Network may use cookies and similar
                technologies for the following purposes, depending
                on the features enabled on our website:
            </p>

            <ul>
                <li>
                    <strong>Login and authentication:</strong>
                    To maintain secure login sessions for members
                    and authorized administrators.
                </li>

                <li>
                    <strong>Member preferences:</strong>
                    To remember supported settings, preferences,
                    and dismissed notices.
                </li>

                <li>
                    <strong>Website functionality:</strong>
                    To help website pages, forms, and member
                    features work correctly.
                </li>

                <li>
                    <strong>Performance and analytics:</strong>
                    Where analytics tools are enabled, to understand
                    website usage and identify opportunities to
                    improve performance.
                </li>

                <li>
                    <strong>Security:</strong>
                    To help maintain sessions, detect suspicious
                    activity, and protect member accounts.
                </li>
            </ul>

            {{-- 3. TYPES OF COOKIES --}}
            <h2 id="types">
                <span class="num">3</span>
                Types of Cookies We Use
            </h2>

            <p>
                The following table describes cookie categories that
                may be relevant to our website. Actual cookies and
                their retention periods depend on the services and
                features configured on the platform.
            </p>

            <table class="cookie-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Purpose</th>
                        <th>Duration</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            <strong>Essential</strong>
                        </td>

                        <td>
                            Supports login sessions, security,
                            session management, and core website
                            functionality.
                        </td>

                        <td>
                            Session or as required by the
                            relevant cookie.
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Preference</strong>
                        </td>

                        <td>
                            Remembers supported user preferences
                            and website settings.
                        </td>

                        <td>
                            Depends on the cookie configuration.
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Analytics</strong>
                        </td>

                        <td>
                            Where analytics services are enabled,
                            helps measure website usage and
                            understand general visitor activity.
                        </td>

                        <td>
                            Depends on the analytics provider
                            and configuration.
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Security</strong>
                        </td>

                        <td>
                            Helps maintain secure sessions and
                            support the detection and prevention
                            of suspicious activity.
                        </td>

                        <td>
                            Session or as required by the
                            relevant service.
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- 4. THIRD-PARTY COOKIES --}}
            <h2 id="third-party">
                <span class="num">4</span>
                Third-Party Cookies
            </h2>

            <p>
                Certain features of Tech Leaders Network may
                use third-party services, such as analytics tools,
                payment providers, embedded content, or content
                delivery services. If these services are enabled,
                they may place cookies or use similar technologies
                according to their own privacy policies.
            </p>

            <p>
                We do not directly control cookies placed by
                third-party services. We encourage you to review
                the relevant providers' privacy and cookie policies
                for further information.
            </p>

            {{-- 5. MANAGING COOKIE PREFERENCES --}}
            <h2 id="managing">
                <span class="num">5</span>
                Managing Your Cookie Preferences
            </h2>

            <p>
                Most web browsers allow you to view, block, or
                delete cookies through their privacy or security
                settings. The available controls vary depending
                on your browser and device.
            </p>

            <ul>
                <li>
                    You can delete cookies already stored on
                    your device through your browser settings.
                </li>

                <li>
                    You can configure your browser to block
                    certain or all cookies.
                </li>

                <li>
                    You can review the privacy settings available
                    in your browser to manage website data.
                </li>
            </ul>

            <p>
                Please note that blocking essential cookies may
                prevent some features of the Tech Leaders Network
                website from working correctly, including member
                login and session-related functionality.
            </p>

            <p>
                Where required by applicable law, non-essential
                cookies should only be enabled in accordance with
                the applicable consent requirements.
            </p>

            {{-- 6. CHANGES TO THIS POLICY --}}
            <h2 id="changes">
                <span class="num">6</span>
                Changes to This Policy
            </h2>

            <p>
                Tech Leaders Network may update this Cookie
                Policy from time to time to reflect changes in
                website functionality, cookie usage, third-party
                services, or applicable legal requirements.
            </p>

            <p>
                Any updated policy will be published on this page
                with a revised update date. We encourage you to
                review this page periodically to stay informed
                about how cookies are used on our website.
            </p>

            {{-- 7. CONTACT US --}}
            <h2 id="contact-us">
                <span class="num">7</span>
                Contact Us
            </h2>

            <p>
                If you have questions about this Cookie Policy
                or the use of cookies on the Tech Leaders Network
                website, please contact us through our official
                contact page.
            </p>

            <p>
                <a href="{{ route('contact') }}">
                    Contact Tech Leaders Network
                </a>
            </p>

        </div>
    </div>
</section>

@endsection
