@extends('layouts.app')

@section('content')
@push('styles')


<style>
    .line-clamp-2{
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
        overflow:hidden
    }

    .modal-body-text{
        white-space:pre-line
    }

    /* ---- custom thin scrollbar for the messages box ---- */
    .messages-scroll-box{
        scrollbar-width:thin;
        scrollbar-color:#93c5fd transparent;
    }

    .messages-scroll-box::-webkit-scrollbar{
        width:6px;
    }

    .messages-scroll-box::-webkit-scrollbar-track{
        background:transparent;
    }

    .messages-scroll-box::-webkit-scrollbar-thumb{
        background:#93c5fd;
        border-radius:9999px;
    }

    .messages-scroll-box::-webkit-scrollbar-thumb:hover{
        background:#60a5fa;
    }

    .card-hover{
        transition:box-shadow .2s ease, transform .2s ease;
    }

    .card-hover:hover{
        box-shadow:0 8px 24px -8px rgba(15,23,42,.12);
        transform:translateY(-1px);
    }

    /* ---- stat card upgrade ---- */
    .stat-card{
        position:relative;
        overflow:hidden;
        transition:box-shadow .25s ease, transform .25s ease, border-color .25s ease;
    }

    .stat-card:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 28px -10px rgba(15,23,42,.15);
    }

    .stat-icon{
        transition:transform .25s ease;
    }

    .stat-card:hover .stat-icon{
        transform:scale(1.08) rotate(-4deg);
    }

    /* ---- table upgrade ---- */
    .req-table thead th{
        position:sticky;
        top:0;
        background:#f8fafc;
    }

    .req-table tbody tr{
        transition:background-color .15s ease;
    }

    .req-row-id{
        position:relative;
    }

    .req-row-id::before{
        content:"";
        position:absolute;
        left:-1.25rem;
        top:50%;
        transform:translateY(-50%);
        height:0;
        width:3px;
        border-radius:9999px;
        background:#2563eb;
        transition:height .2s ease;
    }

    .req-table tbody tr:hover .req-row-id::before{
        height:60%;
    }

    /* ---- how it works upgrade ---- */
    .hiw-step{
        position:relative;
    }

    .hiw-step:not(:last-child)::after{
        content:"";
        position:absolute;
        left:15px;
        top:34px;
        bottom:-16px;
        width:2px;
        background:repeating-linear-gradient(
            to bottom,
            #bfdbfe 0,
            #bfdbfe 4px,
            transparent 4px,
            transparent 8px
        );
    }

    .hiw-num{
        position:relative;
        z-index:1;
    }


    /* =========================================================
       iPHONE / iOS SAFARI INPUT ZOOM FIX
       ========================================================= */

    input,
    select,
    textarea{
        font-size:16px !important;
        line-height:1.5;
    }

    input.text-xs,
    input.text-sm,
    input.text-base,
    select.text-xs,
    select.text-sm,
    select.text-base,
    textarea.text-xs,
    textarea.text-sm,
    textarea.text-base{
        font-size:16px !important;
    }

    @supports (-webkit-touch-callout:none){

        input,
        select,
        textarea{
            font-size:16px !important;
        }
    }


    /* =========================================================
       MESSAGES / SEND BUTTON RESPONSIVE FIX
       ========================================================= */

    /*
     * The message composer is inside the messages partial.
     * These rules make the input, attachment button and Send
     * button fit inside the card on mobile.
     */

    #messages-section form{
        width:100%;
        max-width:100%;
        min-width:0;
    }

    #messages-section form > *{
        min-width:0;
    }

    #messages-section form input[type="text"],
    #messages-section form input[type="search"],
    #messages-section form textarea{
        min-width:0;
        width:100%;
        max-width:100%;
        flex:1 1 auto;
    }

    /* Send button */
    #messages-section form button[type="submit"]{
        flex:0 0 auto;
        flex-shrink:0;
        white-space:nowrap;
        min-width:78px;
        width:auto;
        max-width:100%;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        text-align:center;
    }

    /* Attachment button */
    #messages-section form button:not([type="submit"]){
        flex:0 0 auto;
        flex-shrink:0;
    }

    /*
     * If the composer has a flex row, prevent the input
     * from forcing the Send button outside the container.
     */
    #messages-section form .flex{
        min-width:0;
    }

    /* Common input wrappers */
    #messages-section form .relative,
    #messages-section form .flex-1{
        min-width:0;
    }


    /* =========================================================
       PREVENT HORIZONTAL PAGE OVERFLOW
       ========================================================= */

    html,
    body{
        max-width:100%;
        overflow-x:hidden;
    }

    .messages-scroll-box,
    .overflow-x-auto,
    .request-table-scroll{
        -webkit-overflow-scrolling:touch;
    }


    /* =========================================================
       TABLET
       ========================================================= */

    @media (max-width:1023px){

        .req-table{
            min-width:760px;
        }

        .req-table thead th{
            position:static;
        }

        .hiw-step:not(:last-child)::after{
            bottom:-14px;
        }
    }


    /* =========================================================
       MOBILE
       ========================================================= */

    @media (max-width:767px){

        .card-hover:hover,
        .stat-card:hover{
            transform:none;
        }

        /* Hero */
        .hero-section{
            padding-top:2rem !important;
            padding-bottom:2rem !important;
        }

        .hero-image-wrapper{
            margin-top:.5rem;
            width:100%;
        }

        .hero-image-wrapper img{
            width:100%;
            max-width:20rem;
            margin-left:auto;
            margin-right:auto;
        }

        .hero-floating-card{
            transform:scale(.9);
        }

        /* Main content */
        .main-content{
            padding-left:1rem !important;
            padding-right:1rem !important;
            padding-top:1.5rem !important;
            padding-bottom:1.5rem !important;
        }

        /* Request header */
        .request-header{
            padding-left:1rem !important;
            padding-right:1rem !important;
        }

        /* Stats */
        .stat-grid{
            gap:.75rem !important;
            padding-left:1rem !important;
            padding-right:1rem !important;
            padding-top:1rem !important;
            padding-bottom:1rem !important;
        }

        .stat-card{
            padding:.75rem !important;
        }

        .stat-icon{
            width:2.5rem !important;
            height:2.5rem !important;
            font-size:1rem !important;
        }

        /* Table */
        .request-table-wrapper{
            padding-left:1rem !important;
            padding-right:1rem !important;
        }

        .request-table-scroll{
            overflow-x:auto;
            overflow-y:hidden;
            width:100%;
            -webkit-overflow-scrolling:touch;
        }

        .req-table{
            min-width:760px;
        }

        /* Cards */
        .mobile-card{
            padding:1rem !important;
        }

        .mobile-messages{
            min-height:280px !important;
        }

        /* How it works */
        .hiw-step{
            gap:.75rem;
        }

        .hiw-step p{
            word-break:normal;
        }

        /* Buttons */
        .mobile-button{
            width:100%;
            justify-content:center;
        }


        /* =====================================================
           MOBILE MESSAGE COMPOSER
           ===================================================== */

        #messages-section form{
            display:flex;
            align-items:center;
            gap:.5rem;
            width:100%;
            max-width:100%;
        }

        #messages-section form input[type="text"],
        #messages-section form input[type="search"]{
            min-width:0;
            flex:1 1 auto;
        }

        #messages-section form textarea{
            min-width:0;
            flex:1 1 auto;
            resize:none;
        }

        #messages-section form button[type="submit"]{
            flex:0 0 auto;
            width:auto;
            min-width:72px;
            height:54px;
            padding-left:1rem;
            padding-right:1rem;
            border-radius:.75rem;
        }
    }


    /* =========================================================
       SMALL PHONES
       ========================================================= */

    @media (max-width:480px){

        .hero-title{
            font-size:2rem !important;
            line-height:1.15 !important;
        }

        .hero-description{
            font-size:.875rem !important;
            line-height:1.5rem !important;
        }

        .hero-actions{
            width:100%;
            flex-direction:column;
            align-items:stretch !important;
        }

        .hero-actions a{
            width:100%;
            justify-content:center;
        }

        .hero-floating-card{
            padding:.5rem .7rem !important;
        }

        .hero-floating-card span:last-child{
            font-size:.7rem !important;
        }

        .request-title{
            font-size:.9rem !important;
        }

        .request-subtitle{
            line-height:1.2rem;
        }

        .stat-grid{
            grid-template-columns:repeat(2,minmax(0,1fr)) !important;
        }

        .stat-card > div{
            gap:.5rem !important;
        }

        .stat-card p:first-child{
            font-size:1.1rem !important;
        }

        .stat-card p:last-child{
            font-size:.65rem !important;
        }

        .req-table{
            min-width:720px;
        }

        .mobile-card h3{
            font-size:.875rem;
        }

        .quick-help-card{
            padding:1rem !important;
        }

        .main-content{
            gap:1rem !important;
        }


        /* =====================================================
           SEND BUTTON — SMALL IPHONE
           ===================================================== */

        #messages-section form{
            gap:.4rem;
        }

        #messages-section form input[type="text"],
        #messages-section form input[type="search"]{
            min-width:0;
            width:100%;
            flex:1 1 0%;
        }

        #messages-section form button[type="submit"]{
            min-width:68px;
            height:54px;
            padding-left:.85rem;
            padding-right:.85rem;
            font-size:16px !important;
            white-space:nowrap;
        }
    }


    /* =========================================================
       VERY SMALL PHONES
       ========================================================= */

    @media (max-width:380px){

        #messages-section form{
            gap:.3rem;
        }

        #messages-section form button[type="submit"]{
            min-width:64px;
            padding-left:.65rem;
            padding-right:.65rem;
        }
    }
</style>

@endpush

<div class="bg-white min-h-screen overflow-x-hidden">


{{-- ================= HERO ================= --}}
<div class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">

    <div class="hero-section max-w-6xl mx-auto px-6 py-14 grid md:grid-cols-2 gap-10 items-center">

        {{-- Left: text content --}}
        <div class="flex flex-col items-start text-left">

            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 bg-blue-100/70 px-3.5 py-1.5 rounded-full mb-5">

                <svg class="w-3.5 h-3.5"
                     fill="currentColor"
                     viewBox="0 0 24 24">
                    <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                </svg>

                500+ VERIFIED LEGAL EXPERTS

            </span>


            <h1 class="hero-title text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight mb-4">

                Legal Help &amp;<br>

                <span class="text-blue-600">
                    Workplace Support
                </span>

            </h1>


            <p class="hero-description text-slate-500 text-base mb-7 max-w-md">

                Facing challenges at work? Connect with experienced professionals for legal
                advice, workplace guidance, and confidential support to resolve
                employment-related issues.

            </p>


            <div class="hero-actions flex items-center gap-3">

                <a href="#messages-section"
                   onclick="event.preventDefault(); document.getElementById('messages-section').scrollIntoView({behavior: 'smooth', block: 'start'});"
                   class="mobile-button inline-flex items-center gap-1.5 rounded-lg bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 hover:bg-blue-700 transition">

                    Get Legal Help

                </a>


                <a href="{{ route('employee.legal-help.create') }}"
                   class="mobile-button inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-sm font-semibold px-5 py-2.5 hover:border-blue-400 hover:text-blue-600 transition">

                    Talk to a Lawyer

                </a>

            </div>

        </div>


        {{-- Right: hero image --}}
        <div class="hero-image-wrapper relative flex justify-center md:justify-end">

            <img
                src="{{ asset('assets/img/legal.webp') }}"
                alt="Legal help"
                class="w-full max-w-sm h-auto rounded-xl object-cover"
                onerror="this.style.display='none'"
            >


            <div class="hero-floating-card absolute top-6 left-0 md:left-4 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-4 py-2.5">

                <span class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">

                    <svg class="w-4 h-4 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M6 2h9l3 3v17H6z"/>
                        <path d="M9 8h6M9 12h6M9 16h4"/>

                    </svg>

                </span>

                <span class="text-sm font-semibold text-slate-800 whitespace-nowrap">
                    Case Files
                </span>

            </div>


            <div class="hero-floating-card absolute bottom-6 left-0 md:-left-6 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-4 py-2.5">

                <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">

                    <svg class="w-3.5 h-3.5 text-emerald-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="3"
                         viewBox="0 0 24 24"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M20 6 9 17l-5-5"/>

                    </svg>

                </span>

                <span class="text-sm font-semibold text-slate-800 whitespace-nowrap">
                    Talk to a Lawyer
                </span>

            </div>

        </div>

    </div>

</div>


{{-- ================= BODY ================= --}}
<div class="main-content max-w-7xl mx-auto px-4 py-8 space-y-6">


    {{-- ================= MY LEGAL REQUESTS ================= --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">


        {{-- header --}}
        <div class="request-header flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-3 min-w-0">

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600/10 text-lg text-blue-600">
                    📋
                </span>

                <div class="min-w-0">

                    <h2 class="request-title text-base font-semibold text-slate-800">
                        My Workplace Support Requests
                    </h2>

                    <p class="request-subtitle text-xs text-slate-400">
                        Track and manage all the Workplace Support you've requested
                    </p>

                </div>

            </div>


            <a href="{{ route('employee.legal-help.create') }}"
               class="mobile-button inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 hover:shadow-md transition">

                <span class="text-sm leading-none">
                    +
                </span>

                Workplace Support

            </a>

        </div>


        {{-- stat cards --}}
        <div class="stat-grid grid grid-cols-2 gap-4 px-6 py-6 sm:grid-cols-4">


            <div class="stat-card rounded-xl border border-slate-100 bg-gradient-to-br from-blue-50/80 to-white px-4 py-4">

                <div class="flex items-center gap-3">

                    <span class="stat-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg text-blue-600">
                        📁
                    </span>

                    <div>

                        <p class="text-xl font-bold text-slate-800">
                            {{ str_pad($stats['total'], 2, '0', STR_PAD_LEFT) }}
                        </p>

                        <p class="text-xs font-medium text-slate-500">
                            Total Requests
                        </p>

                    </div>

                </div>

            </div>


            <div class="stat-card rounded-xl border border-slate-100 bg-gradient-to-br from-orange-50/80 to-white px-4 py-4">

                <div class="flex items-center gap-3">

                    <span class="stat-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-lg text-orange-600">
                        ⏱️
                    </span>

                    <div>

                        <p class="text-xl font-bold text-slate-800">
                            {{ str_pad($stats['under_review'], 2, '0', STR_PAD_LEFT) }}
                        </p>

                        <p class="text-xs font-medium text-slate-500">
                            Under Review
                        </p>

                    </div>

                </div>

            </div>


            <div class="stat-card rounded-xl border border-slate-100 bg-gradient-to-br from-green-50/80 to-white px-4 py-4">

                <div class="flex items-center gap-3">

                    <span class="stat-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-lg text-green-600">
                        ✅
                    </span>

                    <div>

                        <p class="text-xl font-bold text-slate-800">
                            {{ str_pad($stats['resolved'], 2, '0', STR_PAD_LEFT) }}
                        </p>

                        <p class="text-xs font-medium text-slate-500">
                            Resolved
                        </p>

                    </div>

                </div>

            </div>


            <div class="stat-card rounded-xl border border-slate-100 bg-gradient-to-br from-slate-100/80 to-white px-4 py-4">

                <div class="flex items-center gap-3">

                    <span class="stat-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-200 text-lg text-slate-500">
                        📦
                    </span>

                    <div>

                        <p class="text-xl font-bold text-slate-800">
                            {{ str_pad($stats['closed'], 2, '0', STR_PAD_LEFT) }}
                        </p>

                        <p class="text-xs font-medium text-slate-500">
                            Closed
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- table --}}
        <div class="request-table-wrapper overflow-hidden px-6 pb-2">

            <div class="request-table-scroll overflow-x-auto">

                <table class="req-table min-w-full text-left text-sm">

                    <thead>

                        <tr class="border-b border-slate-100 text-xs uppercase tracking-wide text-slate-400">

                            <th class="py-3 pl-5 pr-4">
                                Request ID
                            </th>

                            <th class="py-3 pr-4">
                                Issue Title
                            </th>

                            <th class="py-3 pr-4">
                                Category
                            </th>

                            <th class="py-3 pr-4">
                                Priority
                            </th>

                            <th class="py-3 pr-4">
                                Status
                            </th>

                            <th class="py-3 pr-4">
                                Last Updated
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($legalRequests as $legalRequest)

                            <tr class="border-b border-slate-50 hover:bg-blue-50/30">

                                <td class="req-row-id py-4 pl-5 pr-4 font-semibold text-blue-600">

                                    <a href="{{ route('employee.legal-help.show', $legalRequest) }}"
                                       class="hover:underline">

                                        {{ $legalRequest->request_number }}

                                    </a>

                                </td>


                                <td class="py-4 pr-4 text-slate-700">

                                    <span class="line-clamp-2 max-w-xs">
                                        {{ $legalRequest->issue_title }}
                                    </span>

                                </td>


                                <td class="py-4 pr-4">

                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">

                                        {{ $legalRequest->category }}

                                    </span>

                                </td>


                                <td class="py-4 pr-4">

                                    @php

                                        $priorityClasses = [
                                            'red'    => 'bg-red-50 text-red-600 ring-1 ring-inset ring-red-100',
                                            'orange' => 'bg-orange-50 text-orange-600 ring-1 ring-inset ring-orange-100',
                                            'green'  => 'bg-green-50 text-green-600 ring-1 ring-inset ring-green-100',
                                        ];

                                    @endphp


                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $priorityClasses[$legalRequest->priority_color] ?? 'bg-slate-100 text-slate-600' }}">

                                        {{ $legalRequest->priority_label }}

                                    </span>

                                </td>


                                <td class="py-4 pr-4">

                                    @php

                                        $statusClasses = [
                                            'gray'   => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
                                            'orange' => 'bg-orange-50 text-orange-600 ring-1 ring-inset ring-orange-100',
                                            'blue'   => 'bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-100',
                                            'green'  => 'bg-green-50 text-green-600 ring-1 ring-inset ring-green-100',
                                        ];

                                    @endphp


                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses[$legalRequest->status_color] ?? 'bg-slate-100 text-slate-600' }}">

                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                        {{ $legalRequest->status_label }}

                                    </span>

                                </td>


                                <td class="py-4 pr-4 text-slate-500">

                                    {{ $legalRequest->updated_at->format('d M Y') }}

                                </td>


                                <td class="py-4 pr-4 text-right"></td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="py-14 text-center">

                                    <div class="mx-auto flex max-w-xs flex-col items-center gap-2">

                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-2xl">
                                            📭
                                        </span>

                                        <p class="text-sm text-slate-400">
                                            You haven't raised any legal requests yet.
                                        </p>

                                        <a href="{{ route('employee.legal-help.create') }}"
                                           class="text-sm font-semibold text-blue-600 hover:underline">

                                            Create one now

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if($legalRequests->hasPages())

            <div class="border-t border-slate-100 px-6 py-3 overflow-x-auto">

                {{ $legalRequests->links() }}

            </div>

        @endif

    </div>


    {{-- ================= REQUEST DETAILS + MESSAGES + HOW IT WORKS ================= --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:items-stretch">


        {{-- Request details / timeline --}}
        <div class="mobile-card lg:col-span-1 flex flex-col rounded-xl border border-slate-200 bg-white shadow-sm p-6">

            <div class="mb-5 flex items-center justify-between gap-3 border-b border-slate-100 pb-4">

                <div class="flex items-center gap-2.5 min-w-0">

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-blue-100 to-blue-50 text-blue-600 shadow-sm">
                        🗂️
                    </span>

                    <div class="min-w-0">

                        <h3 class="text-sm font-semibold text-slate-800">
                            Workplace Tracking Details
                        </h3>

                        @if($selectedRequest)

                            <p class="text-xs text-slate-400">
                                {{ $selectedRequest->request_number }}
                            </p>

                        @endif

                    </div>

                </div>


                @if($selectedRequest)

                    @php

                        $statusClasses = [
                            'gray'   => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
                            'orange' => 'bg-orange-50 text-orange-600 ring-1 ring-inset ring-orange-100',
                            'blue'   => 'bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-100',
                            'green'  => 'bg-green-50 text-green-600 ring-1 ring-inset ring-green-100',
                        ];

                    @endphp


                    <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses[$selectedRequest->status_color] ?? 'bg-slate-100 text-slate-600' }}">

                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                        {{ $selectedRequest->status_label }}

                    </span>

                @endif

            </div>


            @if($selectedRequest)

                <div class="[&_h4]:text-slate-800 [&_p]:text-slate-500 [&_.text-gray-500]:text-slate-400">

                    @include(
                        'employees.legal-help.partials.request-details',
                        ['legalRequest' => $selectedRequest]
                    )

                </div>

            @else

                <div class="flex flex-1 flex-col items-center justify-center gap-2 py-6">

                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-2xl">
                        🗂️
                    </span>

                    <p class="text-sm text-slate-400 text-center">
                        Select a request above to see its details and timeline.
                    </p>

                </div>

            @endif

        </div>


        {{-- Messages --}}
        <div id="messages-section"
             class="mobile-card lg:col-span-1 flex flex-col rounded-xl border border-blue-100 bg-blue-50 shadow-sm p-6">

            <div class="mb-4 flex items-center gap-2">

                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-green-600 shadow-sm">
                    💬
                </span>

                <h3 class="text-sm font-semibold text-slate-800">
                    Legal Requests
                </h3>

            </div>


            <div class="mobile-messages flex-1 min-h-[320px] w-full rounded-xl bg-white/60 p-3 overflow-hidden flex flex-col">

                @if($selectedRequest)

                    @include(
                        'employees.legal-help.partials.messages',
                        ['legalRequest' => $selectedRequest]
                    )

                @else

                    <div class="flex h-full flex-1 items-center justify-center">

                        <p class="text-sm text-slate-400">
                            No conversation yet.
                        </p>

                    </div>

                @endif

            </div>

        </div>


        {{-- How it works + quick help sidebar --}}
        <div class="lg:col-span-1 flex flex-col gap-6">


            {{-- Immediate Legal Assistance --}}
            <div class="quick-help-card card-hover relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 shadow-sm p-6 text-white">

                <div class="pointer-events-none absolute -right-6 -top-6 h-28 w-28 rounded-full bg-white/10"></div>

                <div class="pointer-events-none absolute -bottom-8 -left-4 h-24 w-24 rounded-full bg-white/10"></div>


                <span class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 text-lg backdrop-blur-sm">
                    📞
                </span>


                <h3 class="relative mt-3 text-sm font-semibold">
                    Need Immediate Legal Assistance?
                </h3>


                <p class="relative mt-1 text-xs text-blue-50">
                    Talk to our legal experts now.
                </p>


                <a href="{{ route('employee.legal-help.create') }}"
                   class="relative mt-4 inline-flex w-full items-center justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-600 shadow-sm hover:bg-blue-50 hover:shadow transition">

                    Talk to a Lawyer

                </a>

            </div>


            {{-- How it works --}}
            <div class="mobile-card card-hover flex-1 rounded-xl border border-slate-200 bg-white shadow-sm p-6">

                <div class="mb-2 flex items-center gap-2">

                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        🧭
                    </span>

                    <h3 class="text-sm font-semibold text-slate-800">
                        How It Works
                    </h3>

                </div>


                <ol class="mt-4 space-y-5">


                    <li class="hiw-step flex gap-3">

                        <span class="hiw-num flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white shadow-sm shadow-blue-600/30">
                            1
                        </span>

                        <div>

                            <p class="text-sm font-medium text-slate-700">
                                Submit Support Request
                            </p>

                            <p class="text-xs text-slate-500">
                                Describe your workplace issue and provide the necessary details.
                            </p>

                        </div>

                    </li>


                    <li class="hiw-step flex gap-3">

                        <span class="hiw-num flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600">
                            2
                        </span>

                        <div>

                            <p class="text-sm font-medium text-slate-700">
                                Review & Assign
                            </p>

                            <p class="text-xs text-slate-500">
                                Our team reviews your request and assigns the appropriate expert.
                            </p>

                        </div>

                    </li>


                    <li class="hiw-step flex gap-3">

                        <span class="hiw-num flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600">
                            3
                        </span>

                        <div>

                            <p class="text-sm font-medium text-slate-700">
                                Expert Assistance
                            </p>

                            <p class="text-xs text-slate-500">
                                A workplace support specialist communicates with you and reviews your case.
                            </p>

                        </div>

                    </li>


                    <li class="hiw-step flex gap-3">

                        <span class="hiw-num flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600">
                            4
                        </span>

                        <div>

                            <p class="text-sm font-medium text-slate-700">
                                Guidance & Updates
                            </p>

                            <p class="text-xs text-slate-500">
                                Receive recommendations, updates, and support through the conversation panel.
                            </p>

                        </div>

                    </li>


                    <li class="hiw-step flex gap-3">

                        <span class="hiw-num flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs font-semibold text-green-600">
                            ✓
                        </span>

                        <div>

                            <p class="text-sm font-medium text-slate-700">
                                Issue Resolved
                            </p>

                            <p class="text-xs text-slate-500">
                                Your request is completed and marked as resolved once assistance is provided.
                            </p>

                        </div>

                    </li>


                </ol>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
