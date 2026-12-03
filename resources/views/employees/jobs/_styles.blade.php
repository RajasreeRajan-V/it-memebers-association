{{--
    Page styles for the employee jobs pages.

    IMPORTANT: Tailwind (CDN) and tailwind.config now live ONCE in layouts/app.blade.php.
    Do NOT load the Tailwind script or define tailwind.config here again — loading it twice
    was what made brand/ink/mint colours and shadow-card appear late (the "style glitch").
--}}
<style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    .job-card { transition: transform .15s ease, box-shadow .15s ease; }
    .job-card:hover { transform: translateY(-2px); }

    @media (prefers-reduced-motion: reduce) {
        .job-card { transition: none; }
        .job-card:hover { transform: none; }
    }
</style>