@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1>
            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
            <small class="text-muted">Game Store Management</small>
        </h1>
        <p class="lead">Welcome to the administration panel. Manage your store content here.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Games</h6>
                        <h2 class="mb-0">{{ $stats['total_games'] }}</h2>
                    </div>
                    <i class="fas fa-gamepad fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('games.index') }}" class="text-white small d-block mt-2">
                    View All <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">In Stock</h6>
                        <h2 class="mb-0">{{ $stats['games_in_stock'] }}</h2>
                    </div>
                    <i class="fas fa-box fa-3x opacity-50"></i>
                </div>
                <span class="text-white small d-block mt-2">{{ $stats['total_games'] - $stats['games_in_stock'] }} out of stock</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">On Sale</h6>
                        <h2 class="mb-0">{{ $stats['games_on_sale'] }}</h2>
                    </div>
                    <i class="fas fa-tag fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('games.on-sale') }}" class="text-white small d-block mt-2">
                    View Sales <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Featured</h6>
                        <h2 class="mb-0">{{ $stats['featured_games'] }}</h2>
                    </div>
                    <i class="fas fa-star fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('games.featured') }}" class="text-white small d-block mt-2">
                    View Featured <i class="fas fa-arrow-right"></i>
                </a>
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
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.games.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-plus"></i> Add New Game
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.genres.create') }}" class="btn btn-info w-100">
                            <i class="fas fa-tags"></i> Add New Genre
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.platforms.create') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-desktop"></i> Add New Platform
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.games.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-list"></i> Manage All Games
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Games & Management Sections -->
<div class="row">
    <!-- Recent Games -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Recently Added Games</h5>
                <a href="{{ route('admin.games.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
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
                                            <a href="{{ route('games.show', $game->slug) }}" class="text-decoration-none">
                                                {{ $game->title }}
                                            </a>
                                        </td>
                                        <td>{{ $game->genre->name }}</td>
                                        <td>{{ $game->platform->name }}</td>
                                        <td>
                                            @if($game->is_on_sale && $game->sale_price)
                                                <span class="text-danger">${{ $game->sale_price }}</span>
                                                <small class="text-muted"><s>${{ $game->price }}</s></small>
                                            @else
                                                ${{ $game->price }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($game->inStock)
                                                <span class="badge bg-success">{{ $game->stock_quantity }}</span>
                                            @else
                                                <span class="badge bg-danger">Out of stock</span>
                                            @endif
                                        </td>
                                        <td>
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
                    <p class="text-muted text-center">No games found. <a href="{{ route('admin.games.create') }}">Add your first game!</a></p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Store Statistics -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Store Statistics</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Genres
                        <span class="badge bg-primary rounded-pill">{{ $stats['total_genres'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Platforms
                        <span class="badge bg-primary rounded-pill">{{ $stats['total_platforms'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Total Games
                        <span class="badge bg-success rounded-pill">{{ $stats['total_games'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        In Stock
                        <span class="badge bg-success rounded-pill">{{ $stats['games_in_stock'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        On Sale
                        <span class="badge bg-danger rounded-pill">{{ $stats['games_on_sale'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Featured
                        <span class="badge bg-warning rounded-pill">{{ $stats['featured_games'] }}</span>
                    </li>
                </ul>
                
                <div class="mt-3">
                    <h6>Quick Links:</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-tags"></i> Manage Genres
                        </a>
                        <a href="{{ route('admin.platforms.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-desktop"></i> Manage Platforms
                        </a>
                        <a href="/" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt"></i> View Storefront
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Info -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <p><strong>Laravel Version:</strong> {{ app()->version() }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>PHP Version:</strong> {{ phpversion() }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Environment:</strong> {{ app()->environment() }}</p>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="fas fa-shield-alt"></i> Admin area protected with HTTP Basic Authentication
                </small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .list-group-item {
        border-color: rgba(0,0,0,0.05);
    }
</style>
@endpush