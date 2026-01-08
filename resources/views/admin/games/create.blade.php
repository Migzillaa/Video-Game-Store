@extends('layouts.app')

@section('title', 'Add New Game')

@push('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .api-suggestion {
        cursor: pointer;
        transition: all 0.3s;
    }
    .api-suggestion:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    .validation-error {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
    }
    .form-label.required:after {
        content: " *";
        color: #dc3545;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Games</a></li>
                    <li class="breadcrumb-item active">Add New Game</li>
                </ol>
            </nav>
            
            <div class="card form-container">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Add New Game
                        <small class="text-muted">All fields are validated with RAWG API</small>
                    </h3>
                </div>
                
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- API Suggestions Search -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-search"></i> Find Game Information
                                <small>Search RAWG database for accurate game data</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.games.create') }}" class="row g-3">
                                <div class="col-md-9">
                                    <input type="text" name="search_title" class="form-control" 
                                        placeholder="Search for game title (e.g., 'The Witcher 3')" 
                                        value="{{ request('search_title', old('search_title')) }}">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search"></i> Search API
                                    </button>
                                </div>
                            </form>
                            
                            @if(request()->has('search_title') && isset($suggestions))
                                @if(count($suggestions) > 0)
                                    <div class="mt-3">
                                        <h6>API Suggestions for "{{ request('search_title') }}":</h6>
                                        <div class="list-group">
                                            @foreach($suggestions as $suggestion)
                                                <a href="#" class="list-group-item list-group-item-action api-suggestion"
                                                onclick="fillFormFromSuggestion({{ json_encode($suggestion) }})">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <h6 class="mb-1">{{ $suggestion['name'] }}</h6>
                                                        <small class="text-muted">{{ $suggestion['released'] ?? 'Unknown' }}</small>
                                                    </div>
                                                    <p class="mb-1">Rating: {{ $suggestion['rating'] ?? 'N/A' }}/5</p>
                                                    @if(isset($suggestion['background_image']) && $suggestion['background_image'])
                                                        <img src="{{ $suggestion['background_image'] }}" 
                                                            alt="{{ $suggestion['name'] }}" 
                                                            class="img-thumbnail mt-2" style="max-height: 100px;">
                                                    @endif
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        No results found for "{{ request('search_title') }}".
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                    
                    <!-- Main Form -->
                    <form action="{{ route('admin.games.store') }}" method="POST">
                        @csrf
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Note:</strong> All game titles are validated against the RAWG Video Games Database.
                            Fields marked with * are required.
                        </div>
                        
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
                        
                        <!-- Title & Basic Info -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label required">Game Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Enter exact game title as it appears in databases">
                                @error('title')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Will be validated with RAWG API</small>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="release_year" class="form-label required">Release Year</label>
                                <input type="number" class="form-control @error('release_year') is-invalid @enderror" 
                                       id="release_year" name="release_year" value="{{ old('release_year') }}"
                                       min="1980" max="{{ date('Y') + 2 }}">
                                @error('release_year')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Category Selection -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="genre_id" class="form-label required">Genre</label>
                                <select class="form-select @error('genre_id') is-invalid @enderror" 
                                        id="genre_id" name="genre_id">
                                    <option value="">Select Genre</option>
                                    @foreach($genres as $genre)
                                        <option value="{{ $genre->id }}" 
                                            {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                                            {{ $genre->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('genre_id')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="platform_id" class="form-label required">Platform</label>
                                <select class="form-select @error('platform_id') is-invalid @enderror" 
                                        id="platform_id" name="platform_id">
                                    <option value="">Select Platform</option>
                                    @foreach($platforms as $platform)
                                        <option value="{{ $platform->id }}" 
                                            {{ old('platform_id') == $platform->id ? 'selected' : '' }}>
                                            {{ $platform->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('platform_id')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label required">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="validation-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Developer & Publisher -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="developer" class="form-label required">Developer</label>
                                <input type="text" class="form-control @error('developer') is-invalid @enderror" 
                                       id="developer" name="developer" value="{{ old('developer') }}">
                                @error('developer')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="publisher" class="form-label">Publisher (Optional)</label>
                                <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                       id="publisher" name="publisher" value="{{ old('publisher') }}">
                                @error('publisher')
                                    <div class="validation-error">{{ $message }}</div>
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
                                           id="price" name="price" value="{{ old('price') }}">
                                </div>
                                @error('price')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4 pt-2">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_on_sale" name="is_on_sale" value="1"
                                           {{ old('is_on_sale') ? 'checked' : '' }}>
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
                                           id="sale_price" name="sale_price" value="{{ old('sale_price') }}"
                                           disabled>
                                </div>
                                @error('sale_price')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Stock & Rating -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="stock_quantity" class="form-label required">Stock Quantity</label>
                                <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                       id="stock_quantity" name="stock_quantity" 
                                       value="{{ old('stock_quantity', 0) }}" min="0" max="10000">
                                @error('stock_quantity')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="rating" class="form-label">Rating (0-10)</label>
                                <input type="number" step="0.1" min="0" max="10" 
                                       class="form-control @error('rating') is-invalid @enderror" 
                                       id="rating" name="rating" value="{{ old('rating') }}">
                                @error('rating')
                                    <div class="validation-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4 pt-2">
                                    <input class="form-check-input" type="checkbox" 
                                           id="is_featured" name="is_featured" value="1"
                                           {{ old('is_featured') ? 'checked' : '' }}>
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
                                   id="image_url" name="image_url" value="{{ old('image_url') }}"
                                   placeholder="https://example.com/game-image.jpg">
                            @error('image_url')
                                <div class="validation-error">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Recommended: Use image from RAWG database</small>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Create Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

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
    
    // Auto-fill form from API suggestion
    function fillFormFromSuggestion(suggestion) {
        document.getElementById('title').value = suggestion.name;
        
        if (suggestion.released && suggestion.released !== 'Unknown') {
            const releaseYear = new Date(suggestion.released).getFullYear();
            document.getElementById('release_year').value = releaseYear;
        }
        
        if (suggestion.rating) {
            // Convert 5-star rating to 10-point scale
            const rating10 = suggestion.rating * 2;
            document.getElementById('rating').value = rating10.toFixed(1);
        }
        
        if (suggestion.background_image) {
            document.getElementById('image_url').value = suggestion.background_image;
        }
        
        // Show success message
        alert('Form filled with data from: ' + suggestion.name);
    }
    
    // Real-time validation feedback
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '' && this.hasAttribute('required')) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
    });
</script>
@endpush