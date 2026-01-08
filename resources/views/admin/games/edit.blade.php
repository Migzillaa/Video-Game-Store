@extends('layouts.app')

@section('title', 'Edit Game: ' . $game->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Games</a></li>
                    <li class="breadcrumb-item active">Edit: {{ $game->title }}</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-edit"></i> Edit Game: {{ $game->title }}
                    </h3>
                    <div>
                        <a href="{{ route('admin.games.delete', $game) }}" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Game
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <!-- Game Info Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Current Game Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    @if($game->image_url)
                                        <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                                             class="img-fluid rounded">
                                    @endif
                                </div>
                                <div class="col-md-9">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Slug:</th>
                                            <td>{{ $game->slug }}</td>
                                        </tr>
                                        <tr>
                                            <th>Views:</th>
                                            <td>{{ $game->views }}</td>
                                        </tr>
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $game->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Updated:</th>
                                            <td>{{ $game->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Edit Form -->
                    <form action="{{ route('admin.games.update', $game) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Title & Release Year -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label required">Game Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $game->title) }}">
                                @error('title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="release_year" class="form-label required">Release Year</label>
                                <input type="number" class="form-control @error('release_year') is-invalid @enderror" 
                                       id="release_year" name="release_year" 
                                       value="{{ old('release_year', $game->release_year) }}"
                                       min="1980" max="{{ date('Y') + 2 }}">
                                @error('release_year')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Genre & Platform -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="genre_id" class="form-label required">Genre</label>
                                <select class="form-select @error('genre_id') is-invalid @enderror" 
                                        id="genre_id" name="genre_id">
                                    @foreach($genres as $genre)
                                        <option value="{{ $genre->id }}" 
                                            {{ $game->genre_id == $genre->id || old('genre_id') == $genre->id ? 'selected' : '' }}>
                                            {{ $genre->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('genre_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="platform_id" class="form-label required">Platform</label>
                                <select class="form-select @error('platform_id') is-invalid @enderror" 
                                        id="platform_id" name="platform_id">
                                    @foreach($platforms as $platform)
                                        <option value="{{ $platform->id }}" 
                                            {{ $game->platform_id == $platform->id || old('platform_id') == $platform->id ? 'selected' : '' }}>
                                            {{ $platform->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('platform_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label required">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description', $game->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Developer & Publisher -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="developer" class="form-label required">Developer</label>
                                <input type="text" class="form-control @error('developer') is-invalid @enderror" 
                                       id="developer" name="developer" value="{{ old('developer', $game->developer) }}">
                                @error('developer')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="publisher" class="form-label">Publisher (Optional)</label>
                                <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                       id="publisher" name="publisher" value="{{ old('publisher', $game->publisher) }}">
                                @error('publisher')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Pricing -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="price" class="form-label required">Price ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0.99" max="999.99" 
                                           class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $game->price) }}">
                                </div>
                                @error('price')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4 pt-2">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_on_sale" name="is_on_sale" value="1"
                                           {{ $game->is_on_sale || old('is_on_sale') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_on_sale">
                                        On Sale
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="sale_price" class="form-label">Sale Price ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control @error('sale_price') is-invalid @enderror" 
                                           id="sale_price" name="sale_price" 
                                           value="{{ old('sale_price', $game->sale_price) }}"
                                           {{ $game->is_on_sale ? '' : 'disabled' }}>
                                </div>
                                @error('sale_price')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Stock & Rating -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="stock_quantity" class="form-label required">Stock Quantity</label>
                                <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                       id="stock_quantity" name="stock_quantity" 
                                       value="{{ old('stock_quantity', $game->stock_quantity) }}" 
                                       min="0" max="10000">
                                @error('stock_quantity')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="rating" class="form-label">Rating (0-10)</label>
                                <input type="number" step="0.1" min="0" max="10" 
                                       class="form-control @error('rating') is-invalid @enderror" 
                                       id="rating" name="rating" value="{{ old('rating', $game->rating) }}">
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4 pt-2">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_featured" name="is_featured" value="1"
                                           {{ $game->is_featured || old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        Featured Game
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image URL -->
                        <div class="mb-3">
                            <label for="image_url" class="form-label">Game Image URL</label>
                            <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                   id="image_url" name="image_url" 
                                   value="{{ old('image_url', $game->image_url) }}"
                                   placeholder="https://example.com/game-image.jpg">
                            @error('image_url')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <div>
                                <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('admin.games.delete', $game) }}" class="btn btn-danger me-2">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Update Game
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle sale price field
    document.getElementById('is_on_sale').addEventListener('change', function() {
        const salePriceInput = document.getElementById('sale_price');
        salePriceInput.disabled = !this.checked;
        if (!this.checked) {
            salePriceInput.value = '';
        }
    });
</script>
@endpush
@endsection