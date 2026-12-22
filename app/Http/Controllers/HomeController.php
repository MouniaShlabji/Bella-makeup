<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        $featuredProducts = \App\Models\Product::where('is_feature', true)->get();
        return view('site.home', compact('categories', 'featuredProducts'));
    }

}
