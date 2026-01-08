@extends('layouts.app')

@section('title', 'Delete Game: ' . $game->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Games</a></li>
                    <li class="breadcrumb-item active">Delete Game</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Confirm Deletion
                    </h3>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-circle"></i> Warning: This action cannot be undone!</h5>
                        <p class="mb-0">You are about to permanently delete a game from the database.</p>
                    </div>
                    
                    <!-- Game Details -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Game to Delete</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    @if($game->image_url)
                                        <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                                             class="img-fluid rounded">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                             style="height: 150px;">
                                            <i class="fas fa-gamepad fa-3x text-light"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <h4>{{ $game->title }}</h4>
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Genre:</th>
                                            <td>{{ $game->genre->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Platform:</th>
                                            <td>{{ $game->platform->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Price:</th>
                                            <td>${{ $game->price }}</td>
                                        </tr>
                                        <tr>
                                            <th>Stock:</th>
                                            <td>{{ $game->stock_quantity }} units</td>
                                        </tr>
                                        <tr>
                                            <th>Release Year:</th>
                                            <td>{{ $game->release_year }}</td>
                                        </tr>
                                        <tr>
                                            <th>Developer:</th>
                                            <td>{{ $game->developer }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Confirmation Form -->
                    <form action="{{ route('admin.games.destroy', $game) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <div class="mb-4">
                            <label for="confirm_text" class="form-label">
                                Type <strong>"DELETE {{ strtoupper($game->title) }}"</strong> to confirm:
                            </label>
                            <input type="text" class="form-control" id="confirm_text" name="confirm_text" 
                                   placeholder="Type the game title in uppercase">
                            <small class="text-muted">This is required to prevent accidental deletion.</small>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancel - Go Back
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Permanently Delete Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection