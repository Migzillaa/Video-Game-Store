@extends('layouts.app')

@section('title', 'Genre: ' . $genre->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.genres.index') }}">Genres</a></li>
                    <li class="breadcrumb-item active">{{ $genre->name }}</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-tag"></i> Genre Details: {{ $genre->name }}
                    </h3>
                </div>
                
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table">
                                <tr>
                                    <th style="width: 30%">Name:</th>
                                    <td>{{ $genre->name }}</td>
                                </tr>
                                <tr>
                                    <th>Slug:</th>
                                    <td><code>{{ $genre->slug }}</code></td>
                                </tr>
                                <tr>
                                    <th>Games Count:</th>
                                    <td>
                                        <span class="badge bg-primary">{{ $genre->games_count }}</span>
                                        @if($genre->games_count > 0)
                                            <a href="{{ route('games.by-genre', $genre->slug) }}" class="btn btn-sm btn-outline-primary ms-2">
                                                View Games
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $genre->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated:</th>
                                    <td>{{ $genre->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($genre->description)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Description</h5>
                            </div>
                            <div class="card-body">
                                {{ $genre->description }}
                            </div>
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.genres.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.genres.delete', $genre) }}" class="btn btn-danger ms-2">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection