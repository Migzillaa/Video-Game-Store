@extends('layouts.app')

@section('title', 'All Games')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">
                <i class="fas fa-gamepad"></i> All Games
                <small class="text-muted">({{ $games->total() }} games)</small>
            </h1>
        </div>
    </div>

    <!-- Filtering Options -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('games.index') }}" method="GET" class="row g-3">
                <!-- Search -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search games..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                
                <!-- Genre Filter -->
                <div class="col-md-3">
                    <select name="genre" class="form-select">
                        <option value="">All Genres</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre->slug }}" {{ request('genre') == $genre->slug ? 'selected' : '' }}>
                                {{ $genre->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Platform Filter -->
                <div class="col-md-3">
                    <select name="platform" class="form-select">
                        <option value="">All Platforms</option>
                        @foreach($platforms as $platform)
                            <option value="{{ $platform->slug }}" {{ request('platform') == $platform->slug ? 'selected' : '' }}>
                                {{ $platform->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Sort Options -->
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    </select>
                </div>
                
                <!-- Filter Buttons -->
                <div class="col-md-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="{{ route('games.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.games.create') }}" class="btn btn-success ms-auto">
                                    <i class="fas fa-plus"></i> Add Game
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Games Grid -->
    @if($games->count() > 0)
        <div class="row">
            @foreach($games as $game)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <!-- Game Image -->
                    @if($game->image_url)
                        <img src="{{ $game->image_url }}" 
                             class="card-img-top" 
                             alt="{{ $game->title }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-gamepad fa-3x text-light"></i>
                        </div>
                    @endif
                    
                    <!-- Game Badges -->
                    <div class="position-absolute top-0 start-0 m-2">
                        @if($game->is_featured)
                            <span class="badge bg-warning">
                                <i class="fas fa-star"></i> Featured
                            </span>
                        @endif
                        @if($game->is_on_sale)
                            <span class="badge bg-danger">
                                <i class="fas fa-tag"></i> Sale
                            </span>
                        @endif
                    </div>
                    
                    <div class="card-body">
                        <!-- Game Title -->
                        <h5 class="card-title">{{ $game->title }}</h5>
                        
                        <!-- Game Info -->
                        <div class="mb-3">
                            <span class="badge bg-info">{{ $game->genre->name }}</span>
                            <span class="badge bg-secondary">{{ $game->platform->name }}</span>
                        </div>
                        
                        <!-- Game Details -->
                        <p class="card-text small text-muted mb-2">
                            <i class="fas fa-user-tie"></i> {{ $game->developer }}
                            @if($game->release_year)
                                · {{ $game->release_year }}
                            @endif
                        </p>
                        
                        <!-- Price -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                @if($game->is_on_sale && $game->sale_price)
                                    <span class="text-danger h5">${{ number_format($game->sale_price, 2) }}</span>
                                    <small class="text-muted d-block">
                                        <del>${{ number_format($game->price, 2) }}</del>
                                    </small>
                                @else
                                    <span class="h5">${{ number_format($game->price, 2) }}</span>
                                @endif
                            </div>
                            
                            <!-- Rating -->
                            @if($game->rating > 0)
                                <div class="text-warning">
                                    <i class="fas fa-star"></i> {{ number_format($game->rating, 1) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Stock Status -->
                        @if($game->stock_quantity > 0)
                            <span class="badge bg-success">
                                <i class="fas fa-check"></i> In Stock ({{ $game->stock_quantity }})
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times"></i> Out of Stock
                            </span>
                        @endif
                        
                        <!-- Action Buttons -->
                        <div class="mt-3">
                            <a href="{{ route('games.show', $game->slug) }}" 
                               class="btn btn-primary btn-sm w-100 mb-2">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            
                            <!-- Admin Delete Button -->
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('admin.games.destroy', $game) }}" 
                                          method="POST" 
                                          class="d-inline w-100"
                                          onsubmit="return confirm('Delete {{ $game->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-trash"></i> Delete Game
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-12">
                <nav aria-label="Page navigation">
                    {{ $games->links() }}
                </nav>
            </div>
        </div>
    @else
        <!-- No Games Message -->
        <div class="text-center py-5">
            <i class="fas fa-gamepad fa-4x text-muted mb-3"></i>
            <h4>No Games Found</h4>
            <p class="text-muted">Try adjusting your search filters.</p>
            <a href="{{ route('games.index') }}" class="btn btn-primary">
                <i class="fas fa-redo"></i> View All Games
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add New Game
                    </a>
                @endif
            @endauth
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s;
        border: 1px solid #e9ecef;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .card-img-top {
        border-bottom: 1px solid #e9ecef;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .badge {
        font-weight: 500;
    }
</style>
@endpush