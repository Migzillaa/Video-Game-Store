@extends('layouts.app')

@section('title', 'Game Store - Home')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="jumbotron bg-primary text-white p-5 rounded">
            <h1 class="display-4">Welcome to Game Store!</h1>
            <p class="lead">Your one-stop shop for video games.</p>
            <a href="{{ url('/games') }}" class="btn btn-light btn-lg">
                <i class="fas fa-gamepad"></i> Browse Games
            </a>
        </div>
    </div>
</div>

<!-- Featured Games -->
@if($featuredGames->count() > 0)
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-star text-warning"></i> Featured Games
            <a href="{{ url('/games/featured') }}" class="btn btn-sm btn-outline-primary float-end">View All</a>
        </h2>
        
        <div class="row mt-3">
            @foreach($featuredGames as $game)
            <div class="col-md-4 col-lg-2 mb-4">
                <div class="card game-card h-100">
                    @if($game->image_url)
                        <img src="{{ $game->image_url }}" class="card-img-top game-img" alt="{{ $game->title }}">
                    @else
                        <div class="card-img-top game-img bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-gamepad fa-2x text-light"></i>
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <h6 class="card-title">{{ $game->title }}</h6>
                        <p class="card-text">
                            <small>
                                {{ $game->genre->name }} • {{ $game->platform->name }}
                            </small>
                            <br>
                            <strong>${{ number_format($game->price, 2) }}</strong>
                        </p>
                        <a href="{{ url('/games/' . $game->slug) }}" class="btn btn-sm btn-primary w-100">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Games on Sale -->
@if($onSaleGames->count() > 0)
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-tag text-danger"></i> Games on Sale
            <a href="{{ url('/games/on-sale') }}" class="btn btn-sm btn-outline-primary float-end">View All</a>
        </h2>
        
        <div class="row mt-3">
            @foreach($onSaleGames as $game)
            <div class="col-md-4 col-lg-2 mb-4">
                <div class="card game-card h-100">
                    @if($game->image_url)
                        <img src="{{ $game->image_url }}" class="card-img-top game-img" alt="{{ $game->title }}">
                    @else
                        <div class="card-img-top game-img bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-gamepad fa-2x text-light"></i>
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <h6 class="card-title">{{ $game->title }}</h6>
                        <p class="card-text">
                            <small>
                                {{ $game->genre->name }} • {{ $game->platform->name }}
                            </small>
                            <br>
                            @if($game->is_on_sale && $game->sale_price)
                                <span class="text-muted text-decoration-line-through">${{ number_format($game->price, 2) }}</span>
                                <strong class="text-danger">${{ number_format($game->sale_price, 2) }}</strong>
                            @else
                                <strong>${{ number_format($game->price, 2) }}</strong>
                            @endif
                        </p>
                        <a href="{{ url('/games/' . $game->slug) }}" class="btn btn-sm btn-primary w-100">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- New Releases -->
@if(isset($newReleases) && $newReleases->count() > 0)
<div class="row">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-calendar-alt text-success"></i> New Releases
        </h2>
        
        <div class="row mt-3">
            @foreach($newReleases as $game)
            <div class="col-md-4 col-lg-2 mb-4">
                <div class="card game-card h-100">
                    @if($game->image_url)
                        <img src="{{ $game->image_url }}" class="card-img-top game-img" alt="{{ $game->title }}">
                    @else
                        <div class="card-img-top game-img bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-gamepad fa-2x text-light"></i>
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <h6 class="card-title">{{ $game->title }}</h6>
                        <p class="card-text">
                            <small>
                                {{ $game->genre->name }} • {{ $game->platform->name }}
                            </small>
                            <br>
                            <strong>${{ number_format($game->price, 2) }}</strong>
                            <br>
                            <small class="text-muted">{{ $game->release_year }}</small>
                        </p>
                        <a href="{{ url('/games/' . $game->slug) }}" class="btn btn-sm btn-primary w-100">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($featuredGames->count() === 0 && $onSaleGames->count() === 0 && (!isset($newReleases) || $newReleases->count() === 0))
<div class="alert alert-info">
    <h4><i class="fas fa-info-circle"></i> Welcome!</h4>
    <p>No games in the database yet.</p>
    <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary">Go to Admin Dashboard to add games</a>
</div>
@endif
@endsection