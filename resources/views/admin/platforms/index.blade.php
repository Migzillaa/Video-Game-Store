@extends('layouts.app')
@section('title', 'Manage Platforms')
@section('content')
<div class="row mb-4">
    <div class="col-md-8"><h1><i class="fas fa-desktop"></i> Manage Platforms</h1></div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.platforms.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Platform
        </a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        @if($platforms->count() > 0)
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Slug</th><th>Games</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($platforms as $platform)
                        <tr>
                            <td>{{ $platform->name }}</td>
                            <td><code>{{ $platform->slug }}</code></td>
                            <td><span class="badge bg-info">{{ $platform->games_count ?? 0 }}</span></td>
                            <td>
                                <a href="{{ route('admin.platforms.edit', $platform) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.platforms.destroy', $platform) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this platform?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center text-muted">No platforms found. <a href="{{ route('admin.platforms.create') }}">Add your first platform!</a></p>
        @endif
    </div>
</div>
@endsection
