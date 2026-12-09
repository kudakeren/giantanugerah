<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        return view('pages.articles', ['articles' => Article::published()->paginate(9)->withQueryString()]);
    }

    public function show(Article $article)
    {
        abort_unless($article->active && $article->published_at && $article->published_at->isPast(), 404);

        return view('pages.article', [
            'article' => $article,
            'others' => Article::published()->where('id', '!=', $article->id)->limit(3)->get(),
        ]);
    }
}
