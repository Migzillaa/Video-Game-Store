@extends('layouts.app')

@section('title', 'Game Store - Home')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="jumbotron bg-primary text-white p-5 rounded">
            <h1 class="display-4">Welcome to Game Store!</h1>
            <p class="lead">Your one-stop shop for the latest and greatest video games.</p>
            <a href="{{ route('games.index') }}" class="btn btn-light btn-lg">Browse All Games</a>
        </div>
    </div>
</div>

<!-- Featured Games -->
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-star text-warning"></i> Featured Games
            <a href="{{ route('games.featured') }}" class="btn btn-sm btn-outline-primary float-end">View All</a>
        </h2>
        
        <div class="row mt-3">
            @foreach($featuredGames as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
    </div>
</div>

<!-- Games on Sale -->
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-tag text-danger"></i> Games on Sale
            <a href="{{ route('games.on-sale') }}" class="btn btn-sm btn-outline-primary float-end">View All</a>
        </h2>
        
        <div class="row mt-3">
            @foreach($onSaleGames as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
    </div>
</div>

<!-- New Releases -->
<div class="row">
    <div class="col-md-12">
        <h2 class="border-bottom pb-2">
            <i class="fas fa-calendar-alt text-success"></i> New Releases
        </h2>
        
        <div class="row mt-3">
            @foreach($newReleases as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
    </div>
</div>
@endsection