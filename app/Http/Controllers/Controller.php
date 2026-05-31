<?php

namespace App\Http\Controllers;
use App\Models\Article;


    class PageController extends Controller {
    public function home() {
        $articles = Article::latest()->get();
        return view('home', compact('articles'));
    }
}

