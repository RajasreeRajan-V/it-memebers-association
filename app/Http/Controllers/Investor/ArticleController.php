<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * Investor Articles (read-only hub).
 *
 * Articles are written by Employees (and approved by admin) and are shown
 * in every portal. Investors can read, like and comment, but cannot create
 * articles from this section.
 */
class ArticleController extends Controller
{
    /**
     * Sidebar categories on the index page (slug => label).
     * Same list as the Employee / Freelancer side so articles filter identically.
     */
    private const INDEX_CATEGORIES = [
        'software-development'    => 'Software Development',
        'web-development'         => 'Web Development',
        'mobile-development'      => 'Mobile Development',
        'ui-ux-design'            => 'UI/UX Design',
        'qa-testing'              => 'QA & Testing',
        'devops-cloud'            => 'DevOps & Cloud',
        'data-science'            => 'Data Science',
        'data-analytics'          => 'Data Analytics',
        'artificial-intelligence' => 'Artificial Intelligence',
        'machine-learning'        => 'Machine Learning',
        'cybersecurity'           => 'Cybersecurity',
        'database'                => 'Database Administration',
        'networking'              => 'Networking',
        'system-administration'   => 'System Administration',
        'it-support'              => 'IT Support & Help Desk',
        'project-management'      => 'Project Management',
        'product-management'      => 'Product Management',
        'business-analysis'       => 'Business Analysis',
        'erp-crm'                 => 'ERP & CRM',
        'blockchain'              => 'Blockchain',
        'game-development'        => 'Game Development',
        'iot-embedded'            => 'Embedded Systems & IoT',
        'technical-writing'       => 'Technical Writing',
        'programming-languages'   => 'Programming Languages',
        'frameworks'              => 'Frameworks',
        'apis'                    => 'API Development',
        'open-source'             => 'Open Source',
        'software-architecture'   => 'Software Architecture',
        'career-advice'           => 'Career Advice',
        'interview-preparation'   => 'Interview Preparation',
    ];

    /**
     * Shows all APPROVED articles (including the ones posted by employees).
     */
    public function index(Request $request)
    {
        $tab      = $request->query('tab', 'all');
        $category = $request->query('category');
        $sort     = $request->query('sort', 'latest');
        $search   = trim((string) $request->query('q', ''));

        if (! Schema::hasTable('articles')) {
            return view('investment.articles.index', [
                'articles'         => collect(),
                'categories'       => [],
                'trendingArticles' => collect(),
                'activeTab'        => $tab,
                'activeCategory'   => $category,
                'sort'             => $sort,
                'likedArticleIds'  => [],
            ]);
        }

        $query = Article::query()
            ->with([
                'author',
                // Latest comment first
                'comments' => function ($commentQuery) {
                    $commentQuery
                        ->with('user')
                        ->orderByDesc('created_at')
                        ->orderByDesc('id');
                },
            ])
            ->approved();

        if ($category) {
            $query->where('category_slug', $category);
        }

        // Hero search box and "Popular" chips send ?q=
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($tab === 'trending') {
            $query->orderByDesc('views_count');
        } else {
            match ($sort) {
                'most-viewed' => $query->orderByDesc('views_count'),
                'most-liked'  => $query->orderByDesc('likes_count'),
                default       => $query->latest('published_at'),
            };
        }

        $articles = $query->paginate(5)->withQueryString();

        $likedArticleIds = $request->user()
            ? ArticleLike::where('user_id', $request->user()->id)
                ->whereIn('article_id', $articles->pluck('id'))
                ->pluck('article_id')
                ->all()
            : [];

        $counts = Article::approved()
            ->selectRaw('category_slug, COUNT(*) as total')
            ->groupBy('category_slug')
            ->pluck('total', 'category_slug');

        $categories = [[
            'slug'  => null,
            'label' => 'All Articles',
            'count' => Article::approved()->count(),
        ]];

        foreach (self::INDEX_CATEGORIES as $slug => $label) {
            $categories[] = [
                'slug'  => $slug,
                'label' => $label,
                'count' => (int) ($counts[$slug] ?? 0),
            ];
        }

        $trendingArticles = Article::approved()->orderByDesc('views_count')->take(4)->get();

        return view('investment.articles.index', [
            'articles'         => $articles,
            'categories'       => $categories,
            'trendingArticles' => $trendingArticles,
            'activeTab'        => $tab,
            'activeCategory'   => $category,
            'sort'             => $sort,
            'likedArticleIds'  => $likedArticleIds,
        ]);
    }

    /**
     * JSON for the popup modal on the index page.
     */
    public function show(Request $request, Article $article)
    {
        if (! $request->expectsJson() && ! $request->ajax()) {
            return redirect()->route('investor.articles.index');
        }
        // Only approved articles can be opened (and counted as views).
        abort_unless(Article::approved()->whereKey($article->getKey())->exists(), 404);

        $article->increment('views_count');
        $article->refresh();
        $article->load([
            'author',
            // Latest comment first
            'comments' => function ($commentQuery) {
                $commentQuery
                    ->with('user')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id');
            },
        ]);

        $authorName = is_string($article->author ?? null)
            ? $article->author
            : ($article->author->name ?? 'Unknown Author');

        $currentUserId = $request->user()?->id;

        return response()->json([
            'id'             => $article->id,
            'title'          => $article->title,
            'category'       => $article->category,
            'author_name'    => $authorName,
            'published_at'   => optional($article->published_at)->format('M d, Y'),
            'read_minutes'   => $article->read_minutes ?? 5,
            'views_count'    => $article->views_count,
            'image'          => tln_media_url($article->image),
            'body'           => $article->body,
            'liked'          => $article->isLikedBy($currentUserId),
            'likes_count'    => $article->likes_count,
            'comments_count' => $article->comments_count,
            'comments'       => $article->comments->map(fn ($c) => [
                'id'            => $c->id,
                'user_name'     => $c->user->name ?? 'Unknown User',
                'profile_image' => $c->user?->profilePhotoUrl(),
                'created_at'    => $c->created_at->diffForHumans(),
                'body'       => $c->body,
                // Used by the UI to show the delete icon on the user's own comments
                'is_owner'   => $currentUserId !== null && $c->user_id === $currentUserId,
            ])->values(),
        ]);
    }

    public function toggleLike(Request $request, Article $article)
    {
        $userId   = $request->user()->id;
        $existing = $article->likes()->where('user_id', $userId)->first();

        if ($existing) {
            $existing->delete();
            $article->decrement('likes_count');
            $liked = false;
        } else {
            $article->likes()->create(['user_id' => $userId]);
            $article->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'liked'       => $liked,
            'likes_count' => $article->fresh()->likes_count,
        ]);
    }

    public function storeComment(Request $request, Article $article)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $comment = $article->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $validated['body'],
        ]);

        $article->increment('comments_count');

        if ($request->wantsJson()) {
            $comment->load('user');

            return response()->json([
                'id'             => $comment->id,
                'body'           => $comment->body,
                'user_name'      => $comment->user->name ?? 'Unknown User',
                'created_at'     => $comment->created_at->diffForHumans(),
                'is_owner'       => true,
                'comments_count' => $article->fresh()->comments_count,
            ]);
        }

        return back()->with('success', 'Comment added.');
    }

    public function destroyComment(Request $request, ArticleComment $comment)
    {
        abort_unless($comment->user_id === $request->user()->id, 403);

        $article = $comment->article;
        $comment->delete();
        $article->decrement('comments_count');

        if ($request->wantsJson()) {
            return response()->json(['comments_count' => $article->fresh()->comments_count]);
        }

        return back()->with('success', 'Comment deleted.');
    }
}