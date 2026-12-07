<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Resolve the logged-in user's ID.
     *
     * `member.auth` may use a different guard than the default one,
     * so $request->user() can be null. Fall back to auth()->id().
     */
    private function currentUserId(Request $request): ?int
    {
        $id = $request->user()?->id ?? auth()->id();

        return $id !== null ? (int) $id : null;
    }

    /**
     * Employee Articles Hub
     *
     * Only APPROVED articles are displayed.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $category = $request->query('category');
        $sort = $request->query('sort', 'latest');
        $search = trim($request->query('q', ''));

        /*
        |--------------------------------------------------------------------------
        | If articles table doesn't exist
        |--------------------------------------------------------------------------
        */
        if (!Schema::hasTable('articles')) {
            return view('employees.articles.index', [
                'articles'         => collect(),
                'categories'       => $this->categories(),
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
                'comments' => function ($commentQuery) {
                    $commentQuery
                        ->with('user')
                        ->orderByDesc('created_at')
                        ->orderByDesc('id');
                },
            ])
            ->approved();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('body', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Category Filter
        |--------------------------------------------------------------------------
        */
        if ($category) {
            $query->where('category_slug', $category);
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
                'most-viewed' => $query->orderByDesc('views_count'),

                'most-liked' => $query->orderByDesc('likes_count'),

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
            ->paginate(6)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Liked Articles
        |--------------------------------------------------------------------------
        */
        $likedArticleIds = [];
        $userId = $this->currentUserId($request);

        if ($userId && $articles->count()) {

            $likedArticleIds = \App\Models\ArticleLike::where('user_id', $userId)
                ->whereIn('article_id', $articles->pluck('id'))
                ->pluck('article_id')
                ->all();
        }

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */
        $categories = $this->categories();

        /*
        |--------------------------------------------------------------------------
        | Trending Articles
        |--------------------------------------------------------------------------
        */
        $trendingArticles = Article::query()
            ->approved()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | View
        |--------------------------------------------------------------------------
        */
        return view('employees.articles.index', [
            'articles'         => $articles,
            'categories'       => $categories,
            'trendingArticles' => $trendingArticles,
            'activeTab'        => $tab,
            'activeCategory'   => $category,
            'sort'             => $sort,
            'search'           => $search,
            'likedArticleIds'  => $likedArticleIds,
        ]);
    }

    /**
     * Full slug => label list of article categories.
     */
    private function categoryList(): array
    {
        return [
            'software-development' => 'Software Development',
            'web-development' => 'Web Development',
            'mobile-development' => 'Mobile Development',
            'ui-ux-design' => 'UI/UX Design',
            'qa-testing' => 'QA & Testing',
            'devops-cloud' => 'DevOps & Cloud',
            'data-science' => 'Data Science',
            'data-analytics' => 'Data Analytics',
            'artificial-intelligence' => 'Artificial Intelligence',
            'machine-learning' => 'Machine Learning',
            'cybersecurity' => 'Cybersecurity',
            'database' => 'Database Administration',
            'networking' => 'Networking',
            'system-administration' => 'System Administration',
            'it-support' => 'IT Support & Help Desk',
            'project-management' => 'Project Management',
            'product-management' => 'Product Management',
            'business-analysis' => 'Business Analysis',
            'erp-crm' => 'ERP & CRM',
            'blockchain' => 'Blockchain',
            'game-development' => 'Game Development',
            'iot-embedded' => 'Embedded Systems & IoT',
            'technical-writing' => 'Technical Writing',
            'programming-languages' => 'Programming Languages',
            'frameworks' => 'Frameworks',
            'apis' => 'API Development',
            'open-source' => 'Open Source',
            'software-architecture' => 'Software Architecture',
            'career-advice' => 'Career Advice',
            'interview-preparation' => 'Interview Preparation',
        ];
    }

    /**
     * Article Categories (with counts)
     */
    private function categories(): array
    {
        $categories = [
            [
                'slug' => null,
                'label' => 'All Articles',
                'count' => Article::approved()->count(),
            ],
        ];

        foreach ($this->categoryList() as $slug => $label) {
            $categories[] = [
                'slug' => $slug,
                'label' => $label,
                'count' => Article::approved()
                    ->where('category_slug', $slug)
                    ->count(),
            ];
        }

        return $categories;
    }

    /**
     * Create Article
     */
    public function create()
    {
        $categoryOptions = [
            'software-development' => 'Software Development',
            'web-development' => 'Web Development',
            'mobile-development' => 'Mobile Development',
            'ui-ux-design' => 'UI/UX Design',
            'qa-testing' => 'QA & Testing',
            'devops-cloud' => 'DevOps & Cloud',
            'data-science' => 'Data Science',
            'data-analytics' => 'Data Analytics',
            'artificial-intelligence' => 'Artificial Intelligence',
            'machine-learning' => 'Machine Learning',
            'cybersecurity' => 'Cybersecurity',
            'database' => 'Database Administration',
            'networking' => 'Networking',
            'project-management' => 'Project Management',
            'product-management' => 'Product Management',
            'business-analysis' => 'Business Analysis',
            'blockchain' => 'Blockchain',
            'iot-embedded' => 'Embedded Systems & IoT',
            'programming-languages' => 'Programming Languages',
            'frameworks' => 'Frameworks',
            'apis' => 'API Development',
            'open-source' => 'Open Source',
            'software-architecture' => 'Software Architecture',
            'career-advice' => 'Career Advice',
            'interview-preparation' => 'Interview Preparation',
        ];

        return view(
            'employees.articles.create',
            compact('categoryOptions')
        );
    }

    /**
     * Store Article
     *
     * New employee articles always start as pending.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'category_slug' => [
                'required',
                'string',
                'max:100',
            ],

            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],

            'body' => [
                'required',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'max:4096',
            ],

            'read_minutes' => [
                'nullable',
                'integer',
                'min:1',
                'max:120',
            ],
        ]);

        $categoryLabels = $this->categoryList();

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageOptimizer::storeOptimized(
                $request->file('image'),
                'articles',
                'public'
            );
        }

        Article::create([
            'title' => $validated['title'],

            'slug' => Str::slug($validated['title'])
                . '-'
                . uniqid(),

            'excerpt' => $validated['excerpt']
                ?? Str::limit(
                    strip_tags($validated['body']),
                    160
                ),

            'body' => $validated['body'],

            'image' => $imagePath
                ? Storage::url($imagePath)
                : null,

            'category' => $categoryLabels[
                $validated['category_slug']
            ] ?? $validated['category_slug'],

            'category_slug' => $validated['category_slug'],

            'read_minutes' => $validated['read_minutes'] ?? 5,

            'user_id' => $this->currentUserId($request),

            'published_at' => null,

            'status' => $request->input('action') === 'draft' ? 'draft' : 'pending',
        ]);

        $msg = $request->input('action') === 'draft'
            ? 'Your article draft was saved.'
            : 'Your article was submitted and is awaiting admin approval.';

        return redirect()
            ->route('employee.articles.my')
            ->with('success', $msg);
    }

    /**
     * List the authenticated employee's own articles (draft, pending, approved, rejected).
     */
    public function myArticles(Request $request)
    {
        $userId = $this->currentUserId($request);
        $status = $request->query('status', 'all');

        $query = Article::query()
            ->where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        if (in_array($status, ['draft', 'pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $articles = $query->paginate(10)->withQueryString();

        $counts = Article::query()
            ->where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('employees.articles.my', [
            'articles'     => $articles,
            'activeStatus' => $status,
            'counts'       => $counts,
            'totalCount'   => $counts->sum(),
        ]);
    }

    /**
     * Show edit form for an owned article.
     */
    public function edit(Request $request, Article $article)
    {
        $this->authorizeOwner($request, $article);

        $categoryOptions = $this->categoryList();

        return view('employees.articles.create', compact('categoryOptions', 'article'));
    }

    /**
     * Update an owned article.
     */
    public function update(Request $request, Article $article)
    {
        $this->authorizeOwner($request, $article);

        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'category_slug' => ['required', 'string', 'max:100'],
            'excerpt'       => ['nullable', 'string', 'max:500'],
            'body'          => ['required', 'string'],
            'image'         => ['nullable', 'image', 'max:4096'],
            'read_minutes'  => ['nullable', 'integer', 'min:1', 'max:120'],
        ]);

        $categoryLabels = $this->categoryList();
        $imageUrl = $article->image;

        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageOptimizer::storeOptimized(
                $request->file('image'),
                'articles',
                'public'
            );
            $imageUrl = Storage::url($imagePath);
        }

        $newStatus = $request->input('action') === 'draft' ? 'draft' : 'pending';

        $article->update([
            'title'         => $validated['title'],
            'excerpt'       => $validated['excerpt'] ?? Str::limit(strip_tags($validated['body']), 160),
            'body'          => $validated['body'],
            'image'         => $imageUrl,
            'category'      => $categoryLabels[$validated['category_slug']] ?? $validated['category_slug'],
            'category_slug' => $validated['category_slug'],
            'read_minutes'  => $validated['read_minutes'] ?? 5,
            'status'        => $newStatus,
            'published_at'  => null,
        ]);

        return redirect()
            ->route('employee.articles.my')
            ->with('success', $newStatus === 'draft' ? 'Draft updated.' : 'Article updated and submitted for review.');
    }

    /**
     * Delete an owned article.
     */
    public function destroy(Request $request, Article $article)
    {
        $this->authorizeOwner($request, $article);

        $article->comments()->delete();
        $article->likes()->delete();
        $article->delete();

        return redirect()
            ->route('employee.articles.my')
            ->with('success', 'Article deleted.');
    }

    /**
     * Ensure the current user owns the given article.
     */
    private function authorizeOwner(Request $request, Article $article): void
    {
        $userId = $this->currentUserId($request);
        if (!$userId || (int) $article->user_id !== $userId) {
            abort(403, 'You do not have permission to modify this article.');
        }
    }

    /**
     * Article popup JSON
     */
    public function show(Request $request, Article $article)
    {
        if (! $request->expectsJson() && ! $request->ajax()) {
            return redirect()->route('employee.articles.index');
        }
        /*
        |--------------------------------------------------------------------------
        | Only approved articles can be opened
        |--------------------------------------------------------------------------
        */
        if (
            isset($article->status)
            && $article->status !== 'approved'
        ) {
            abort(404);
        }

        $article->increment('views_count');

        $article->refresh();

        $article->load([
            'author',
            'comments' => function ($commentQuery) {
                $commentQuery
                    ->with('user')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id');
            },
        ]);

        $userId = $this->currentUserId($request);

        $liked = $userId
            ? $article->isLikedBy($userId)
            : false;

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
            'id' => $article->id,

            'title' => $article->title,

            'category' => $article->category,

            'author_name' => $authorName,

            'published_at' => optional(
                $article->published_at
            )->format('M d, Y'),

            'read_minutes' => $article->read_minutes ?? 5,

            'views_count' => $article->views_count,

            'image' => $imageUrl,

            'body' => $article->body,

            'liked' => $liked,

            'likes_count' => $article->likes_count,

            'comments_count' => $article->comments_count,

            'comments' => $article->comments->map(function ($comment) use ($userId) {
                $commentUser = $comment->user;

                return [
                    'id' => $comment->id,
                    'article_id' => $comment->article_id,
                    'user_name' => $commentUser->name ?? 'Unknown User',
                    'user_role' => $this->commentUserRole($commentUser),
                    'profile_image' => $this->commentUserImage($commentUser),
                    'created_at' => optional($comment->created_at)->diffForHumans(),
                    'body' => $comment->body,
                    'is_owner' => $userId !== null
                        && (int) $comment->user_id === $userId,
                    'delete_url' => route(
                        'employee.articles.comments.destroy',
                        $comment->id
                    ),
                ];
            })->values(),
        ]);
    }

    /**
     * Like / Unlike
     */
    public function toggleLike(
        Request $request,
        Article $article
    ) {
        $userId = $this->currentUserId($request);

        abort_unless($userId, 401);

        $existing = $article
            ->likes()
            ->where('user_id', $userId)
            ->first();

        if ($existing) {

            $existing->delete();

            $article->decrement('likes_count');

            $liked = false;

        } else {

            $article->likes()->create([
                'user_id' => $userId,
            ]);

            $article->increment('likes_count');

            $liked = true;
        }

        return response()->json([
            'liked' => $liked,

            'likes_count' =>
                $article->fresh()->likes_count,
        ]);
    }

    /**
     * Store Comment
     */
    public function storeComment(
        Request $request,
        Article $article
    ) {
        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $userId = $this->currentUserId($request);

        abort_unless($userId, 401);

        $comment = $article
            ->comments()
            ->create([
                'user_id' => $userId,
                'body' => $validated['body'],
            ]);

        $article->increment('comments_count');

        $comment->load('user');

        if ($request->wantsJson()) {

            return response()->json([
                'id' => $comment->id,

                'article_id' => $article->id,

                'body' => $comment->body,

                'user_name' => $comment->user->name ?? 'Unknown User',

                'user_role' => $this->commentUserRole($comment->user),

                'profile_image' => $this->commentUserImage($comment->user),

                'created_at' => $comment->created_at->diffForHumans(),

                'is_owner' => true,

                'delete_url' => route(
                    'employee.articles.comments.destroy',
                    $comment->id
                ),

                'comments_count' => $article->fresh()->comments_count,
            ]);
        }

        return back()->with(
            'success',
            'Comment added.'
        );
    }

    /**
     * Return a readable category label from the user's role.
     */
    private function commentUserRole($user): string
    {
        $role = strtolower(trim((string) ($user->role ?? 'member')));

        return match ($role) {
            'employee' => 'Employee',
            'student' => 'Student',
            'employer' => 'Employer',
            'freelancer' => 'Freelancer',
            'mentor' => 'Mentor',
            'investor' => 'Investor',
            default => ucfirst($role),
        };
    }

    /**
     * Return the user's profile image URL.
     *
     * The User model supplied for this update does not list an image
     * field in $fillable. This reads profile_image only if it exists
     * as a stored User attribute.
     */
    private function commentUserImage($user): ?string
    {
        if (!$user) {
            return null;
        }

        $image = $user->getAttribute('profile_image');

        if (empty($image)) {
            return null;
        }

        return function_exists('tln_media_url')
            ? tln_media_url($image)
            : asset(ltrim($image, '/'));
    }

    /**
     * Delete Comment
     */
    public function destroyComment(
        Request $request,
        \App\Models\ArticleComment $comment
    ) {
        $userId = $this->currentUserId($request);

        abort_unless(
            $userId !== null && (int) $comment->user_id === $userId,
            403
        );

        $article = $comment->article;

        $comment->delete();

        $article->decrement('comments_count');

        if ($request->wantsJson()) {

            return response()->json([
                'comments_count' =>
                    $article->fresh()->comments_count,
            ]);
        }

        return back()->with(
            'success',
            'Comment deleted.'
        );
    }
}