<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $promotionProducts = \App\Services\PerformanceCacheService::getPromotionProducts(null, 8);

        // Get cached categories (limited to 6 for homepage)
        $categories = \App\Services\PerformanceCacheService::getNavigationCategories()->take(6);

        // Get cached latest products
        $latestProducts = \App\Services\PerformanceCacheService::getLatestProducts(4);

        return view('home', compact('promotionProducts', 'categories', 'latestProducts'));
    }
}
