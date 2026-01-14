@extends('layouts.app')

@section('title', 'Edit Genre: ' . $genre->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.genres.index') }}">Genres</a></li>
                    <li class="breadcrumb-item active">Edit: {{ $genre->name }}</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-edit"></i> Edit Genre: {{ $genre->name }}</h3>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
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
                    
                    <form action="{{ route('admin.genres.update', $genre) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Genre Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ old('name', $genre->name) }}" required>
                            <small class="text-muted">Changing the name will also update the slug.</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="3">{{ old('description', $genre->description) }}</textarea>
                        </div>
                        
                        <!-- Current Info -->
                        <div class="card mb-4">
                            <div class="card-body bg-light">
                                <h6>Current Information:</h6>
                                <p class="mb-1"><strong>Slug:</strong> {{ $genre->slug }}</p>
                                <p class="mb-1"><strong>Games:</strong> {{ $genre->games()->count() }}</p>
                                <p class="mb-0"><strong>Created:</strong> {{ $genre->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.genres.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancel
                            </a>
                            <div>
                                <a href="{{ route('admin.genres.delete', $genre) }}" class="btn btn-danger me-2">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection