@extends('layouts.app')

@section('title', 'Edit Game: ' . $game->title)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Edit Game: {{ $game->title }}
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.games.update', $game) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-12 mb-4">
                            <h5 class="border-bottom pb-2">Basic Information</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Game Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $game->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="developer" class="form-label">Developer *</label>
                            <input type="text" class="form-control @error('developer') is-invalid @enderror" 
                                   id="developer" name="developer" value="{{ old('developer', $game->developer) }}" required>
                            @error('developer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $game->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Category & Pricing -->
                        <div class="col-md-12 mb-4">
                            <h5 class="border-bottom pb-2">Category & Pricing</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="genre_id" class="form-label">Genre *</label>
                            <select class="form-select @error('genre_id') is-invalid @enderror" 
                                    id="genre_id" name="genre_id" required>
                                <option value="">Select Genre</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->id }}" {{ old('genre_id', $game->genre_id) == $genre->id ? 'selected' : '' }}>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="platform_id" class="form-label">Platform *</label>
                            <select class="form-select @error('platform_id') is-invalid @enderror" 
                                    id="platform_id" name="platform_id" required>
                                <option value="">Select Platform</option>
                                @foreach($platforms as $platform)
                                    <option value="{{ $platform->id }}" {{ old('platform_id', $game->platform_id) == $platform->id ? 'selected' : '' }}>
                                        {{ $platform->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('platform_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Price ($) *</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" 
                                   id="price" name="price" value="{{ old('price', $game->price) }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="release_year" class="form-label">Release Year *</label>
                            <input type="number" class="form-control @error('release_year') is-invalid @enderror" 
                                   id="release_year" name="release_year" 
                                   min="1900" max="{{ date('Y') + 2 }}" value="{{ old('release_year', $game->release_year) }}" required>
                            @error('release_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="rating" class="form-label">Rating (0-10)</label>
                            <input type="number" step="0.1" min="0" max="10" class="form-control @error('rating') is-invalid @enderror" 
                                   id="rating" name="rating" value="{{ old('rating', $game->rating) }}">
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Additional Details -->
                        <div class="col-md-12 mb-4">
                            <h5 class="border-bottom pb-2">Additional Details</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                   id="publisher" name="publisher" value="{{ old('publisher', $game->publisher) }}">
                            @error('publisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Stock quantity field -->
                        <div class="mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                id="stock_quantity" name="stock_quantity" 
                                value="{{ old('stock_quantity', $game->stock_quantity) }}" 
                                min="0" max="10000" required>
                            @error('stock_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="image_url" class="form-label">Image URL</label>
                            <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                   id="image_url" name="image_url" value="{{ old('image_url', $game->image_url) }}" 
                                   placeholder="https://example.com/image.jpg">
                            @error('image_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($game->image_url)
                                <div class="mt-2">
                                    <img src="{{ $game->image_url }}" alt="Current image" style="max-width: 200px; max-height: 150px;" class="img-thumbnail">
                                </div>
                            @endif
                        </div>
                        
                        <!-- Flags & Status -->
                        <div class="col-md-12 mb-4">
                            <h5 class="border-bottom pb-2">Flags & Status</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                       value="1" {{ old('is_featured', $game->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">Featured Game</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_on_sale" name="is_on_sale" 
                                       value="1" {{ old('is_on_sale', $game->is_on_sale) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_on_sale">On Sale</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sale_price" class="form-label">Sale Price ($)</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('sale_price') is-invalid @enderror" 
                                   id="sale_price" name="sale_price" value="{{ old('sale_price', $game->sale_price) }}">
                            @error('sale_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.games.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancel
                                </a>
                                <div>
                                    <a href="{{ route('games.show', $game->slug) }}" class="btn btn-info">
                                        <i class="fas fa-eye"></i> View Game
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Update Game
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const onSaleCheckbox = document.getElementById('is_on_sale');
        const salePriceInput = document.getElementById('sale_price');
        
        function toggleSalePrice() {
            salePriceInput.disabled = !onSaleCheckbox.checked;
        }
        
        onSaleCheckbox.addEventListener('change', toggleSalePrice);
        toggleSalePrice(); // Initial state
    });
</script>
@endpush