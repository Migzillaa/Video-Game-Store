@extends('layouts.app')

@section('title', 'All Games')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-3">
            <i class="fas fa-gamepad"></i> All Games
            <small class="text-muted">({{ $games->total() }} games found)</small>
        </h1>
    </div>
</div>

<!-- Filtering and Sorting Bar -->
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
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
                    <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
                </select>
            </div>
            
            <!-- Submit Button -->
            <div class="col-md-12">
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                    <a href="{{ route('games.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Games Grid -->
@if($games->count() > 0)
    <div class="row">
        @foreach($games as $game)
            @include('partials.game-card', ['game' => $game])
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-md-12">
            {{ $games->links() }}
        </div>
    </div>
@else
    <div class="alert alert-info">
        <h4><i class="fas fa-info-circle"></i> No Games Found</h4>
        <p>No games match your search criteria. Try adjusting your filters.</p>
    </div>
@endif

<!-- Quick Links -->
<div class="row mt-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Looking for something specific?</h5>
                <a href="{{ route('games.featured') }}" class="btn btn-outline-warning mx-2">
                    <i class="fas fa-star"></i> Featured Games
                </a>
                <a href="{{ route('games.on-sale') }}" class="btn btn-outline-danger mx-2">
                    <i class="fas fa-tag"></i> Games on Sale
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.games.create') }}" class="btn btn-success mx-2">
                            <i class="fas fa-plus"></i> Add New Game
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .pagination {
        justify-content: center;
    }
    .form-select, .form-control {
        border-radius: 0.375rem;
    }
</style>
@endpush