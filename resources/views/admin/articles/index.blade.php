@extends('admin.layout.app')

@section('title', 'Article Approvals')
@section('page-title', 'Article Approvals')
@section('content')

<style>
    /* =========================================
       ARTICLE APPROVALS
    ========================================= */

    .aa-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .aa-page *,
    .aa-page *::before,
    .aa-page *::after {
        box-sizing: border-box;
    }

    /* Header */

    .aa-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 28px;
        text-align: center;
    }

    .aa-header-content {
        width: 100%;
        text-align: center;
    }

    .aa-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
        text-align: center;
    }

    .aa-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .aa-pending {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .aa-pending-count {
        color: #2563eb;
        font-weight: 600;
    }

    /* Alerts */

    .aa-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        line-height: 1.6;
    }

    .aa-alert i {
        margin-top: 3px;
    }

    .aa-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Table */

    .aa-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .aa-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .aa-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .aa-table thead {
        background: #f8fafc;
    }

    .aa-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .aa-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .aa-table tbody tr:last-child td {
        border-bottom: none;
    }

    .aa-table tbody tr {
        transition: background 0.15s ease;
    }

    .aa-table tbody tr:hover {
        background: #fbfdff;
    }

    /* Article */

    .aa-article-title {
        display: block;
        max-width: 290px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* Author */

    .aa-author {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .aa-avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #dbeafe;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .aa-author-name {
        color: #334155;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    /* Category */

    .aa-category {
        display: inline-block;
        max-width: 170px;
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* Date */

    .aa-date {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Status */

    .aa-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .aa-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .aa-status-approved {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .aa-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .aa-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* Action Buttons */

    .aa-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .aa-action-form {
        margin: 0;
    }

    .aa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 7px 11px;
        border: 1px solid transparent;
        border-radius: 6px;
        background: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .aa-btn:focus-visible,
    .aa-reject-input:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .aa-btn-approve {
        border-color: #bbf7d0;
        background: #ffffff;
        color: #166534;
    }

    .aa-btn-approve:hover {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .aa-btn-reject {
        border-color: #fecaca;
        background: #ffffff;
        color: #b91c1c;
    }

    .aa-btn-reject:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    .aa-btn-confirm {
        flex-shrink: 0;
        border-color: #dc2626;
        background: #dc2626;
        color: #ffffff;
    }

    .aa-btn-confirm:hover {
        border-color: #b91c1c;
        background: #b91c1c;
    }

    .aa-reviewed-text {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Rejection Form */

    .aa-reject-form {
        display: flex;
        align-items: center;
        gap: 7px;
        width: 100%;
        min-width: 200px;
        margin-top: 10px;
    }

    .aa-reject-form.hidden {
        display: none;
    }

    .aa-reject-input {
        width: 100%;
        min-width: 100px;
        min-height: 34px;
        padding: 7px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        outline: none;
    }

    .aa-reject-input::placeholder {
        color: #94a3b8;
    }

    .aa-reject-input:focus {
        border-color: #94a3b8;
    }

    /* Empty State */

    .aa-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .aa-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 16px;
        border: 1px solid #e2e8f0;
        border-radius: 50%;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 20px;
    }

    .aa-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .aa-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    /* =========================================
       CUSTOM PAGINATION
    ========================================= */

    .aa-pagination {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 100%;
        margin-top: 22px;
        padding: 0;
        color: #64748b;
        font-size: 13px;
    }

    .aa-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }

    .aa-pagination-info {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .aa-pagination-info strong {
        color: #334155;
        font-weight: 600;
    }

    .aa-pagination-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .aa-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 36px;
        height: 36px;
        padding: 0 11px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #ffffff;
        color: #475569;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: none;
        transition: background 0.2s ease,
                    border-color 0.2s ease,
                    color 0.2s ease;
    }

    .aa-page-link i {
        font-size: 11px;
        line-height: 1;
    }

    .aa-page-link:hover {
        border-color: #2563eb;
        background: #eff6ff;
        color: #2563eb;
        text-decoration: none;
    }

    .aa-page-link.active {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
        cursor: default;
        pointer-events: none;
    }

    .aa-page-link.disabled {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
        pointer-events: none;
    }

    .aa-page-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 36px;
        color: #94a3b8;
        font-size: 13px;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .aa-page {
            padding: 20px 14px;
        }

        .aa-header {
            margin-bottom: 22px;
        }

        .aa-heading {
            font-size: 21px;
        }

        .aa-table th,
        .aa-table td {
            padding: 13px 14px;
        }

        .aa-pagination {
            justify-content: center;
        }
    }

    @media (max-width: 600px) {
        .aa-pagination nav {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .aa-pagination-info {
            text-align: center;
        }

        .aa-pagination-controls {
            justify-content: center;
            gap: 4px;
        }

        .aa-page-link {
            min-width: 34px;
            height: 34px;
            padding: 0 9px;
        }

        .aa-page-link i {
            font-size: 10px;
        }

        .aa-page-ellipsis {
            height: 34px;
        }
    }

    @media (max-width: 480px) {
        .aa-page {
            padding: 16px 10px;
        }

        .aa-heading {
            font-size: 19px;
        }

        .aa-subtitle {
            font-size: 12px;
        }

        .aa-pending {
            padding: 6px 9px;
            font-size: 12px;
        }

        .aa-pagination-controls {
            gap: 3px;
        }

        .aa-page-link {
            min-width: 31px;
            padding: 0 7px;
            font-size: 12px;
        }
    }
</style>

<div class="aa-page">

    {{-- Header --}}
    <div class="aa-header">

        <div class="aa-header-content">
            <h1 class="aa-heading">Article Approvals</h1>

            <p class="aa-subtitle">
                Review submitted articles and manage publication requests.
            </p>
        </div>

        <div class="aa-pending">
            <i class="fa-regular fa-clock"></i>
            <span class="aa-pending-count">{{ $articles->total() }}</span>
            <span>Articles</span>
        </div>

    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="aa-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="aa-alert aa-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Articles Table --}}
    <div class="aa-card">

        <div class="aa-table-wrapper">

            <table class="aa-table">

                <thead>
                    <tr>
                        <th scope="col">Article</th>
                        <th scope="col">Author</th>
                        <th scope="col">Category</th>
                        <th scope="col">Submitted</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($articles as $article)

                        @php
                            $articleStatus = strtolower(
                                trim($article->status ?? 'pending')
                            );
                        @endphp

                        <tr>

                            {{-- Article Title --}}
                            <td>
                                <span class="aa-article-title">
                                    {{ $article->title }}
                                </span>
                            </td>

                            {{-- Author --}}
                            <td>
                                <div class="aa-author">

                                    <span class="aa-avatar">
                                        {{ strtoupper(substr($article->author->name ?? 'U', 0, 1)) }}
                                    </span>

                                    <span class="aa-author-name">
                                        {{ $article->author->name ?? 'Unknown' }}
                                    </span>

                                </div>
                            </td>

                            {{-- Category --}}
                            <td>
                                <span class="aa-category">
                                    {{ $article->category ?: 'Uncategorized' }}
                                </span>
                            </td>

                            {{-- Submitted Date --}}
                            <td>
                                <span class="aa-date">
                                    {{ $article->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- Article Status --}}
                            <td>

                                @if ($articleStatus === 'approved')

                                    <span class="aa-status aa-status-approved">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Approved
                                    </span>

                                @elseif ($articleStatus === 'rejected')

                                    <span class="aa-status aa-status-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Rejected
                                    </span>

                                @elseif ($articleStatus === 'pending')

                                    <span class="aa-status aa-status-pending">
                                        <i class="fa-regular fa-clock"></i>
                                        Pending
                                    </span>

                                @else

                                    <span class="aa-status aa-status-unknown">
                                        {{ ucfirst($articleStatus) }}
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td>

                                @if ($articleStatus === 'pending')

                                    <div class="aa-actions">

                                        {{-- Approve --}}
                                        <form
                                            action="{{ route('admin.articles.approve', $article->id) }}"
                                            method="POST"
                                            class="aa-action-form"
                                            onsubmit="return confirm('Are you sure you want to approve this article?');"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="aa-btn aa-btn-approve"
                                            >
                                                <i class="fa-solid fa-check"></i>
                                                Approve
                                            </button>
                                        </form>

                                        {{-- Reject --}}
                                        <button
                                            type="button"
                                            class="aa-btn aa-btn-reject"
                                            aria-expanded="false"
                                            aria-controls="reject-form-{{ $article->id }}"
                                            onclick="toggleRejectForm(this, 'reject-form-{{ $article->id }}')"
                                        >
                                            <i class="fa-solid fa-xmark"></i>
                                            Reject
                                        </button>

                                    </div>

                                    {{-- Rejection Form --}}
                                    <form
                                        id="reject-form-{{ $article->id }}"
                                        action="{{ route('admin.articles.reject', $article->id) }}"
                                        method="POST"
                                        class="aa-reject-form hidden"
                                    >
                                        @csrf

                                        <input
                                            type="text"
                                            name="reason"
                                            class="aa-reject-input"
                                            placeholder="Reason (optional)"
                                            aria-label="Rejection reason"
                                        >

                                        <button
                                            type="submit"
                                            class="aa-btn aa-btn-confirm"
                                            onclick="return confirm('Are you sure you want to reject this article?');"
                                        >
                                            Confirm
                                        </button>
                                    </form>

                                @else

                                    <span class="aa-reviewed-text">
                                        <i class="fa-solid fa-check-double"></i>
                                        Reviewed
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">

                                <div class="aa-empty">

                                    <div class="aa-empty-icon">
                                        <i class="fa-regular fa-file-lines"></i>
                                    </div>

                                    <h3 class="aa-empty-title">
                                        No articles found
                                    </h3>

                                    <p class="aa-empty-text">
                                        Submitted articles will appear here
                                        when they are available.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Custom Pagination --}}
    @if ($articles->hasPages())

        @php
            $currentPage = $articles->currentPage();
            $lastPage = $articles->lastPage();

            $startPage = max(1, $currentPage - 2);
            $endPage = min($lastPage, $currentPage + 2);
        @endphp

        <div class="aa-pagination">

            <nav aria-label="Article pagination">

                {{-- Results Count --}}
                <p class="aa-pagination-info">
                    Showing
                    <strong>{{ $articles->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $articles->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $articles->total() }}</strong>
                    articles
                </p>

                <div class="aa-pagination-controls">

                    {{-- Previous Page --}}
                    @if ($articles->onFirstPage())

                        <span class="aa-page-link disabled"
                              aria-disabled="true">
                            <i class="fa-solid fa-chevron-left"></i>
                            <span>Previous</span>
                        </span>

                    @else

                        <a
                            href="{{ $articles->previousPageUrl() }}"
                            class="aa-page-link"
                            rel="prev"
                            aria-label="Previous page"
                        >
                            <i class="fa-solid fa-chevron-left"></i>
                            <span>Previous</span>
                        </a>

                    @endif

                    {{-- First Page and Leading Ellipsis --}}
                    @if ($startPage > 1)

                        <a
                            href="{{ $articles->url(1) }}"
                            class="aa-page-link"
                            aria-label="Page 1"
                        >
                            1
                        </a>

                        @if ($startPage > 2)
                            <span class="aa-page-ellipsis"
                                  aria-hidden="true">...</span>
                        @endif

                    @endif

                    {{-- Page Numbers --}}
                    @foreach (range($startPage, $endPage) as $page)

                        @if ($page === $currentPage)

                            <span
                                class="aa-page-link active"
                                aria-current="page"
                                aria-label="Current page, page {{ $page }}"
                            >
                                {{ $page }}
                            </span>

                        @else

                            <a
                                href="{{ $articles->url($page) }}"
                                class="aa-page-link"
                                aria-label="Page {{ $page }}"
                            >
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach

                    {{-- Trailing Ellipsis and Last Page --}}
                    @if ($endPage < $lastPage)

                        @if ($endPage < $lastPage - 1)
                            <span class="aa-page-ellipsis"
                                  aria-hidden="true">...</span>
                        @endif

                        <a
                            href="{{ $articles->url($lastPage) }}"
                            class="aa-page-link"
                            aria-label="Page {{ $lastPage }}"
                        >
                            {{ $lastPage }}
                        </a>

                    @endif

                    {{-- Next Page --}}
                    @if ($articles->hasMorePages())

                        <a
                            href="{{ $articles->nextPageUrl() }}"
                            class="aa-page-link"
                            rel="next"
                            aria-label="Next page"
                        >
                            <span>Next</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>

                    @else

                        <span class="aa-page-link disabled"
                              aria-disabled="true">
                            <span>Next</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>

                    @endif

                </div>

            </nav>

        </div>

    @endif

</div>

<script>
    function toggleRejectForm(button, formId) {
        const form = document.getElementById(formId);

        if (!form) {
            return;
        }

        const isHidden = form.classList.contains('hidden');

        // Close all rejection forms first.
        document.querySelectorAll('.aa-reject-form').forEach(function (item) {
            item.classList.add('hidden');
        });

        document.querySelectorAll('[aria-controls^="reject-form-"]').forEach(function (item) {
            item.setAttribute('aria-expanded', 'false');
        });

        // Open the selected rejection form.
        if (isHidden) {
            form.classList.remove('hidden');
            button.setAttribute('aria-expanded', 'true');

            const input = form.querySelector('input[name="reason"]');

            if (input) {
                input.focus();
            }
        }
    }
</script>

@endsection
