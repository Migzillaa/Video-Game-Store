@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <!-- HTTP Basic Auth Info Alert -->
    <div class="alert alert-info">
        <h5><i class="fas fa-shield-alt"></i> HTTP Basic Authentication Active</h5>
        <p class="mb-0">
            You are authenticated via HTTP Basic Auth. 
            Close browser to logout.
        </p>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="border-bottom pb-2">
                <i class="fas fa-tachometer-alt"></i> Admin Dashboard
            </h1>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        @php
            $stats = [
                'total_games' => \App\Models\Game::count(),
                'games_in_stock' => \App\Models\Game::where('stock_quantity', '>', 0)->count(),
                'games_on_sale' => \App\Models\Game::where('is_on_sale', true)->count(),
                'featured_games' => \App\Models\Game::where('is_featured', true)->count(),
            ];
        @endphp
        
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <h2 class="mb-0">{{ $stats['total_games'] }}</h2>
                    <p class="mb-0">Total Games</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <h2 class="mb-0">{{ $stats['games_in_stock'] }}</h2>
                    <p class="mb-0">In Stock</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body text-center">
                    <h2 class="mb-0">{{ $stats['games_on_sale'] }}</h2>
                    <p class="mb-0">On Sale</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <h2 class="mb-0">{{ $stats['featured_games'] }}</h2>
                    <p class="mb-0">Featured</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.games.create') }}" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> Add Game
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.games.index') }}" class="btn btn-primary w-100">
                                <i class="fas fa-list"></i> Manage Games
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.genres.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-tags"></i> Manage Genres
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.platforms.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-desktop"></i> Manage Platforms
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Games -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> Recent Games</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentGames = \App\Models\Game::with(['genre', 'platform'])
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @if($recentGames->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Genre</th>
                                        <th>Platform</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentGames as $game)
                                        <tr>
                                            <td>{{ $game->title }}</td>
                                            <td><span class="badge bg-info">{{ $game->genre->name }}</span></td>
                                            <td><span class="badge bg-secondary">{{ $game->platform->name }}</span></td>
                                            <td>${{ $game->currentPrice }}</td>
                                            <td>
                                                @if($game->inStock)
                                                    <span class="badge bg-success">{{ $game->stock_quantity }}</span>
                                                @else
                                                    <span class="badge bg-danger">Out of Stock</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('games.show', $game->slug) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> No games found.
                            <a href="{{ route('admin.games.create') }}">Create your first game</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection