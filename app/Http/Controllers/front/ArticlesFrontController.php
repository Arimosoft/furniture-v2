<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Slider;
use Illuminate\Http\Request;

class ArticlesFrontController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.articles.index', compact('articles', 'slider'));
    }

    public function show($id, $link_title)
    {
        $articles = Article::where('id', $id)
            ->where('link_title', $link_title)
            ->firstOrFail();

        $articles->increment('views');

        $slider = Slider::inRandomOrder()->take(1)->get();

        return view('front.articles.edit', compact('articles', 'slider'));
    }
}
