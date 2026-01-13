<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\Request;
use App\Rules\GameExistsInApi;
use App\Services\RawgApiService;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
        /**
         * Display a listing of the resource.
         */
        public function index(Request $request)
        {
            $query = Game::with(['genre', 'platform']);
            
            // Apply filters if provided
            if ($request->filled('search')) {
                $query->search($request->search);
            }
            
            if ($request->filled('genre')) {
                // Check if it's a slug or ID
                if (is_numeric($request->genre)) {
                    $query->where('genre_id', $request->genre);
                } else {
                    $query->byGenre($request->genre);
                }
            }
            
            if ($request->filled('platform')) {
                // Check if it's a slug or ID
                if (is_numeric($request->platform)) {
                    $query->where('platform_id', $request->platform);
                } else {
                    $query->byPlatform($request->platform);
                }
            }
            
            // Apply price range filter
            if ($request->filled('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }
            
            if ($request->filled('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }
            
            // Apply stock filter
            if ($request->filled('in_stock')) {
                $query->where('stock_quantity', '>', 0);
            }
            
            // Apply sale filter
            if ($request->filled('on_sale')) {
                $query->where('is_on_sale', true);
            }
            
            // Apply featured filter
            if ($request->filled('featured')) {
                $query->where('is_featured', true);
            }
            
            // Apply sorting
            $sort = $request->get('sort', 'newest');
            $query->sortBy($sort);
            
            // Paginate results
            $perPage = $request->get('per_page', 12);
            $games = $query->paginate($perPage)->withQueryString();
            
            // Get all genres and platforms for filters
            $genres = Genre::orderBy('name')->get();
            $platforms = Platform::orderBy('name')->get();
            
            // Get min and max prices for range slider
            $minPrice = Game::min('price');
            $maxPrice = Game::max('price');
            
            return view('games.index', compact(
                'games', 
                'genres', 
                'platforms', 
                'sort',
                'minPrice',
                'maxPrice'
            ));
        }
    
    /**
     * Display a listing of the resource for admin.
     */
    public function adminIndex(Request $request)
    {
        $query = Game::with(['genre', 'platform']);
        
        // Apply filters
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        if ($request->has('genre')) {
            $query->where('genre_id', $request->genre);
        }
        
        if ($request->has('platform')) {
            $query->where('platform_id', $request->platform);
        }
        
        // Sort by latest first
        $games = $query->latest()->paginate(15);
        
        // Get all genres and platforms for filters
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('admin.games.index', compact('games', 'genres', 'platforms'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        
        // Get API suggestions if search term provided
        $suggestions = [];
        if ($request->has('search_title')) {
            $apiService = new RawgApiService();
            $suggestions = $apiService->getGameSuggestions($request->search_title);
        }
        
        return view('admin.games.create', compact('genres', 'platforms', 'suggestions'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:games,title',
                new GameExistsInApi($request->release_year)
            ],
            'description' => 'required|string|min:10',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0.99|max:999.99',
            'release_year' => [
                'required',
                'integer',
                'min:1980',
                'max:' . (date('Y') + 2),
                function ($attribute, $value, $fail) use ($request) {
                    // Validate release year is reasonable for the game
                    if ($value < 1980 && $request->title) {
                        $fail('Video games before 1980 are very rare. Please verify the release year.');
                    }
                }
            ],
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => [
                'nullable',
                'url',
                function ($attribute, $value, $fail) {
                    // Validate image URL is actually an image
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $extension = pathinfo(parse_url($value, PHP_URL_PATH), PATHINFO_EXTENSION);
                    
                    if ($extension && !in_array(strtolower($extension), $allowedExtensions)) {
                        $fail('The image URL must point to an image file (jpg, png, gif, webp).');
                    }
                }
            ],
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:' . $request->price,
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->is_on_sale && !$value) {
                        $fail('Sale price is required when game is on sale.');
                    }
                }
            ],
        ], [
            'title.required' => 'Game title is required.',
            'title.unique' => 'A game with this title already exists.',
            'price.min' => 'Price must be at least $0.99.',
            'release_year.max' => 'Release year cannot be in the far future.',
            'image_url.url' => 'Please enter a valid URL for the image.',
            'sale_price.max' => 'Sale price cannot be higher than the original price.',
        ]);

        // Custom validation: Sale price logic
        $validator->sometimes('sale_price', 'required', function ($input) {
            return $input->is_on_sale == true;
        });

        // Custom validation: Featured games should have image
        $validator->sometimes('image_url', 'required', function ($input) {
            return $input->is_featured == true;
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        // Create the game
        $game = Game::create($request->all());
        
        // Get API suggestions for similar games
        $apiService = new RawgApiService();
        $suggestions = $apiService->getGameSuggestions($game->title);
        
        session()->flash('api_suggestions', $suggestions);

        return redirect()->route('games.show', $game->slug)
            ->with('success', 'Game created successfully!')
            ->with('api_info', 'Game verified with RAWG database.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        // Increment view count
        $game->incrementViews();
        
        // Load with relationships
        $game->load(['genre', 'platform']);
        
        // Get related games (games from same genre, excluding current game)
        $relatedGames = Game::where('genre_id', $game->genre_id)
            ->where('id', '!=', $game->id)
            ->with(['genre', 'platform'])
            ->take(4)
            ->get();
            
        return view('games.show', compact('game', 'relatedGames'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('admin.games.edit', compact('game', 'genres', 'platforms'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $validator = Validator::make($request->all(), [
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:games,title,' . $game->id,
                new GameExistsInApi($request->release_year)
            ],
            'description' => 'required|string|min:10',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0.99|max:999.99',
            'release_year' => 'required|integer|min:1980|max:' . (date('Y') + 2),
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:' . $request->price,
            ],
        ]);

        // Custom validation for update
        $validator->sometimes('sale_price', 'required', function ($input) {
            return $input->is_on_sale == true;
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        $game->update($request->all());

        return redirect()->route('games.show', $game->slug)
            ->with('success', 'Game updated successfully!')
            ->with('warning', 'Game re-verified with RAWG database.');
    }
    
    /**
     * Show delete confirmation page.
     */
    public function delete(Game $game)
    {
        return view('admin.games.delete', compact('game'));
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Game $game)
    {
        // Simple confirmation check
        $confirmText = "DELETE " . strtoupper($game->title);
        
        if ($request->confirm_text !== $confirmText) {
            return redirect()->route('admin.games.delete', $game)
                ->with('error', 'Confirmation text did not match. Please type exactly: ' . $confirmText);
        }
        
        $gameTitle = $game->title;
        $game->delete();
        
        return redirect()->route('admin.games.index')
            ->with('success', 'Game "' . $gameTitle . '" has been permanently deleted.');
    }
    
    /**
     * Search games.
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $games = Game::search($search)
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.search', compact('games', 'search'));
    }
    
    /**
     * Display featured games.
     */
    public function featured()
    {
        $games = Game::featured()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.featured', compact('games'));
    }
    
    /**
     * Display games on sale.
     */
    public function onSale()
    {
        $games = Game::onSale()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.on-sale', compact('games'));
    }
    
    /**
     * Display games by genre.
     */
    public function byGenre(Genre $genre)
    {
        $games = $genre->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.by-genre', compact('games', 'genre'));
    }
    
    /**
     * Display games by platform.
     */
    public function byPlatform(Platform $platform)
    {
        $games = $platform->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.by-platform', compact('games', 'platform'));
    }
}