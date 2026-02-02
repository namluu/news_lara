<?php
namespace App\Http\Controllers;

use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $firstHotArticle = Article::where('hot_first', 1)->first();
        $secondHotArticles = Article::where('hot_second', 1)->take(2)->get();

        return view('home', [
            'firstHotArticle' => $firstHotArticle,
            'secondHotArticles' => $secondHotArticles,
        ]);
    }
}
