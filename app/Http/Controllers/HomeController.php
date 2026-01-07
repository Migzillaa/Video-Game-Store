<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Get featured games for homepage
        $featuredGames = Game::featured()
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
            
        // Get games on sale
        $onSaleGames = Game::onSale()
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
            
        // Get new releases
        $newReleases = Game::with(['genre', 'platform'])
            ->orderBy('release_year', 'desc')
            ->take(6)
            ->get();
            
        return view('home', compact('featuredGames', 'onSaleGames', 'newReleases'));
    }
    
    /**
     * Display the about page.
     */
    public function about()
    {
        return view('about');
    }
    
    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('contact');
    }
    
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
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