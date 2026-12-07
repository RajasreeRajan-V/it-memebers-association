<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    private const CATEGORIES = [
        'software-development'    => 'Software Development',
        'web-development'         => 'Web Development',
        'mobile-development'      => 'Mobile Development',
        'ui-ux-design'            => 'UI/UX Design',
        'qa-testing'              => 'QA & Testing',
        'devops-cloud'            => 'DevOps & Cloud',
        'data-science'             => 'Data Science',
        'data-analytics'           => 'Data Analytics',
        'artificial-intelligence' => 'Artificial Intelligence',
        'machine-learning'         => 'Machine Learning',
        'cybersecurity'            => 'Cybersecurity',
        'database'                 => 'Database Administration',
        'networking'               => 'Networking',
        'system-administration'    => 'System Administration',
        'it-support'               => 'IT Support & Help Desk',
        'project-management'       => 'Project Management',
        'product-management'       => 'Product Management',
        'business-analysis'        => 'Business Analysis',
        'erp-crm'                  => 'ERP & CRM',
        'blockchain'               => 'Blockchain',
        'game-development'         => 'Game Development',
        'iot-embedded'             => 'Embedded Systems & IoT',
        'technical-writing'        => 'Technical Writing',
        'programming-languages'    => 'Programming Languages',
        'frameworks'               => 'Frameworks',
        'apis'                     => 'API Development',
        'open-source'              => 'Open Source',
        'software-architecture'    => 'Software Architecture',
        'career-advice'            => 'Career Advice',
        'interview-preparation'    => 'Interview Preparation',
    ];


    /*
    |--------------------------------------------------------------------------
    | Article Listing
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $tab      = $request->query('tab', 'all');
        $category = $request->query('category');
        $sort     = $request->query('sort', 'latest');
        $search   = trim((string) $request->query('q', ''));

        /*
        |--------------------------------------------------------------------------
        | If articles table does not exist
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('articles')) {

            return view('mentor.articles.index', [
                'articles'         => collect(),
                'categories'       => $this->categories(false),
                'trendingArticles' => collect(),
                'activeTab'        => $tab,
                'activeCategory'   => $category,
                'sort'             => $sort,
                'search'           => $search,
                'likedArticleIds'  => [],
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Main Article Query
        |--------------------------------------------------------------------------
        */

        $query = Article::query()
            ->with([
                'author',
                'comments.user',
            ])
            ->approved();


        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'title',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'excerpt',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'body',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'category',
                    'like',
                    "%{$search}%"
                );

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Category
        |--------------------------------------------------------------------------
        */

        if ($category) {

            $query->where(
                'category_slug',
                $category
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        if ($tab === 'trending') {

            $query->orderByDesc('views_count');

        } else {

            match ($sort) {

                'most-viewed' => $query
                    ->orderByDesc('views_count'),

                'most-liked' => $query
                    ->orderByDesc('likes_count'),

                default => $query
                    ->orderByDesc('published_at')
                    ->orderByDesc('created_at'),

            };

        }


        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $articles = $query
            ->paginate(4)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Image + Like State
        |--------------------------------------------------------------------------
        */

        $userId = $request->user()
            ? $request->user()->id
            : null;

        $articles->getCollection()->each(function ($article) use ($userId) {

            $article->image_url =
                $this->imageUrl($article->image);

            $article->is_liked =
                $userId
                    ? $article->isLikedBy($userId)
                    : false;

        });


        /*
        |--------------------------------------------------------------------------
        | Liked Article IDs
        |--------------------------------------------------------------------------
        */

        $likedArticleIds = [];

        if ($userId && $articles->count()) {

            $likedArticleIds = ArticleLike::where(
                    'user_id',
                    $userId
                )
                ->whereIn(
                    'article_id',
                    $articles->pluck('id')
                )
                ->pluck('article_id')
                ->all();
        }


        /*
        |--------------------------------------------------------------------------
        | Trending Articles
        |--------------------------------------------------------------------------
        */

        $trendingArticles = Article::approved()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();


        $trendingArticles->each(function ($article) use ($userId) {

            $article->image_url =
                $this->imageUrl($article->image);

            $article->is_liked =
                $userId
                    ? $article->isLikedBy($userId)
                    : false;

        });


        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('mentor.articles.index', [

            'articles' =>
                $articles,

            'categories' =>
                $this->categories(),

            'trendingArticles' =>
                $trendingArticles,

            'activeTab' =>
                $tab,

            'activeCategory' =>
                $category,

            'sort' =>
                $sort,

            'search' =>
                $search,

            'likedArticleIds' =>
                $likedArticleIds,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Show Article
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        Article $article
    ) {
        if (! $request->expectsJson() && ! $request->ajax()) {
            return redirect()->route('mentor.articles.index');
        }

        if (
            isset($article->status) &&
            $article->status !== 'approved'
        ) {
            abort(404);
        }


        /*
        |--------------------------------------------------------------------------
        | Increase Views
        |--------------------------------------------------------------------------
        */

        $article->increment(
            'views_count'
        );

        $article->refresh();


        /*
        |--------------------------------------------------------------------------
        | Load Relationships
        |--------------------------------------------------------------------------
        */

        $article->load([
            'author',
            'comments.user',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Like State
        |--------------------------------------------------------------------------
        */

        $liked = $request->user()
            ? $article->isLikedBy(
                $request->user()->id
            )
            : false;


        /*
        |--------------------------------------------------------------------------
        | JSON Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'id' =>
                $article->id,

            'title' =>
                $article->title,

            'category' =>
                $article->category,

            'author_name' =>
                $this->authorName($article),

            'published_at' =>
                optional(
                    $article->published_at
                )->format('M d, Y'),

            'read_minutes' =>
                $article->read_minutes ?? 5,

            'views_count' =>
                $article->views_count,

            'image' =>
                $this->imageUrl(
                    $article->image
                ),

            'body' =>
                $article->body,

            'liked' =>
                $liked,

            'likes_count' =>
                (int) $article->likes_count,

            'comments_count' =>
                (int) $article->comments_count,

            'comments' =>
                $article->comments
                    ->map(
                        fn ($c) =>
                        $this->commentPayload($c)
                    )
                    ->values(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Like / Unlike
    |--------------------------------------------------------------------------
    */

    public function toggleLike(
        Request $request,
        Article $article
    ) {

        $userId =
            $request->user()->id;


        /*
        |--------------------------------------------------------------------------
        | Check Existing Like
        |--------------------------------------------------------------------------
        */

        $existing =
            $article->likes()
                ->where(
                    'user_id',
                    $userId
                )
                ->first();


        /*
        |--------------------------------------------------------------------------
        | Unlike
        |--------------------------------------------------------------------------
        */

        if ($existing) {

            $existing->delete();

            $article->decrement(
                'likes_count'
            );

            $liked = false;

        }

        /*
        |--------------------------------------------------------------------------
        | Like
        |--------------------------------------------------------------------------
        */

        else {

            $article->likes()->create([

                'user_id' =>
                    $userId,

            ]);

            $article->increment(
                'likes_count'
            );

            $liked = true;
        }


        /*
        |--------------------------------------------------------------------------
        | Fresh Count
        |--------------------------------------------------------------------------
        */

        $article->refresh();

        $likesCount =
            max(
                0,
                (int) $article->likes_count
            );


        /*
        |--------------------------------------------------------------------------
        | JSON
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'liked' =>
                $liked,

            'likes_count' =>
                $likesCount,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Store Comment
    |--------------------------------------------------------------------------
    */

    public function storeComment(
        Request $request,
        Article $article
    ) {

        /*
        |--------------------------------------------------------------------------
        | Validate
        |--------------------------------------------------------------------------
        */

        $validated =
            $request->validate([

                'body' => [
                    'required',
                    'string',
                    'max:1000',
                ],

            ]);


        /*
        |--------------------------------------------------------------------------
        | Create Comment
        |--------------------------------------------------------------------------
        */

        $comment =
            $article->comments()->create([

                'user_id' =>
                    $request->user()->id,

                'body' =>
                    $validated['body'],

            ]);


        /*
        |--------------------------------------------------------------------------
        | Increase Comment Count
        |--------------------------------------------------------------------------
        */

        $article->increment(
            'comments_count'
        );


        /*
        |--------------------------------------------------------------------------
        | Load User
        |--------------------------------------------------------------------------
        */

        $comment->load('user');


        /*
        |--------------------------------------------------------------------------
        | Fresh Article Count
        |--------------------------------------------------------------------------
        */

        $article->refresh();


        /*
        |--------------------------------------------------------------------------
        | JSON Response
        |--------------------------------------------------------------------------
        */

        return response()->json(

            $this->commentPayload(
                $comment
            )
            +
            [

                'is_owner' =>
                    true,

                'comments_count' =>
                    (int) $article->comments_count,

            ]

        );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Comment
    |--------------------------------------------------------------------------
    */

    public function destroyComment(
        Request $request,
        ArticleComment $comment
    ) {

        /*
        |--------------------------------------------------------------------------
        | Only Comment Owner
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $comment->user_id ===
            $request->user()->id,
            403
        );


        /*
        |--------------------------------------------------------------------------
        | Get Article
        |--------------------------------------------------------------------------
        */

        $article =
            $comment->article;


        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */

        $comment->delete();


        /*
        |--------------------------------------------------------------------------
        | Decrease Count
        |--------------------------------------------------------------------------
        */

        $article->decrement(
            'comments_count'
        );

        $article->refresh();


        /*
        |--------------------------------------------------------------------------
        | JSON Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'comments_count' =>
                max(
                    0,
                    (int) $article->comments_count
                ),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Get Comments
    |--------------------------------------------------------------------------
    */

    public function comments(
        Article $article
    ) {

        $article->load(
            'comments.user'
        );


        return response()->json([

            'comments' =>
                $article->comments
                    ->map(
                        fn ($c) =>
                        $this->commentPayload($c)
                    )
                    ->values(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Image URL
    |--------------------------------------------------------------------------
    */

    private function imageUrl(
        ?string $path
    ): ?string {
        return tln_media_url($path);
    }


    /*
    |--------------------------------------------------------------------------
    | Author Name
    |--------------------------------------------------------------------------
    */

    private function authorName(
        Article $article
    ): string {

        return is_string(
            $article->author ?? null
        )

            ? $article->author

            : (
                $article->author->name
                ?? 'Unknown Author'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Comment Payload
    |--------------------------------------------------------------------------
    */

    private function commentPayload(
        $comment
    ): array {

        return [

            'id' =>
                $comment->id,

            'user_name' =>
                $comment->user->name
                ?? 'Unknown User',

            'profile_image' =>
                $comment->user?->profilePhotoUrl(),

            'created_at' =>
                $comment->created_at
                    ->diffForHumans(),

            'body' =>
                $comment->body,

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    private function categories(
        bool $withCounts = true
    ): array {

        $counts =
            $withCounts

                ? Article::approved()
                    ->selectRaw(
                        'category_slug, COUNT(*) as total'
                    )
                    ->groupBy(
                        'category_slug'
                    )
                    ->pluck(
                        'total',
                        'category_slug'
                    )

                : collect();


        $categories = [

            [

                'slug' =>
                    null,

                'label' =>
                    'All Articles',

                'count' =>
                    $withCounts
                        ? Article::approved()->count()
                        : 0,

            ],

        ];


        foreach (
            self::CATEGORIES
            as $slug => $label
        ) {

            $categories[] = [

                'slug' =>
                    $slug,

                'label' =>
                    $label,

                'count' =>
                    (int) (
                        $counts[$slug]
                        ?? 0
                    ),

            ];

        }


        return $categories;
    }
}