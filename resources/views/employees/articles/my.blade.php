@extends('layouts.app')

@section('content')
<div class="min-h-[calc(100vh-70px)] bg-slate-50 py-8 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('employee.articles.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-blue-600 mb-2">
                    <span>&larr; Back to Articles</span>
                </a>
                <h1 class="text-2xl font-bold text-slate-900">My Articles</h1>
                <p class="text-sm text-slate-600 mt-1">Manage your drafts, pending submissions, and published articles.</p>
            </div>
            <a href="{{ route('employee.articles.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 hover:bg-blue-700 transition">
                <span>+ New Article</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Status Filter Tabs --}}
        <div class="flex flex-wrap items-center gap-2 mb-6">
            @php
                $tabs = [
                    'all'      => 'All (' . ($totalCount ?? 0) . ')',
                    'draft'    => 'Drafts (' . ($counts['draft'] ?? 0) . ')',
                    'pending'  => 'Pending Review (' . ($counts['pending'] ?? 0) . ')',
                    'approved' => 'Approved (' . ($counts['approved'] ?? 0) . ')',
                    'rejected' => 'Rejected (' . ($counts['rejected'] ?? 0) . ')',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('employee.articles.my', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $activeStatus === $key ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($articles as $article)
                @php
                    $badgeClasses = match ($article->status) {
                        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'pending'  => 'bg-amber-50 text-amber-700 border-amber-200',
                        default    => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                    $statusLabel = match ($article->status) {
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'pending'  => 'Pending Review',
                        default    => 'Draft',
                    };
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClasses }}">
                                {{ $statusLabel }}
                            </span>
                            @if ($article->category)
                                <span class="text-xs font-medium text-slate-500">{{ $article->category }}</span>
                            @endif
                            <span class="text-xs text-slate-400">Updated {{ $article->updated_at?->diffForHumans() }}</span>
                        </div>
                        <h2 class="text-base font-bold text-slate-900 truncate">{{ $article->title }}</h2>
                        @if ($article->excerpt)
                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $article->excerpt }}</p>
                        @endif
                        @if ($article->status === 'rejected' && $article->rejection_reason)
                            <p class="text-xs text-rose-600 mt-2">Reason: {{ $article->rejection_reason }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('employee.articles.edit', $article) }}"
                           class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Edit
                        </a>
                        <form action="{{ route('employee.articles.destroy', $article) }}" method="POST"
                              onsubmit="return confirm('Delete this article? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
                    <p class="text-slate-600 text-sm mb-4">You haven't created any articles yet.</p>
                    <a href="{{ route('employee.articles.create') }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-blue-600 text-white text-sm font-semibold px-4 py-2 hover:bg-blue-700 transition">
                        Write your first article
                    </a>
                </div>
            @endforelse
        </div>

        @if (method_exists($articles, 'links'))
            <div class="mt-6">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
