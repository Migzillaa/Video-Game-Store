@extends('layouts.app')

@section('title', 'Manage Games')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Manage Games</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-gamepad"></i> Manage Games
                    </h3>
                    <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add New Game
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- Search and Filter -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Search games..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select name="genre" class="form-select">
                                        <option value="">All Genres</option>
                                        @foreach($genres as $genre)
                                            <option value="{{ $genre->id }}" 
                                                {{ request('genre') == $genre->id ? 'selected' : '' }}>
                                                {{ $genre->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="platform" class="form-select">
                                        <option value="">All Platforms</option>
                                        @foreach($platforms as $platform)
                                            <option value="{{ $platform->id }}" 
                                                {{ request('platform') == $platform->id ? 'selected' : '' }}>
                                                {{ $platform->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Games Table -->
                    @if($games->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Genre</th>
                                        <th>Platform</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($games as $game)
                                        <tr>
                                            <td>{{ $game->id }}</td>
                                            <td>
                                                @if($game->image_url)
                                                    <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="fas fa-gamepad text-light"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $game->title }}</strong><br>
                                                <small class="text-muted">{{ $game->developer }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $game->genre->name }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $game->platform->name }}</span>
                                            </td>
                                            <td>
                                                @if($game->is_on_sale && $game->sale_price)
                                                    <span class="text-decoration-line-through text-muted">
                                                        ${{ $game->price }}
                                                    </span><br>
                                                    <span class="text-danger fw-bold">${{ $game->sale_price }}</span>
                                                @else
                                                    <span class="fw-bold">${{ $game->price }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($game->stock_quantity > 0)
                                                    <span class="badge bg-success">{{ $game->stock_quantity }} in stock</span>
                                                @else
                                                    <span class="badge bg-danger">Out of stock</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($game->is_featured)
                                                    <span class="badge bg-warning">Featured</span><br>
                                                @endif
                                                @if($game->is_on_sale)
                                                    <span class="badge bg-danger">On Sale</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    <a href="{{ route('games.show', $game->slug) }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="{{ route('admin.games.edit', $game) }}" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="{{ route('admin.games.delete', $game) }}" 
                                                       class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                Showing {{ $games->firstItem() }} to {{ $games->lastItem() }} of {{ $games->total() }} games
                            </div>
                            <div>
                                {{ $games->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-gamepad fa-4x text-muted mb-3"></i>
                            <h4>No Games Found</h4>
                            <p class="text-muted">Start by adding your first game!</p>
                            <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Add First Game
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection