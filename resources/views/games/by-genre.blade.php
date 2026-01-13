@extends('layouts.app')

@section('title', $genre->name . ' Games')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-3">
                <i class="fas fa-tag"></i> {{ $genre->name }} Games
                <small class="text-muted">({{ $games->total() }} games)</small>
            </h1>
            
            @if($genre->description)
                <div class="alert alert-info">
                    <p class="mb-0">{{ $genre->description }}</p>
                </div>
            @endif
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
                <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                <h4>No {{ $genre->name }} Games</h4>
                <p class="text-muted">No games found in this genre yet.</p>
                <a href="{{ route('games.index') }}" class="btn btn-primary">
                    <i class="fas fa-gamepad"></i> Browse All Games
                </a>
            </div>
        </div>
    @endif
    
    <!-- Other Genres -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-th-large"></i> Browse Other Genres</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(\App\Models\Genre::all() as $otherGenre)
                            @if($otherGenre->id != $genre->id)
                                <a href="{{ route('games.by-genre', $otherGenre->slug) }}" 
                                   class="btn btn-outline-primary">
                                    {{ $otherGenre->name }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection