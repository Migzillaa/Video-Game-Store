@extends('layouts.app')

@section('title', 'Featured Games')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">
                <i class="fas fa-star text-warning"></i> Featured Games
            </h1>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                These are our hand-picked featured games. Check out these amazing titles!
            </div>
        </div>
    </div>
    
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
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-star fa-4x text-muted mb-3"></i>
                <h4>No Featured Games</h4>
                <p class="text-muted">Check back later for featured games!</p>
                <a href="{{ route('games.index') }}" class="btn btn-primary">
                    <i class="fas fa-gamepad"></i> Browse All Games
                </a>
            </div>
        </div>
    @endif
</div>
@endsection