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
        $featuredGames = Game::where('is_featured', true)
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
            
        $onSaleGames = Game::where('is_on_sale', true)
            ->with(['genre', 'platform'])
            ->latest()
            ->take(6)
            ->get();
        
        // Add new releases (simplified - just get latest games)
        $newReleases = Game::with(['genre', 'platform'])
            ->latest()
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
        // No auth check needed - middleware handles it
        $totalGames = Game::count();
        $gamesInStock = Game::where('stock_quantity', '>', 0)->count();
        $gamesOnSale = Game::where('is_on_sale', true)->count();
        
        return view('admin.dashboard', compact('totalGames', 'gamesInStock', 'gamesOnSale'));
    }
}