@extends('layouts.app')

@section('title', 'Games on Sale')

@push('styles')
<style>
    .sale-card {
        border: 2px solid #dc3545;
        transition: transform 0.3s;
        height: 100%;
    }
    .sale-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(220, 53, 69, 0.2);
    }
    .sale-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
        font-size: 0.9rem;
        padding: 5px 10px;
    }
    .sale-header {
        background: linear-gradient(45deg, #dc3545, #ff6b6b);
        color: white;
        padding: 8px 15px;
        font-weight: bold;
        text-align: center;
    }
    .original-price {
        font-size: 0.9rem;
        text-decoration: line-through;
        color: #6c757d;
    }
    .sale-price {
        color: #dc3545;
        font-weight: bold;
        font-size: 1.2rem;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="jumbotron bg-danger text-white p-4 rounded mb-4">
                <h1 class="display-5">
                    <i class="fas fa-tag"></i> Games on Sale
                </h1>
                <p class="lead">Save big on these amazing titles! Limited time offers.</p>
            </div>
        </div>
    </div>
    
    @if($games->count() > 0)
        <div class="row">
            @foreach($games as $game)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card sale-card h-100">
                        <!-- Sale Badge -->
                        <div class="sale-badge bg-danger text-white rounded-pill">
                            <i class="fas fa-fire"></i> SAVE {{ $game->discountPercentage }}%
                        </div>
                        
                        <!-- Game Image -->
                        @if($game->image_url)
                            <img src="{{ $game->image_url }}" class="card-img-top" alt="{{ $game->title }}" 
                                 style="height: 180px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 180px;">
                                <i class="fas fa-gamepad fa-3x text-light"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <!-- Game Title -->
                            <h5 class="card-title">{{ Str::limit($game->title, 40) }}</h5>
                            
                            <!-- Game Info -->
                            <p class="card-text flex-grow-1">
                                <span class="badge bg-info mb-1">{{ $game->genre->name }}</span>
                                <span class="badge bg-secondary mb-1">{{ $game->platform->name }}</span>
                                
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt"></i> {{ $game->release_year }}
                                    <br>
                                    <i class="fas fa-building"></i> {{ Str::limit($game->developer, 25) }}
                                </small>
                            </p>
                            
                            <!-- Pricing -->
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <span class="original-price">${{ $game->price }}</span>
                                        <span class="sale-price ms-2">${{ $game->sale_price }}</span>
                                    </div>
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= round($game->rating / 2))
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                                
                                <!-- Stock Status -->
                                @if($game->inStock)
                                    <span class="badge bg-success mb-2">
                                        <i class="fas fa-check"></i> In Stock ({{ $game->stock_quantity }})
                                    </span>
                                @else
                                    <span class="badge bg-danger mb-2">
                                        <i class="fas fa-times"></i> Out of Stock
                                    </span>
                                @endif
                                
                                <!-- View Button -->
                                <a href="{{ route('games.show', $game->slug) }}" class="btn btn-danger w-100">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-center">
                    {{ $games->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-tag fa-4x text-muted mb-3"></i>
                <h4>No Games on Sale</h4>
                <p class="text-muted">Check back later for amazing deals!</p>
                <a href="{{ route('games.index') }}" class="btn btn-primary">
                    <i class="fas fa-gamepad"></i> Browse All Games
                </a>
            </div>
        </div>
    @endif
    
    <!-- Other Sale Categories -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> More Great Deals</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card text-center h-100">
                                <div class="card-body">
                                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                    <h5>Featured Games</h5>
                                    <p>Check out our hand-picked featured titles</p>
                                    <a href="{{ route('games.featured') }}" class="btn btn-warning">
                                        View Featured
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card text-center h-100">
                                <div class="card-body">
                                    <i class="fas fa-shipping-fast fa-3x text-success mb-3"></i>
                                    <h5>In Stock Games</h5>
                                    <p>Games available for immediate purchase</p>
                                    <a href="{{ route('games.index', ['in_stock' => 1]) }}" class="btn btn-success">
                                        View In Stock
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card text-center h-100">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                                    <h5>New Releases</h5>
                                    <p>Latest games just added to our store</p>
                                    <a href="{{ route('games.index', ['sort' => 'newest']) }}" class="btn btn-info">
                                        View New Releases
                                    </a>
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