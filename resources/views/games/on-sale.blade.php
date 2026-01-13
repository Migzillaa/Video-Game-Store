@extends('layouts.app')

@section('title', 'Games on Sale')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">
                <i class="fas fa-tag text-danger"></i> Games on Sale
                <small class="text-muted">Save big on these titles!</small>
            </h1>
        </div>
    </div>
    
    @if($games->count() > 0)
        <div class="row">
            @foreach($games as $game)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-danger">
                        <div class="card-header bg-danger text-white">
                            <strong>SAVE {{ $game->discountPercentage }}%</strong>
                        </div>
                        @include('partials.game-card', ['game' => $game])
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-12">
                {{ $games->links() }}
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
</div>
@endsection