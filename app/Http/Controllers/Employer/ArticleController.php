<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Category slug => label.
     */
    private const CATEGORIES = [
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
     * Employer articles hub — read-only and ALWAYS scoped to approved()
     * articles. Employers can browse, like, and comment.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $category = $request->query('category');
        $search = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'latest');

        $query = Article::query()
            ->with([
                'author',
                // newest comments first
                'comments' => fn ($q) => $q->latest()->with('user'),
            ])
            ->approved(); // employers only ever see approved articles

        if ($category) {
            $query->where('category_slug', $category);
        }

        /*
        | SEARCH  (?q=...)
        | matches title, body, author name and category (slug or label)
        */
        if ($search !== '') {
            $like = '%' . addcslashes($search, '\\%_') . '%';

            $matchedSlugs = collect(self::CATEGORIES)
                ->filter(fn ($label) => Str::contains(Str::lower($label), Str::lower($search)))
                ->keys()
                ->all();

            $slugLike = '%' . addcslashes(Str::slug($search), '\\%_') . '%';

            $query->where(function ($q) use ($like, $slugLike, $matchedSlugs) {
                $q->where('title', 'like', $like)
                    ->orWhere('body', 'like', $like)
                    ->orWhere('category_slug', 'like', $slugLike)
                    ->orWhereHas('author', fn ($a) => $a->where('name', 'like', $like));

                if ($matchedSlugs) {
                    $q->orWhereIn('category_slug', $matchedSlugs);
                }
            });
        }

        /*
        | ORDERING
        | The sort dropdown wins. The old ?tab= value is only a fallback
        | when no ?sort= was sent. (Before, "latest" was applied first and
        | the chosen sort only became a tie-breaker, so sorting looked broken.)
        */
        $sortKey = $request->filled('sort')
            ? $sort
            : match ($tab) {
                'trending'       => 'most-viewed',
                'most-liked'     => 'most-liked',
                'most-commented' => 'most-commented',
                default          => 'latest',
            };

        match ($sortKey) {
            'most-viewed'    => $query->orderByDesc('views_count'),
            'most-liked'     => $query->orderByDesc('likes_count'),
            'most-commented' => $query->orderByDesc('comments_count'),
            default          => $query->latest('published_at'),
        };

        $query->orderByDesc('id'); // stable order for equal values

        $sort = in_array($sortKey, ['latest', 'most-viewed', 'most-liked', 'most-commented'], true)
            ? $sortKey
            : 'latest';

        // fragment() makes every pagination link jump back to the article list
        $articles = $query->paginate(5)->withQueryString()->fragment('browse-articles');

        $likedArticleIds = $request->user()
            ? ArticleLike::where('user_id', $request->user()->id)
                ->whereIn('article_id', $articles->pluck('id'))
                ->pluck('article_id')
                ->all()
            : [];

        // One grouped query instead of 31 separate count queries.
        $counts = Article::approved()
            ->selectRaw('category_slug, COUNT(*) as total')
            ->groupBy('category_slug')
            ->pluck('total', 'category_slug');

        $categories = [
            [
                'slug'  => null,
                'label' => 'All Articles',
                'count' => Article::approved()->count(),
            ],
        ];

        foreach (self::CATEGORIES as $slug => $label) {
            $categories[] = [
                'slug'  => $slug,
                'label' => $label,
                'count' => (int) ($counts[$slug] ?? 0),
            ];
        }

        $trendingArticles = Article::approved()->orderByDesc('views_count')->take(4)->get();

        return view('employers.articles.index', [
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
     * Single article data — used ONLY by the popup modal on the index page.
     * Always returns JSON. Only ever serves approved articles.
     */
    public function show(Request $request, Article $article)
    {
        if (! $request->expectsJson() && ! $request->ajax()) {
            return redirect()->route('employer.articles.index');
        }
        abort_unless($article->status === 'approved', 404);

        $article->increment('views_count');
        $article->refresh();

        $article->load([
            'author',
            // newest comments first
            'comments' => fn ($q) => $q->latest()->with('user'),
        ]);

        $liked = $article->isLikedBy($request->user()?->id);

        $authorName = is_string($article->author ?? null)
            ? $article->author
            : ($article->author->name ?? 'Unknown Author');

        /*
        |--------------------------------------------------------------------------
        | Correct image URL for subdirectory installation
        |--------------------------------------------------------------------------
        */
        $imageUrl = tln_media_url($article->image);

        return response()->json([
            'id'             => $article->id,
            'title'          => $article->title,
            'category'       => $article->category,
            'author_name'    => $authorName,
            'published_at'   => optional($article->published_at)->format('M d, Y'),
            'read_minutes'   => $article->read_minutes ?? 5,
            'views_count'    => $article->views_count,
            'image'          => $imageUrl,
            'body'           => $article->body,
            'liked'          => $liked,
            'likes_count'    => $article->likes_count,
            'comments_count' => $article->comments_count,
            'comments'       => $article->comments->map(fn ($c) => [
                'id'            => $c->id,
                'article_id'    => $article->id,
                'user_name'     => $c->user->name ?? 'Unknown User',
                'profile_image' => $c->user?->profilePhotoUrl(),
                'created_at'    => $c->created_at->diffForHumans(),
                'body'       => $c->body,
                // only the comment's author sees the delete button
                'is_owner'   => $request->user() && (int) $c->user_id === (int) $request->user()->id,
            ])->values(),
        ]);
    }

    public function toggleLike(Request $request, Article $article)
    {
        abort_unless($article->status === 'approved', 404);

        $userId = $request->user()->id;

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
        abort_unless($article->status === 'approved', 404);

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
                'article_id'     => $article->id,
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
        // only the author of the comment can delete it
        abort_unless((int) $comment->user_id === (int) $request->user()->id, 403);

        $article = $comment->article;
        $comment->delete();

        // keep the counter in sync (never below zero)
        if ($article->comments_count > 0) {
            $article->decrement('comments_count');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'deleted'        => true,
                'comments_count' => $article->fresh()->comments_count,
            ]);
        }

        return back()->with('success', 'Comment deleted.');
    }
}