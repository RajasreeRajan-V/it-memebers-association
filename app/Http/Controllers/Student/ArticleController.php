<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Category slug => label.
     */
    private function categoryList(): array
    {
        return [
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
    }

    private function categories(): array
    {
        $categories = [
            [
                'slug'  => null,
                'label' => 'All Articles',
                'count' => Article::approved()->count(),
            ],
        ];

        foreach ($this->categoryList() as $slug => $label) {
            $categories[] = [
                'slug'  => $slug,
                'label' => $label,
                'count' => Article::approved()->where('category_slug', $slug)->count(),
            ];
        }

        return $categories;
    }

    /**
     * Turn whatever is stored in articles.image into a URL that works
     * even when the app lives in a sub-folder (e.g. localhost/myapp/public).
     */
    private function imageUrl(?string $path): ?string
    {
        return tln_media_url($path);
    }

    public function index(Request $request)
    {
        $tab      = $request->query('tab', 'all');
        $category = $request->query('category');
        $sort     = $request->query('sort', 'latest');
        $search   = trim((string) $request->query('q', ''));

        if (! Schema::hasTable('articles')) {
            return view('students.articles.index', [
                'articles'         => collect(),
                'categories'       => array_merge(
                    [['slug' => null, 'label' => 'All Articles', 'count' => 0]],
                    collect($this->categoryList())
                        ->map(fn ($label, $slug) => ['slug' => $slug, 'label' => $label, 'count' => 0])
                        ->values()
                        ->all()
                ),
                'trendingArticles' => collect(),
                'totalViews'       => 0,
                'activeTab'        => $tab,
                'activeCategory'   => $category,
                'sort'             => $sort,
                'search'           => $search,
                'likedArticleIds'  => [],
            ]);
        }

        $query = Article::query()
            ->with(['author', 'comments.user'])
            ->approved();

        // Search
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('body', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        // Category
        if ($category) {
            $query->where('category_slug', $category);
        }

        // Tab / sort
        if ($tab === 'trending') {
            $query->orderByDesc('views_count');
        } else {
            match ($sort) {
                'most-viewed' => $query->orderByDesc('views_count'),
                'most-liked'  => $query->orderByDesc('likes_count'),
                default       => $query->orderByDesc('published_at')->orderByDesc('created_at'),
            };
        }

        $articles = $query->paginate(4)->withQueryString();

        // Fix image URLs for the list
        $articles->getCollection()->each(function ($a) {
            $a->setAttribute('image', $this->imageUrl($a->image));
        });

        $likedArticleIds = [];
        if ($request->user() && $articles->count()) {
            $likedArticleIds = ArticleLike::where('user_id', $request->user()->id)
                ->whereIn('article_id', $articles->pluck('id'))
                ->pluck('article_id')
                ->all();
        }

        $trendingArticles = Article::approved()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $trendingArticles->each(function ($a) {
            $a->setAttribute('image', $this->imageUrl($a->image));
        });

        return view('students.articles.index', [
            'articles'         => $articles,
            'categories'       => $this->categories(),
            'trendingArticles' => $trendingArticles,
            'totalViews'       => (int) Article::approved()->sum('views_count'),
            'activeTab'        => $tab,
            'activeCategory'   => $category,
            'sort'             => $sort,
            'search'           => $search,
            'likedArticleIds'  => $likedArticleIds,
        ]);
    }

    /**
     * Single article data — used ONLY by the popup modal. Always JSON.
     */
    public function show(Request $request, Article $article)
    {
        if (! $request->expectsJson() && ! $request->ajax()) {
            return redirect()->route('student.articles.index');
        }
        abort_unless($article->status === 'approved', 404);

        $article->increment('views_count');
        $article->refresh();
        $article->load(['author', 'comments.user']);

        $liked = $article->isLikedBy($request->user()?->id);

        $authorName = is_string($article->author ?? null)
            ? $article->author
            : ($article->author->name ?? 'Unknown Author');

        return response()->json([
            'id'             => $article->id,
            'title'          => $article->title,
            'category'       => $article->category,
            'author_name'    => $authorName,
            'published_at'   => optional($article->published_at)->format('M d, Y'),
            'read_minutes'   => $article->read_minutes ?? 5,
            'views_count'    => $article->views_count,
            'image'          => $this->imageUrl($article->image),
            'body'           => $article->body,
            'liked'          => (bool) $liked,
            'likes_count'    => $article->likes_count,
            'comments_count' => $article->comments_count,
            'comments'       => $article->comments->sortByDesc('created_at')->map(fn ($c) => [
                'id'            => $c->id,
                'user_name'     => $c->user->name ?? 'Unknown User',
                'profile_image' => $c->user?->profilePhotoUrl(),
                'created_at'    => $c->created_at->diffForHumans(),
                'body'       => $c->body,
                'can_delete' => (int) $c->user_id === (int) $request->user()->id,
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
            $liked = false;
        } else {
            $article->likes()->create(['user_id' => $userId]);
            $liked = true;
        }

        // Recount from DB so the number can never drift or go negative
        $article->forceFill(['likes_count' => $article->likes()->count()])->save();

        return response()->json([
            'liked'       => $liked,
            'likes_count' => $article->likes_count,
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

        $article->forceFill(['comments_count' => $article->comments()->count()])->save();

        $comment->load('user');

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'id'             => $comment->id,
                'body'           => $comment->body,
                'user_name'      => $comment->user->name ?? 'Unknown User',
                'created_at'     => $comment->created_at->diffForHumans(),
                'is_owner'       => true,
                'can_delete'     => true,
                'comments_count' => $article->comments_count,
            ]);
        }

        return back()->with('success', 'Comment added.');
    }

    public function destroyComment(Request $request, Article $article, ArticleComment $comment)
    {
        abort_unless((int) $comment->article_id === (int) $article->id, 404);
        abort_unless((int) $comment->user_id === (int) $request->user()->id, 403); // only the author can delete

        $comment->delete();

        $article->forceFill(['comments_count' => $article->comments()->count()])->save();

        return response()->json([
            'success'        => true,
            'comments_count' => $article->comments_count,
        ]);
    }
}