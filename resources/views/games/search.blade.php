@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-3">
                <i class="fas fa-search"></i> Search Results
                <small class="text-muted">for "{{ $search }}" ({{ $games->total() }} games found)</small>
            </h1>
            
            <!-- Search Again -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('games.search') }}" method="GET" class="row g-3">
                        <div class="col-md-10">
                            <input type="text" name="q" class="form-control" 
                                   placeholder="Search for games..." value="{{ $search }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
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
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4>No Games Found</h4>
                <p class="text-muted">No games match your search for "{{ $search }}". Try a different search term.</p>
                <a href="{{ route('games.index') }}" class="btn btn-primary">
                    <i class="fas fa-gamepad"></i> Browse All Games
                </a>
            </div>
        </div>
    @endif
</div>
@endsection