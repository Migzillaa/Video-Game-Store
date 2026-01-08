@extends('layouts.app')
@section('title', 'Manage Genres')
@section('content')
<div class="row mb-4">
    <div class="col-md-8"><h1><i class="fas fa-tags"></i> Manage Genres</h1></div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.genres.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Genre
        </a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        @if($genres->count() > 0)
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Slug</th><th>Games</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($genres as $genre)
                        <tr>
                            <td>{{ $genre->name }}</td>
                            <td><code>{{ $genre->slug }}</code></td>
                            <td><span class="badge bg-info">{{ $genre->games_count ?? 0 }}</span></td>
                            <td>
                                <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this genre?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center text-muted">No genres found. <a href="{{ route('admin.genres.create') }}">Add your first genre!</a></p>
        @endif
    </div>
</div>
@endsection
