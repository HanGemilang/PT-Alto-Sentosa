<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article; 

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(3); 
        return view('pages.articles', compact('articles'));
    }

    public function show($id)
    {
        $articles = Article::findOrFail($id);
        return view('pages.article-detail', compact('articles'));
    }
}