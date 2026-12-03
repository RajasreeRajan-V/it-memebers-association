<?php

namespace App\Observers;

use App\Models\Article;
use App\Services\EmployeeNotifier as N;

/** Article written by an employee and approved: notify students, employees AND mentors. */
class ArticleObserver
{
    public function saved(Article $article): void
    {
        if ($article->status !== 'approved') {
            return;
        }

        $author = is_string($article->author ?? null)
            ? $article->author
            : ($article->author->name ?? 'a member');

        N::broadcast(
            ['employee', 'student', 'mentor'],
            'articles',
            'article_published',
            'New article',
            "New article: {$article->title} by {$author}.",
            'articles',
            [],
            "article:{$article->id}:published",
            ['article_id' => $article->id]
        );
    }
}
