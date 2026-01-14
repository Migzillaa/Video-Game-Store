@extends('layouts.app')

@section('title', 'Manage Genres')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Manage Genres</li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-tags"></i> Manage Genres
                    </h3>
                    <a href="{{ route('admin.genres.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Genre
                    </a>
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
                    
                    @if($genres->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Games Count</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($genres as $genre)
                                        <tr>
                                            <td>{{ $genre->id }}</td>
                                            <td>
                                                <strong>{{ $genre->name }}</strong>
                                                @if($genre->description)
                                                    <br><small class="text-muted">{{ Str::limit($genre->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td><code>{{ $genre->slug }}</code></td>
                                            <td>
                                                <span class="badge bg-primary">{{ $genre->games_count ?? 0 }}</span>
                                            </td>
                                            <td>{{ $genre->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    <a href="{{ route('admin.genres.edit', $genre) }}" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    @if($genre->games_count == 0)
                                                        <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST" 
                                                            class="d-inline" onsubmit="return confirmDelete('{{ $genre->name }}')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary" disabled
                                                                title="Cannot delete - has {{ $genre->games_count }} games">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $genres->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                            <h4>No Genres Found</h4>
                            <p class="text-muted">Add your first genre to get started!</p>
                            <a href="{{ route('admin.genres.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Add First Genre
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection