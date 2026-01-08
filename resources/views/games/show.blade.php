@extends('layouts.app')

@section('title', $game->title)

@section('content')
<div class="row">
    <!-- Game Image & Basic Info -->
    <div class="col-md-4 mb-4">
        <div class="card">
            @if($game->is_on_sale)
                <div class="bg-danger text-white p-2 text-center">
                    <i class="fas fa-tag"></i> ON SALE!
                </div>
            @endif
            
            @if($game->image_url)
                <img src="{{ $game->image_url }}" class="card-img-top" alt="{{ $game->title }}">
            @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 300px;">
                    <i class="fas fa-gamepad fa-5x text-light"></i>
                </div>
            @endif
            
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        @if($game->is_on_sale && $game->sale_price)
                            <span class="text-muted text-decoration-line-through">${{ $game->price }}</span>
                            <span class="h3 text-danger ms-2">${{ $game->sale_price }}</span>
                            <span class="badge bg-danger">Save {{ $game->discountPercentage }}%</span>
                        @else
                            <span class="h3">${{ $game->price }}</span>
                        @endif
                    </div>
                    
                    <div class="text-warning">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($game->rating / 2))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                        <small>({{ $game->rating }}/10)</small>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    @if($game->inStock)
                        <button class="btn btn-success btn-lg">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    @else
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </button>
                    @endif
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit Game
                                </a>
                                <a href="{{ route('admin.games.delete', $game) }}" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete Game
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
    
    <!-- Game Details -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0">{{ $game->title }}</h2>
                <small class="text-muted">
                    <i class="fas fa-eye"></i> {{ $game->views }} views
                </small>
            </div>
            
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle"></i> Game Info</h5>
                        <table class="table table-sm">
                            <tr>
                                <th>Genre:</th>
                                <td>
                                    <a href="{{ route('games.by-genre', $game->genre->slug) }}" class="badge bg-info text-decoration-none">
                                        {{ $game->genre->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Platform:</th>
                                <td>
                                    <a href="{{ route('games.by-platform', $game->platform->slug) }}" class="badge bg-secondary text-decoration-none">
                                        {{ $game->platform->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Release Year:</th>
                                <td>{{ $game->release_year }}</td>
                            </tr>
                            <tr>
                                <th>Developer:</th>
                                <td>{{ $game->developer }}</td>
                            </tr>
                            <tr>
                                <th>Publisher:</th>
                                <td>{{ $game->publisher ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Stock:</th>
                                <td>
                                    @if($game->inStock)
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i> In Stock ({{ $game->stock_quantity }} available)
                                        </span>
                                    @else
                                        <span class="text-danger">
                                            <i class="fas fa-times-circle"></i> Out of Stock
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h5><i class="fas fa-tags"></i> Features</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @if($game->is_featured)
                                <span class="badge bg-warning">
                                    <i class="fas fa-star"></i> Featured
                                </span>
                            @endif
                            
                            @if($game->is_on_sale)
                                <span class="badge bg-danger">
                                    <i class="fas fa-tag"></i> On Sale
                                </span>
                            @endif
                            
                            @if($game->release_year >= date('Y') - 1)
                                <span class="badge bg-success">
                                    <i class="fas fa-calendar-alt"></i> New Release
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Game Description -->
                <div class="mb-4">
                    <h5><i class="fas fa-align-left"></i> Description</h5>
                    <div class="card">
                        <div class="card-body">
                            {!! nl2br(e($game->description)) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Games -->
        @if($relatedGames->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-thumbs-up"></i> You Might Also Like
                        <small class="text-muted">More {{ $game->genre->name }} games</small>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($relatedGames as $relatedGame)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    @if($relatedGame->image_url)
                                        <img src="{{ $relatedGame->image_url }}" class="card-img-top" alt="{{ $relatedGame->title }}" style="height: 150px; object-fit: cover;">
                                    @endif
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $relatedGame->title }}</h6>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                {{ $relatedGame->platform->name }}
                                                <br>
                                                @if($relatedGame->is_on_sale && $relatedGame->sale_price)
                                                    <span class="text-danger">${{ $relatedGame->sale_price }}</span>
                                                @else
                                                    ${{ $relatedGame->price }}
                                                @endif
                                            </small>
                                        </p>
                                        <a href="{{ route('games.show', $relatedGame->slug) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection