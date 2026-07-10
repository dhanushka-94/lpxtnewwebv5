<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $categorySections = \App\Services\PerformanceCacheService::getHomepageProductsByCategory(5);

        return view('home', compact('categorySections'));
    }
}
