<!-- Tech Leaders Network Site Footer -->

<footer class="tln-footer">
    <div class="tln-footer__container">

        <div class="tln-footer__inner">

            <!-- Brand -->
            <div class="tln-footer__brand">

                <div class="tln-footer__logo">
                    <span class="tln-footer__name">Tech Leaders Network</span>
                </div>

                <p>
                    One platform connecting students, employees, employers,
                    investors, freelancers and mentors.
                </p>

                <div class="tln-footer__social">

                    <a href="#" aria-label="Facebook" title="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 9h3V6h-3c-1.7 0-3 1.3-3 3v2H9v3h2v6h3v-6h2.4l.6-3H14V9.5c0-.3.2-.5.5-.5H14V9Z"/></svg>
                    </a>

                    <a href="#" aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                    </a>

                    <a href="#" aria-label="LinkedIn" title="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.9 3.9 6 2.5 6S0 4.9 0 3.5 1.1 1 2.5 1s2.48 1.1 2.48 2.5ZM.5 8h4V23h-4V8Zm7 0h3.8v2.05h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V23h-4v-6.9c0-1.65-.03-3.77-2.3-3.77-2.3 0-2.65 1.8-2.65 3.65V23h-4V8Z"/></svg>
                    </a>

                </div>

            </div>


            <!-- Link columns -->
            <div class="tln-footer__cols">

                <nav class="tln-footer__col" aria-label="Company">
                    <h4>Company</h4>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('membership') }}">Membership</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </nav>

                <nav class="tln-footer__col" aria-label="Support">
                    <h4>Support</h4>
                    <a href="{{ route('contact') }}">Help</a>
                    <a href="{{ route('FAQs') }}">FAQ</a>
                    <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                    <a href="{{ route('cookie.policy') }}">Cookie Policy</a>
                    <a href="{{ route('terms.conditions') }}">Terms &amp; Conditions</a>
                </nav>

                <nav class="tln-footer__col" aria-label="Portals">
                    <h4>Portals</h4>
                    <a href="{{ route('membership') }}">Student</a>
                    <a href="{{ route('membership') }}">Employer</a>
                    <a href="{{ route('membership') }}">Freelancer</a>
                    <a href="{{ route('membership') }}">Mentor</a>
                    <a href="{{ route('membership') }}">Employee</a>
                    <a href="{{ route('membership') }}">Investor</a>
                </nav>

            </div>

        </div>

        <div class="tln-footer__bottom">
            © {{ date('Y') }} Tech Leaders Network. All Rights Reserved.
        </div>

    </div>
</footer>


<style>

/* =========================================================
   TECH LEADERS NETWORK - FOOTER
========================================================= */

.tln-footer {
    --f-bg: #0b1f4d;
    --f-bg-deep: #081638;
    --f-brand: #3364d7;
    --f-text: rgba(255, 255, 255, .72);
    --f-heading: #ffffff;
    --f-line: rgba(255, 255, 255, .12);

    position: relative;
    display: block;
    float: none;
    width: 100%;
    height: auto;
    min-height: 0;
    margin: 0;
    padding: 36px 0 0;
    background: linear-gradient(180deg, var(--f-bg) 0%, var(--f-bg-deep) 100%);
    color: var(--f-text);
    font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
}

/* Blue accent line along the top edge */
.tln-footer::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2f57c9, #5b8cff, #2f57c9);
}

.tln-footer *,
.tln-footer *::before,
.tln-footer *::after {
    box-sizing: border-box;
}

.tln-footer .tln-footer__container {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 32px;
}


/* =========================================================
   LAYOUT
========================================================= */

.tln-footer__inner {
    display: grid;
    grid-template-columns: minmax(260px, 1.1fr) 2fr;
    gap: 40px;
    padding-bottom: 24px;
}


/* =========================================================
   BRAND
========================================================= */

.tln-footer__brand .tln-footer__logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: #fff;
}

.tln-footer__brand .tln-footer__mark {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--f-brand);
    color: #fff;
    box-shadow: 0 6px 18px rgba(51, 100, 215, .45);
}

.tln-footer__brand .tln-footer__name {
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: -.2px;
}

.tln-footer__brand p {
    max-width: 340px;
    margin: 10px 0 14px;
    font-size: .84rem;
    line-height: 1.55;
    color: var(--f-text);
}


/* Social icons */

.tln-footer__social {
    display: flex;
    gap: 10px;
}

.tln-footer__social a {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, .08);
    border: 1px solid var(--f-line);
    color: #fff;
    transition: background .2s ease, transform .2s ease, border-color .2s ease;
}

.tln-footer__social a svg {
    width: 15px;
    height: 15px;
}

.tln-footer__social a:hover {
    background: var(--f-brand);
    border-color: var(--f-brand);
    transform: translateY(-2px);
}


/* =========================================================
   LINK COLUMNS
========================================================= */

.tln-footer__cols {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.tln-footer__col {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0;
}

.tln-footer__col h4 {
    margin: 0 0 8px;
    padding-bottom: 8px;
    width: 100%;
    border-bottom: 1px solid var(--f-line);
    font-size: .92rem;
    font-weight: 700;
    color: var(--f-heading);
}

.tln-footer__col a {
    position: relative;
    display: inline-block;
    padding: 3px 0;
    color: var(--f-text);
    font-size: .84rem;
    text-decoration: none;
    transition: color .2s ease, transform .2s ease;
}

.tln-footer__col a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 1px;
    width: 0;
    height: 1.5px;
    background: #7aa2ff;
    transition: width .25s ease;
}

.tln-footer__col a:hover {
    color: #fff;
    transform: translateX(3px);
}

.tln-footer__col a:hover::after {
    width: 100%;
}

.tln-footer__col a:focus-visible,
.tln-footer__social a:focus-visible {
    outline: 2px solid #7aa2ff;
    outline-offset: 3px;
    border-radius: 4px;
}


/* =========================================================
   BOTTOM BAR
========================================================= */

.tln-footer__bottom {
    padding: 12px 0;
    border-top: 1px solid var(--f-line);
    text-align: center;
    font-size: .78rem;
    color: rgba(255, 255, 255, .6);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .tln-footer__inner {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .tln-footer__brand p {
        max-width: 480px;
    }

}

@media (max-width: 640px) {

    .tln-footer {
        padding-top: 28px;
    }

    .tln-footer .tln-footer__container {
        padding: 0 20px;
    }

    .tln-footer__cols {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px 16px;
    }

}

@media (max-width: 400px) {

    .tln-footer__cols {
        grid-template-columns: 1fr;
    }

    .tln-footer__bottom {
        font-size: .8rem;
    }

}

@media (prefers-reduced-motion: reduce) {

    .tln-footer * {
        transition: none !important;
    }

}

</style>