<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;

class HomeController extends Controller
{
    public function index()
    {
        $featuredGames = Game::featured()
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
            
        $onSaleGames = Game::onSale()
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
            
        $newReleases = Game::with(['genre', 'platform'])
            ->orderBy('release_year', 'desc')
            ->take(6)
            ->get();
            
        return view('home', compact('featuredGames', 'onSaleGames', 'newReleases'));
    }
    
    public function about()
    {
        return view('about');
    }
    
    public function contact()
    {
        return view('contact');
    }
    
    public function dashboard()
    {
        // For now, simple admin check
        if (!auth()->check()) {
            return redirect('/');
        }
        
        $stats = [
            'total_games' => Game::count(),
            'total_genres' => Genre::count(),
            'total_platforms' => Platform::count(),
            'games_in_stock' => Game::where('stock_quantity', '>', 0)->count(),
            'games_on_sale' => Game::where('is_on_sale', true)->count(),
            'featured_games' => Game::where('is_featured', true)->count(),
        ];
        
        $recentGames = Game::with(['genre', 'platform'])
            ->latest()
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentGames'));
    }
}