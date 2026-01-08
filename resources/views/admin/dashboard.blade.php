@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Admin Dashboard</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                    </h3>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h1 class="display-4">{{ $stats['total_games'] }}</h1>
                                    <p class="mb-0">Total Games</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h1 class="display-4">{{ $stats['games_in_stock'] }}</h1>
                                    <p class="mb-0">Games in Stock</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h1 class="display-4">{{ $stats['games_on_sale'] }}</h1>
                                    <p class="mb-0">Games on Sale</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h1 class="display-4">{{ $stats['featured_games'] }}</h1>
                                    <p class="mb-0">Featured Games</p>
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
                                            <a href="{{ route('admin.genres.create') }}" class="btn btn-info w-100">
                                                <i class="fas fa-plus"></i> Add Genre
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="{{ route('admin.platforms.create') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-plus"></i> Add Platform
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
                                    <h5 class="mb-0">
                                        <i class="fas fa-clock"></i> Recently Added Games
                                        <a href="{{ route('admin.games.index') }}" class="btn btn-sm btn-outline-primary float-end">
                                            View All
                                        </a>
                                    </h5>
                                </div>
                                <div class="card-body">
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
                                                            <td>
                                                                <strong>{{ $game->title }}</strong><br>
                                                                <small class="text-muted">{{ $game->developer }}</small>
                                                            </td>
                                                            <td>{{ $game->genre->name }}</td>
                                                            <td>{{ $game->platform->name }}</td>
                                                            <td>
                                                                @if($game->is_on_sale && $game->sale_price)
                                                                    <span class="text-danger">${{ $game->sale_price }}</span>
                                                                    <small class="text-muted"><del>${{ $game->price }}</del></small>
                                                                @else
                                                                    ${{ $game->price }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($game->stock_quantity > 0)
                                                                    <span class="badge bg-success">{{ $game->stock_quantity }}</span>
                                                                @else
                                                                    <span class="badge bg-danger">Out</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="btn-group">
                                                                    <a href="{{ route('games.show', $game->slug) }}" 
                                                                       class="btn btn-sm btn-info">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    <a href="{{ route('admin.games.edit', $game) }}" 
                                                                       class="btn btn-sm btn-warning">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-gamepad fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No games added yet. Add your first game!</p>
                                            <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                                                <i class="fas fa-plus"></i> Add First Game
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- System Info -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><strong>Total Genres:</strong> {{ $stats['total_genres'] }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>Total Platforms:</strong> {{ $stats['total_platforms'] }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>Laravel Version:</strong> {{ app()->version() }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-exclamation-circle"></i>
                                                <strong>Note:</strong> This is the admin dashboard for managing the game store.
                                                Use the quick actions above to manage content.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection