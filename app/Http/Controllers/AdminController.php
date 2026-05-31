<?php 


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Article;

class AdminController extends Controller {
    public function index() {
        return view('admin');
    }

    public function store(Request $request) {
        Article::create($request->all());
        return back();
    }

    public function upload(Request $request) {
        $path = $request->file('image')->store('public/images');
        return back();
    }
}