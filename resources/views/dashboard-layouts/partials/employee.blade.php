@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Route as R;
    use Illuminate\Support\Str;

    $go = fn ($name, $params = []) =>
        R::has($name) ? route($name, $params) : '#';

    $initials = fn ($t) =>
        Str::upper(
            Str::substr(
                preg_replace('/[^A-Za-z]/', '', (string) $t) ?: 'E',
                0,
                2
            )
        );

    $tone = fn ($t) => 'av-' . (abs(crc32((string) $t)) % 5);
@endphp

@section('content')

<!-- =========================================================
     EMPLOYEE HOME / CAREER DASHBOARD
========================================================= -->

<div class="tl-employee-home">

    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="tl-career-hero">

        <div class="container tl-hero-container">

            <!-- LEFT -->
            <div class="tl-hero-content">

                <h1 class="tl-hero-title">
                    Empowering Your Career,
                    <span>Building a Better Tomorrow</span>
                </h1>

                <p class="tl-hero-description">
                    Explore opportunities, enhance your skills, and grow your
                    professional journey with Tech Leaders Network.
                </p>

                <div class="tl-hero-buttons">

                    <a href="{{ $go('employee.jobs.index') }}"
                       class="tl-primary-btn">
                        Explore Opportunities
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="{{ $go('profile') }}"
                       class="tl-outline-btn">
                        Complete Your Profile
                    </a>

                </div>

                <!-- STATS -->
                <div class="tl-hero-stats">

                    <div class="tl-stat">
                        <div class="tl-stat-icon tl-green">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <strong>{{ $applicationsCount }}</strong>
                        <span>Applications</span>
                    </div>

                    <div class="tl-stat">
                        <div class="tl-stat-icon tl-blue">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <strong>{{ $interviewsCount }}</strong>
                        <span>Interviews</span>
                    </div>

                    <div class="tl-stat">
                        <div class="tl-stat-icon tl-purple">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <strong>{{ $hiredCount }}</strong>
                        <span>Hired</span>
                    </div>

                    <div class="tl-stat">
                        <div class="tl-stat-icon tl-orange">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <strong>{{ $proposalsCount }}</strong>
                        <span>Proposals</span>
                    </div>

                </div>

            </div>


            <!-- RIGHT -->
            <div class="tl-hero-visual">

                <span class="tl-circle tl-circle-one"></span>
                <span class="tl-circle tl-circle-two"></span>
                <span class="tl-circle tl-circle-three"></span>
                <span class="tl-circle tl-circle-four"></span>

                <div class="tl-main-photo">
                    <img
                        src="{{ asset('assets/img/hhhoh.webp') }}"
                        alt="Professional working on laptop"
                    >
                </div>

                <!-- PREMIUM -->
                <div class="tl-floating-card tl-premium-card">
                    <div class="tl-floating-icon tl-icon-yellow">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div>
                        <strong>Premium Member</strong>
                        <span>
                            {{ $user->premium_until
                                ? 'Valid till ' . \Illuminate\Support\Carbon::parse($user->premium_until)->format('d M, Y')
                                : 'Not subscribed'
                            }}
                        </span>
                    </div>
                </div>

                <!-- PROFILE -->
                <div class="tl-floating-card tl-profile-card">
                    <div class="tl-floating-icon tl-icon-blue">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="tl-floating-content">
                        <strong>Profile Completion</strong>
                        <span>{{ $profileCompletion }}% Complete</span>
                        <div class="tl-progress">
                            <span style="width: {{ $profileCompletion }}%"></span>
                        </div>
                    </div>
                </div>

                <!-- INTERVIEW -->
                <div class="tl-floating-card tl-interview-card">
                    <div class="tl-floating-icon tl-icon-blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <strong>Next Interview</strong>
                        <span>
                            {{ $nextInterviewLabel ?? 'None scheduled' }}
                        </span>
                    </div>
                </div>

                <!-- MEMBERSHIP -->
                <div class="tl-floating-card tl-membership-card">
                    <div class="tl-floating-icon tl-icon-green">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <strong>Membership</strong>
                        <span class="tl-green-text">
                            {{ $user->membership_status ?? 'Active' }}
                        </span>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         QUICK ACTIONS
    ====================================================== -->

    <section class="tl-section">

        <div class="container">

            <div class="tl-section-heading">
                <h2>Quick actions</h2>
            </div>

            <div class="tl-quick-grid">

                <a href="{{ $go('employee.jobs.index') }}"
                   class="tl-quick-card tl-quick-green">
                    <div class="tl-quick-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <strong>Jobs</strong>
                    <span>{{ $applicationsCount }} applied</span>
                    <div class="tl-small-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

               <a href="{{ $go('employee.webinars') }}"
   class="tl-quick-card tl-quick-blue">
                    <div class="tl-quick-icon">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <strong>Webinars</strong>
                    <span>{{ $webinarsCount }} upcoming</span>
                    <div class="tl-small-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ $go('employee.trainings.index') }}"
                   class="tl-quick-card tl-quick-red">
                    <div class="tl-quick-icon">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <strong>Training</strong>
                    <span>{{ $trainingsCount }} available</span>
                    <div class="tl-small-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ $go('employee.articles.index') }}"
                   class="tl-quick-card tl-quick-purple">
                    <div class="tl-quick-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <strong>Articles</strong>
                    <span>Read &amp; write</span>
                    <div class="tl-small-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ $go('employee.legal-help.index') }}"
                   class="tl-quick-card tl-quick-yellow">
                    <div class="tl-quick-icon">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <strong>Legal help</strong>
                    <span>Get support</span>
                    <div class="tl-small-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

            </div>

        </div>

    </section>


    <!-- =====================================================
         INVITATIONS + INTERVIEWS
    ====================================================== -->

    <section class="tl-section tl-light-section">

        <div class="container">

            <div class="tl-two-columns">

                <!-- INVITATIONS -->
                <div class="tl-white-panel">

                    <div class="tl-panel-heading">
                        <h2>Employer invitations</h2>
                        <a href="{{ $go('employee.jobs.index') }}">
                            View all
                        </a>
                    </div>

                    @forelse ($invitations as $inv)

                        @php
                            $co = $inv->employer->company_name
                                ?? $inv->employer->name
                                ?? 'Employer';

                            // "applied" is set by the controller when the
                            // employee has applied to the invited job.
                            $invStatus = $inv->display_status ?? $inv->status;
                        @endphp

                        <div class="tl-list-row">

                            <span class="tl-company-avatar {{ $tone($co) }}">
                                {{ $initials($co) }}
                            </span>

                            <div class="tl-list-info">
                                <strong>
                                    {{ $inv->job->title ?? 'Job removed' }}
                                </strong>
                                <span>
                                    {{ $co }}
                                </span>
                            </div>

                            <div class="tl-list-action">
                                <span class="tl-status status-{{ $invStatus }}">
                                    {{ ucfirst($invStatus) }}
                                </span>
                                <a href="{{ $go('employee.jobs.index', array_filter([
                                        'q'        => $inv->job->title ?? null,
                                        'open_job' => $inv->job_post_id ?? $inv->job_id ?? $inv->job->id ?? null,
                                    ])) }}#jobs-list">
                                    {{ $invStatus === 'applied' ? 'View' : 'Open' }}
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                        </div>

                    @empty

                        <div class="tl-empty">
                            <i class="fa-solid fa-circle-info"></i>
                            No invitations yet. Complete your profile so employers can find you.
                        </div>

                    @endforelse

                </div>


                <!-- INTERVIEWS -->
                <div class="tl-white-panel">

                    <div class="tl-panel-heading">
                        <h2>Upcoming interviews</h2>
                        <a href="{{ $go('employee.jobs.interviews') }}">
                            View all
                        </a>
                    </div>

                    @forelse ($upcomingInterviews as $item)

                        <div class="tl-list-row">

                            <span class="tl-company-avatar {{ $tone($item->company) }}">
                                {{ $initials($item->company) }}
                            </span>

                            <div class="tl-list-info">
                                <strong>
                                    {{ $item->title }}
                                </strong>
                                <span>
                                    {{ $item->company }}
                                </span>
                            </div>

                            <div class="tl-interview-time">
                                <i class="fa-regular fa-calendar"></i>
                                <span>
                                    {{ $item->when ?? 'Time to be confirmed' }}
                                </span>
                            </div>

                        </div>

                    @empty

                        <div class="tl-empty">
                            <i class="fa-solid fa-circle-info"></i>
                            No interviews scheduled. Keep applying to get shortlisted.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         LATEST ARTICLES
    ====================================================== -->

    <section class="tl-section">

        <div class="container">

            <div class="tl-section-heading">
                <h2>Latest articles</h2>
                <a href="{{ $go('employee.articles.index') }}">
                    View all
                </a>
            </div>

            <div class="tl-card-grid">

                @forelse ($latestArticles as $article)

                    @php
                        // Same image path logic as the articles index page.
                        $rawImg = $article->image
                            ?? $article->image_url
                            ?? $article->cover_image
                            ?? $article->thumbnail
                            ?? null;

                        $aimg = null;

                        if ($rawImg) {
                            $aimg = tln_media_url($rawImg);
                        }
                    @endphp

                    <article class="tl-content-card">

                        <div class="tl-card-image">

                            @if ($aimg)

                                <img
                                    src="{{ $aimg }}"
                                    alt="{{ $article->title }}"
                                >

                            @else

                                <div class="tl-card-placeholder tl-article-placeholder">
                                    <i class="fa-solid fa-newspaper"></i>
                                </div>

                            @endif

                        </div>

                        <div class="tl-card-body">

                            <h3>
                                {{ $article->title }}
                            </h3>

                            <p class="tl-card-company">
                                {{ $article->author->name ?? 'Member' }}
                                @if ($article->read_minutes)
                                    &nbsp;¡¤&nbsp;
                                    {{ $article->read_minutes }} min read
                                @endif
                            </p>

                            <p class="tl-card-description">
                                {{ Str::limit(
                                    strip_tags($article->excerpt ?: $article->body),
                                    110
                                ) }}
                            </p>

                            <div class="tl-card-footer">

                                <span>
                                    {{ optional(
                                        $article->published_at
                                        ?? $article->created_at
                                    )->format('d M, Y') }}
                                </span>

                                <a href="{{ $go('employee.articles.index', ['article' => $article->id]) }}">
                                    Read
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="tl-empty tl-full-empty">
                        No articles published yet.
                    </div>

                @endforelse

            </div>

        </div>

    </section>


    <!-- =====================================================
         HIRED + LEGAL
    ====================================================== -->

    <section class="tl-section">

        <div class="container">

            <div class="tl-two-columns">

                <!-- HIRED -->
                <div class="tl-white-panel">

                    <div class="tl-panel-heading">
                        <h2>Hired jobs</h2>
                        <a href="{{ $go('employee.jobs.hired') }}">
                            View all
                        </a>
                    </div>

                    @forelse ($hiredJobs as $item)

                        <div class="tl-list-row">

                            <span class="tl-company-avatar tl-small-avatar {{ $tone($item->company) }}">
                                {{ $initials($item->company) }}
                            </span>

                            <div class="tl-list-info">
                                <strong>
                                    {{ $item->title }}
                                </strong>
                                <span>
                                    {{ $item->company }}
                                </span>
                            </div>

                            <div class="tl-list-action">
                                <span class="tl-status status-accepted">
                                    Hired
                                </span>
                            </div>

                        </div>

                    @empty

                        <div class="tl-empty">
                            <i class="fa-solid fa-circle-info"></i>
                            No hires yet. Your accepted offers will show here.
                        </div>

                    @endforelse

                </div>


                <!-- LEGAL -->
                <div class="tl-white-panel">

                    <div class="tl-panel-heading">
                        <h2>Legal help</h2>
                        <a href="{{ $go('employee.legal-help.index') }}">
                            View all
                        </a>
                    </div>

                    @forelse ($legalHelps as $help)

                        <a
                            href="{{ $go('employee.legal-help.show', $help) }}"
                            class="tl-list-row tl-click-row"
                        >

                            <span class="tl-document-icon doc-{{ $loop->index % 3 }}">
                                <i class="fa-solid fa-file-lines"></i>
                            </span>

                            <div class="tl-list-info">
                                <strong>
                                    {{ $help->issue_title }}
                                </strong>
                                <span>
                                    {{ $help->request_number }}
                                    ¡¤
                                    {{ $help->created_at->format('d M, Y') }}
                                </span>
                            </div>

                            <div class="tl-list-action">
                                <span class="tl-status status-{{ $help->status_color }}">
                                    {{ $help->status_label }}
                                </span>
                            </div>

                        </a>

                    @empty

                        <div class="tl-empty">
                            <i class="fa-solid fa-circle-info"></i>
                            No requests yet. Ask for guidance on workplace rights or concerns.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         CTA
    ====================================================== -->

    <section class="tl-section tl-cta-section">

        <div class="container">

            <div class="tl-bottom-cta">

                <div class="tl-cta-circle">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="tl-cta-content">
                    <h3>
                        Your next opportunity is waiting
                    </h3>
                    <p>
                        Join a growing community of professionals, learn new
                        skills, and take the next step in your career.
                    </p>
                </div>

                <a
                    href="{{ $go('employee.jobs.index') }}"
                    class="tl-primary-btn"
                >
                    Explore Opportunities
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>

</div>


<style>

/* =========================================================
   TECH LEADERS NETWORK
   EMPLOYEE HOME PAGE
========================================================= */

.tl-employee-home{
    --tl-blue:#2563eb;
    --tl-dark:#10275a;
    --tl-text:#17366d;
    --tl-muted:#64748b;
    --tl-border:#e3eaf4;
    --tl-light:#f5f8fd;
    --tl-white:#ffffff;
    background:#f8faff;
    color:var(--tl-text);
    font-family:inherit;
    overflow:hidden;
}

/* PAGE SIDE SPACING */
.tl-employee-home > .tl-career-hero .container,
.tl-employee-home > .tl-section .container{
    width:calc(100% - 200px);
    max-width:none;
    margin-left:auto;
    margin-right:auto;
    padding-left:0;
    padding-right:0;
}

/* =========================================================
   HERO
========================================================= */

.tl-career-hero{
    position:relative;
    background:linear-gradient(180deg,#eaf2ff 0%,#f3f7ff 100%);
    padding:52px 0 40px;
    overflow:hidden;
}

.tl-hero-container{
    min-height:365px;
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(460px,1fr);
    align-items:center;
    gap:55px;
}

/* HERO LEFT */
.tl-hero-content{
    position:relative;
    z-index:5;
}

.tl-hero-title{
    margin:0 0 20px;
    color:#11285a;
    font-size:46px;
    line-height:1.18;
    font-weight:900;
    letter-spacing:-1.2px;
}

.tl-hero-title span{
    display:block;
    color:#1769ff;
    font-weight:500;
}

.tl-hero-description{
    max-width:520px;
    margin:0 0 25px;
    color:#334b72;
    font-size:16px;
    line-height:1.7;
    font-weight:400;
}

/* HERO BUTTONS */
.tl-hero-buttons{
    display:flex;
    align-items:center;
    gap:11px;
    margin-bottom:27px;
}

.tl-primary-btn,
.tl-outline-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    min-height:42px;
    padding:0 22px;
    border-radius:999px;
    font-size:13px;
    font-weight:700;
    text-decoration:none;
    transition:transform .2s ease, box-shadow .2s ease, background .2s ease;
}

.tl-primary-btn{
    color:#fff;
    background:#2164e8;
    box-shadow:0 8px 20px rgba(37,99,235,.22);
}

.tl-primary-btn:hover{
    color:#fff;
    background:#1755d4;
    transform:translateY(-1px);
}

.tl-outline-btn{
    color:#1760dc;
    background:#fff;
    border:1px solid #91b5fa;
}

.tl-outline-btn:hover{
    color:#1760dc;
    border-color:#1760dc;
    background:#f8fbff;
}

/* HERO STATS */
.tl-hero-stats{
    width:430px;
    max-width:100%;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    background:#fff;
    border-radius:11px;
    box-shadow:0 7px 25px rgba(30,64,175,.08);
    overflow:hidden;
}

.tl-stat{
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding:14px 6px 13px;
    text-align:center;
}

.tl-stat + .tl-stat{
    border-left:1px solid #edf1f7;
}

.tl-stat-icon{
    width:34px;
    height:34px;
    margin-bottom:5px;
    border-radius:50%;
    display:grid;
    place-items:center;
    font-size:14px;
}

.tl-stat strong{
    color:#142d61;
    font-size:16px;
    line-height:1.2;
    font-weight:600;
}

.tl-stat span{
    color:#71809a;
    font-size:10px;
    line-height:1.3;
}

.tl-green{ color:#16a34a; background:#dcfce7; }
.tl-blue{ color:#2563eb; background:#dbeafe; }
.tl-purple{ color:#7c3aed; background:#ede9fe; }
.tl-orange{ color:#ea580c; background:#ffedd5; }

/* HERO IMAGE (rectangle with rounded corners) */
.tl-hero-visual{
    position:relative;
    width:470px;
    height:335px;
    margin-left:auto;
}

.tl-main-photo{
    position:absolute;
    left:12px;
    top:20px;
    width:325px;
    height:300px;
    overflow:hidden;
    border-radius:18px;
    background:#d8e6ff;
    box-shadow:0 18px 40px rgba(30,64,175,.12);
    z-index:3;
}

.tl-main-photo img{
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
    object-position:center top;
}

/* HERO CIRCLES */
.tl-circle{
    position:absolute;
    border-radius:50%;
    z-index:1;
}

.tl-circle-one{ width:87px; height:87px; top:0; left:31px; background:#c8dcff; }
.tl-circle-two{ width:35px; height:35px; left:-7px; bottom:63px; background:#d3e3ff; }
.tl-circle-three{ width:57px; height:57px; left:57px; bottom:-3px; background:#bdd4ff; }
.tl-circle-four{ width:89px; height:89px; right:4px; bottom:5px; background:#d4e4ff; }

/* FLOATING HERO CARDS */
.tl-floating-card{
    position:absolute;
    z-index:8;
    display:flex;
    align-items:center;
    gap:9px;
    min-height:52px;
    padding:9px 12px;
    background:#fff;
    border-radius:9px;
    box-shadow:0 8px 23px rgba(30,64,175,.13);
    border:1px solid rgba(226,234,247,.7);
}

.tl-floating-card strong{
    display:block;
    color:#18366c;
    font-size:10px;
    font-weight:700;
    line-height:1.4;
}

.tl-floating-card span{
    display:block;
    color:#71809a;
    font-size:9px;
    line-height:1.5;
}

.tl-floating-icon{
    width:32px;
    height:32px;
    flex-shrink:0;
    border-radius:50%;
    display:grid;
    place-items:center;
    font-size:13px;
}

.tl-icon-yellow{ color:#d88908; background:#fff3ce; }
.tl-icon-blue{ color:#2563eb; background:#dceaff; }
.tl-icon-green{ color:#16a34a; background:#dcfce7; }

.tl-premium-card{ top:20px; right:13px; width:172px; }
.tl-profile-card{ top:84px; right:-2px; width:182px; }
.tl-interview-card{ top:158px; right:8px; width:172px; }
.tl-membership-card{ top:232px; right:31px; width:150px; }

.tl-floating-content{
    min-width:0;
    flex:1;
}

.tl-progress{
    height:3px;
    margin-top:4px;
    overflow:hidden;
    border-radius:99px;
    background:#dbe8ff;
}

.tl-progress span{
    display:block;
    height:100%;
    border-radius:99px;
    background:#2563eb;
}

.tl-green-text{
    color:#16a34a !important;
    font-weight:600;
}

/* =========================================================
   GENERAL SECTION
========================================================= */

.tl-section{
    padding:25px 0;
}

.tl-light-section{
    background:#f5f8fd;
}

.tl-section-heading{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:14px;
}

.tl-section-heading h2{
    margin:0;
    color:#112d63;
    font-size:19px;
    line-height:1.3;
    font-weight:600;
}

.tl-section-heading a{
    color:#1766e8;
    font-size:11px;
    font-weight:600;
    text-decoration:none;
}

.tl-section-heading a:hover{
    text-decoration:underline;
}

/* =========================================================
   QUICK ACTIONS
========================================================= */

.tl-quick-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:13px;
}

.tl-quick-card{
    position:relative;
    min-height:150px;
    display:flex;
    flex-direction:column;
    padding:17px;
    border-radius:10px;
    background:#fff;
    border:1px solid #e4eaf3;
    box-shadow:0 4px 15px rgba(15,23,42,.035);
    text-decoration:none;
    transition:transform .2s ease, box-shadow .2s ease;
}

.tl-quick-card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(15,23,42,.08);
}

.tl-quick-icon{
    width:41px;
    height:41px;
    display:grid;
    place-items:center;
    margin-bottom:12px;
    border-radius:11px;
    color:#fff;
    font-size:17px;
}

.tl-quick-card strong{
    color:#152f64;
    font-size:14px;
    font-weight:700;
}

.tl-quick-card > span:not(.tl-quick-icon){
    margin-top:2px;
    color:#71809a;
    font-size:11px;
}

.tl-small-arrow{
    width:26px;
    height:26px;
    margin-top:auto;
    display:grid;
    place-items:center;
    border-radius:50%;
    font-size:11px;
}

.tl-quick-green .tl-quick-icon{ background:#12ad75; }
.tl-quick-green .tl-small-arrow{ color:#16a34a; background:#e0f8ed; }

.tl-quick-blue .tl-quick-icon{ background:#2875ef; }
.tl-quick-blue .tl-small-arrow{ color:#2563eb; background:#e4efff; }

.tl-quick-red .tl-quick-icon{ background:#f0525b; }
.tl-quick-red .tl-small-arrow{ color:#ef4444; background:#ffebed; }

.tl-quick-purple .tl-quick-icon{ background:#8053e7; }
.tl-quick-purple .tl-small-arrow{ color:#7c3aed; background:#f0eaff; }

.tl-quick-yellow .tl-quick-icon{ background:#f6ae1a; }
.tl-quick-yellow .tl-small-arrow{ color:#d99000; background:#fff4d8; }

/* =========================================================
   TWO COLUMN PANELS
========================================================= */

.tl-two-columns{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:17px;
}

.tl-white-panel{
    background:#fff;
    border:1px solid #e4eaf3;
    border-radius:11px;
    padding:17px;
    box-shadow:0 4px 15px rgba(15,23,42,.035);
}

.tl-panel-heading{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:8px;
}

.tl-panel-heading h2{
    margin:0;
    color:#112d63;
    font-size:16px;
    font-weight:600;
}

.tl-panel-heading a{
    color:#1766e8;
    font-size:10px;
    font-weight:600;
    text-decoration:none;
}

/* =========================================================
   LIST ROWS
========================================================= */

.tl-list-row{
    display:flex;
    align-items:center;
    gap:10px;
    min-height:58px;
    padding:9px 0;
    border-top:1px solid #f0f3f8;
    text-decoration:none;
    color:inherit;
}

.tl-list-row:first-of-type{
    border-top:0;
}

.tl-company-avatar{
    width:34px;
    height:34px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:8px;
    color:#fff;
    font-size:11px;
    font-weight:800;
}

.tl-small-avatar{
    width:32px;
    height:32px;
}

.av-0{ background:#173b7a; }
.av-1{ background:#7441d9; }
.av-2{ background:#2469df; }
.av-3{ background:#0786a6; }
.av-4{ background:#e36b20; }

.tl-list-info{
    min-width:0;
    flex:1;
    display:flex;
    flex-direction:column;
}

.tl-list-info strong{
    overflow:hidden;
    color:#18366c;
    font-size:11px;
    line-height:1.5;
    font-weight:700;
    white-space:nowrap;
    text-overflow:ellipsis;
}

.tl-list-info span{
    color:#7a889e;
    font-size:9px;
    line-height:1.5;
}

.tl-list-action{
    display:flex;
    align-items:center;
    gap:10px;
    flex-shrink:0;
}

.tl-list-action a{
    color:#1766e8;
    font-size:10px;
    font-weight:600;
    text-decoration:none;
}

.tl-list-action a i{
    margin-left:2px;
    font-size:9px;
}

/* =========================================================
   STATUS
========================================================= */

.tl-status{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:58px;
    padding:4px 10px;
    border-radius:999px;
    font-size:9px;
    font-weight:600;
    white-space:nowrap;
}

.status-pending{ color:#c2410c; background:#ffedd5; }
.status-applied{ color:#1d4ed8; background:#dbeafe; }
.status-accepted{ color:#15803d; background:#dcfce7; }
.status-rejected,
.status-declined{ color:#b91c1c; background:#fee2e2; }
.status-blue{ color:#1d4ed8; background:#dbeafe; }
.status-green{ color:#15803d; background:#dcfce7; }
.status-orange{ color:#c2410c; background:#ffedd5; }
.status-red{ color:#b91c1c; background:#fee2e2; }

/* =========================================================
   INTERVIEW
========================================================= */

.tl-interview-time{
    display:flex;
    align-items:center;
    gap:6px;
    color:#64748b;
    font-size:9px;
    white-space:nowrap;
}

.tl-interview-time i{
    color:#64748b;
}

/* =========================================================
   EMPTY MESSAGE
========================================================= */

.tl-empty{
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:8px;
    padding:10px 12px;
    color:#53647d;
    background:#eef5ff;
    border-radius:8px;
    font-size:10px;
    line-height:1.5;
}

.tl-empty i{
    flex-shrink:0;
    color:#3377ed;
}

.tl-full-empty{
    grid-column:1/-1;
}

/* =========================================================
   ARTICLE CARDS
========================================================= */

.tl-card-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:16px;
}

.tl-content-card{
    overflow:hidden;
    display:flex;
    flex-direction:column;
    background:#fff;
    border:1px solid #e3e9f2;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(15,23,42,.035);
}

.tl-card-image{
    width:100%;
    height:103px;
    overflow:hidden;
    background:linear-gradient(135deg,#dbe8ff,#eff5ff);
}

.tl-card-image img{
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
}

.tl-card-placeholder{
    width:100%;
    height:100%;
    display:grid;
    place-items:center;
    color:#5489e8;
    font-size:30px;
    background:linear-gradient(135deg,#dbe8ff,#eff5ff);
}

.tl-article-placeholder{
    color:#8b63df;
    background:linear-gradient(135deg,#eee7ff,#f6f2ff);
}

.tl-card-body{
    flex:1;
    display:flex;
    flex-direction:column;
    padding:10px 12px 12px;
}

.tl-card-body h3{
    margin:0 0 2px;
    color:#17366d;
    font-size:12px;
    line-height:1.5;
    font-weight:700;
}

.tl-card-company{
    margin:0 0 5px;
    color:#70819a;
    font-size:9px;
}

.tl-card-description{
    margin:0;
    min-height:42px;
    color:#55667e;
    font-size:10px;
    line-height:1.55;
}

.tl-card-footer{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    margin-top:auto;
    padding-top:10px;
}

.tl-card-footer > span{
    color:#687a94;
    font-size:9px;
    white-space:nowrap;
}

.tl-card-footer > span i{
    margin-right:3px;
    color:#64748b;
}

.tl-card-footer a{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:6px 10px;
    border-radius:999px;
    color:#2166e7;
    background:#edf4ff;
    font-size:9px;
    font-weight:600;
    text-decoration:none;
    white-space:nowrap;
}

.tl-card-footer a:hover{
    background:#dfeaff;
}

/* =========================================================
   DOCUMENT ICON
========================================================= */

.tl-document-icon{
    width:34px;
    height:34px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:8px;
    font-size:12px;
}

.doc-0{ color:#ef4444; background:#fee2e2; }
.doc-1{ color:#2563eb; background:#dbeafe; }
.doc-2{ color:#ea580c; background:#ffedd5; }

.tl-click-row{
    cursor:pointer;
}

/* =========================================================
   BOTTOM CTA
========================================================= */

.tl-cta-section{
    padding-top:18px;
    padding-bottom:35px;
}

.tl-bottom-cta{
    display:flex;
    align-items:center;
    gap:17px;
    padding:20px 27px;
    border:1px solid #cfe0ff;
    border-radius:12px;
    background:linear-gradient(100deg,#eaf2ff,#dceaff);
}

.tl-cta-circle{
    width:48px;
    height:48px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    color:#fff;
    background:#2169ea;
    border-radius:50%;
    font-size:17px;
}

.tl-cta-content{
    flex:1;
}

.tl-cta-content h3{
    margin:0 0 3px;
    color:#153467;
    font-size:16px;
    font-weight:700;
}

.tl-cta-content p{
    margin:0;
    max-width:560px;
    color:#5b6d87;
    font-size:10px;
    line-height:1.55;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:1400px){

    .tl-employee-home > .tl-career-hero .container,
    .tl-employee-home > .tl-section .container{
        width:calc(100% - 120px);
    }

    .tl-hero-container{
        grid-template-columns:minmax(0,1fr) minmax(430px,1fr);
        gap:35px;
    }

    .tl-hero-title{
        font-size:42px;
    }
}


@media(max-width:1100px){

    .tl-employee-home > .tl-career-hero .container,
    .tl-employee-home > .tl-section .container{
        width:calc(100% - 70px);
    }

    .tl-hero-container{
        grid-template-columns:1fr 450px;
        gap:30px;
    }

    .tl-hero-title{
        font-size:38px;
    }

    /* QUICK ACTIONS: row 1 = 3 cards, row 2 = 2 cards */
    .tl-quick-grid{
        grid-template-columns:repeat(6,1fr);
    }

    .tl-quick-card:nth-child(-n+3){
        grid-column:span 2;
    }

    .tl-quick-card:nth-child(n+4){
        grid-column:span 3;
    }
}


@media(max-width:900px){

    .tl-employee-home > .tl-career-hero .container,
    .tl-employee-home > .tl-section .container{
        width:calc(100% - 40px);
    }

    .tl-hero-container{
        grid-template-columns:1fr;
        text-align:center;
    }

    .tl-hero-content{
        display:flex;
        flex-direction:column;
        align-items:center;
    }

    .tl-hero-description{
        max-width:560px;
    }

    .tl-hero-visual{
        margin:10px auto 0;
    }

    .tl-two-columns{
        grid-template-columns:1fr;
    }

    .tl-card-grid{
        grid-template-columns:repeat(2,1fr);
    }
}


/* =========================================================
   MOBILE (hero + quick actions redesigned)
========================================================= */

@media(max-width:700px){

    .tl-employee-home > .tl-career-hero .container,
    .tl-employee-home > .tl-section .container{
        width:calc(100% - 30px);
    }

    /* ---------- HERO ---------- */

    .tl-career-hero{
        padding:30px 0 28px;
    }

    .tl-hero-container{
        min-height:0;
        gap:26px;
    }

    .tl-hero-title{
        font-size:30px;
        line-height:1.2;
        letter-spacing:-.6px;
        margin-bottom:14px;
    }

    .tl-hero-description{
        font-size:14px;
        line-height:1.65;
        margin-bottom:20px;
    }

    .tl-hero-buttons{
        width:100%;
        flex-direction:column;
        gap:10px;
        margin-bottom:22px;
    }

    .tl-hero-buttons .tl-primary-btn,
    .tl-hero-buttons .tl-outline-btn{
        width:100%;
        max-width:340px;
        min-height:46px;
        font-size:13px;
    }

    .tl-hero-stats{
        width:100%;
        max-width:100%;
    }

    .tl-stat{
        padding:12px 4px;
    }

    .tl-stat-icon{
        width:32px;
        height:32px;
        font-size:13px;
    }

    .tl-stat strong{
        font-size:15px;
    }

    .tl-stat span{
        font-size:10px;
    }

    /* Hero visual: photo on top, info cards in a 2 x 2 grid below */
    .tl-hero-visual{
        width:100%;
        max-width:440px;
        height:auto;
        margin:0 auto;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:10px;
        text-align:left;
    }

    .tl-circle{
        display:none;
    }

    .tl-main-photo{
        position:relative;
        left:auto;
        top:auto;
        grid-column:1 / -1;
        width:100%;
        height:230px;
        border-radius:16px;
    }

    .tl-hero-visual .tl-floating-card{
        position:static;
        top:auto;
        right:auto;
        width:auto;
        min-height:56px;
        padding:10px;
        transform:none;
    }

    .tl-hero-visual .tl-floating-card strong{
        font-size:11px;
    }

    .tl-hero-visual .tl-floating-card span{
        font-size:10px;
    }

    .tl-floating-icon{
        width:32px;
        height:32px;
    }

    /* ---------- QUICK ACTIONS ---------- */

    .tl-quick-grid{
        gap:9px;
    }

    .tl-quick-card{
        min-height:118px;
        padding:12px 6px 10px;
        align-items:center;
        text-align:center;
    }

    .tl-quick-icon{
        width:38px;
        height:38px;
        margin-bottom:8px;
        border-radius:10px;
        font-size:15px;
    }

    .tl-quick-card strong{
        font-size:12px;
        line-height:1.3;
    }

    .tl-quick-card > span:not(.tl-quick-icon){
        font-size:10px;
        line-height:1.35;
    }

    .tl-small-arrow{
        width:22px;
        height:22px;
        margin-top:auto;
        font-size:10px;
    }

    /* second row (2 wider cards): lay out icon + text side by side */
    .tl-quick-card:nth-child(n+4){
        min-height:96px;
        display:grid;
        grid-template-columns:auto 1fr auto;
        grid-template-rows:auto auto;
        column-gap:10px;
        row-gap:0;
        align-items:center;
        text-align:left;
        padding:12px;
    }

    .tl-quick-card:nth-child(n+4) .tl-quick-icon{
        grid-row:1 / span 2;
        margin:0;
        width:42px;
        height:42px;
    }

    .tl-quick-card:nth-child(n+4) strong{
        align-self:end;
        font-size:13px;
    }

    .tl-quick-card:nth-child(n+4) > span:not(.tl-quick-icon){
        grid-column:2;
        grid-row:2;
        align-self:start;
        margin-top:2px;
    }

    .tl-quick-card:nth-child(n+4) .tl-small-arrow{
        grid-column:3;
        grid-row:1 / span 2;
        margin-top:0;
    }

    /* ---------- OTHER ---------- */

    .tl-card-grid{
        grid-template-columns:1fr;
    }

    .tl-bottom-cta{
        flex-direction:column;
        text-align:center;
        padding:25px 20px;
    }
}


@media(max-width:520px){

    .tl-employee-home > .tl-career-hero .container,
    .tl-employee-home > .tl-section .container{
        width:calc(100% - 24px);
    }

    .tl-hero-title{
        font-size:27px;
    }

    .tl-hero-description{
        font-size:13.5px;
    }

    .tl-main-photo{
        height:210px;
    }

    .tl-stat strong{
        font-size:14px;
    }

    .tl-stat span{
        font-size:9.5px;
    }

    .tl-quick-grid{
        gap:8px;
    }

    .tl-quick-card{
        min-height:112px;
    }

    .tl-quick-card:nth-child(n+4){
        padding:11px 10px;
        column-gap:8px;
    }

    .tl-list-action{
        gap:5px;
    }

    .tl-status{
        min-width:auto;
        padding:4px 7px;
    }
}


@media(max-width:360px){

    .tl-hero-title{
        font-size:24px;
    }

    .tl-hero-visual{
        grid-template-columns:1fr;
    }

    .tl-quick-card strong{
        font-size:11px;
    }

    .tl-quick-icon{
        width:34px;
        height:34px;
        font-size:14px;
    }
}


/* =========================================================
   IMPORTANT:
   PROTECT PAGE FROM BOOTSTRAP / GLOBAL CSS
========================================================= */

.tl-employee-home h1,
.tl-employee-home h2,
.tl-employee-home h3,
.tl-employee-home p{
    letter-spacing:normal;
}

.tl-employee-home .tl-hero-title{
    letter-spacing:-1.2px;
}

@media(max-width:700px){
    .tl-employee-home .tl-hero-title{
        letter-spacing:-.6px;
    }
}

.tl-employee-home a{
    text-decoration:none;
}

.tl-employee-home img{
    max-width:100%;
}

.tl-employee-home *,
.tl-employee-home *::before,
.tl-employee-home *::after{
    box-sizing:border-box;
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Mobile navigation
    |--------------------------------------------------------------------------
    */

    const navToggle = document.getElementById('navToggle');
    const mainNav   = document.querySelector('.main-nav');

    if (navToggle && mainNav) {

        navToggle.addEventListener('click', function () {

            const isOpen = mainNav.classList.toggle('is-open');

            navToggle.classList.toggle('is-open', isOpen);

            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Broken image protection
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.tl-card-image img')
        .forEach(function (image) {

            image.addEventListener('error', function () {

                this.style.display = 'none';

                const parent = this.closest('.tl-card-image');

                if (parent) {
                    parent.classList.add('tl-image-fallback');
                }

            });

        });

});

</script>

@endsection