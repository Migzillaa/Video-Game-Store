@extends('layouts.app')

@section('title', 'Manage Games')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>
            <i class="fas fa-gamepad"></i> Manage Games
            <small class="text-muted">({{ $games->total() }} games)</small>
        </h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.games.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Game
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.games.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search games..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="genre" class="form-select">
                    <option value="">All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="platform" class="form-select">
                    <option value="">All Platforms</option>
                    @foreach($platforms as $platform)
                        <option value="{{ $platform->id }}" {{ request('platform') == $platform->id ? 'selected' : '' }}>
                            {{ $platform->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Games Table -->
<div class="card">
    <div class="card-body">
        @if($games->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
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
                                    <div class="d-flex align-items-center">
                                        @if($game->image_url)
                                            <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <strong>{{ $game->title }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $game->developer }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $game->genre->name }}</td>
                                <td>{{ $game->platform->name }}</td>
                                <td>
                                    @if($game->is_on_sale && $game->sale_price)
                                        <span class="text-danger">${{ $game->sale_price }}</span>
                                        <br>
                                        <small class="text-muted"><s>${{ $game->price }}</s></small>
                                    @else
                                        ${{ $game->price }}
                                    @endif
                                </td>
                                <td>
                                    @if($game->inStock)
                                        <span class="badge bg-success">{{ $game->stock_quantity }}</span>
                                    @else
                                        <span class="badge bg-danger">Out of stock</span>
                                    @endif
                                </td>
                                <td>
                                    @if($game->is_featured)
                                        <span class="badge bg-warning">Featured</span>
                                    @endif
                                    @if($game->is_on_sale)
                                        <span class="badge bg-danger">On Sale</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('games.show', $game->slug) }}" class="btn btn-info" 
                                           title="View" data-bs-toggle="tooltip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-warning"
                                           title="Edit" data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger" 
                                                title="Delete" data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $game->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal{{ $game->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete <strong>{{ $game->title }}</strong>?</p>
                                                    <p class="text-danger">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="{{ route('admin.games.destroy', $game) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Delete Game</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4">
                {{ $games->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-gamepad fa-4x text-muted mb-3"></i>
                <h4>No Games Found</h4>
                <p class="text-muted">No games match your search criteria or you haven't added any games yet.</p>
                <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Your First Game
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Enable tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush