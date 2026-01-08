@extends('layouts.app')
@section('title', 'Edit Platform')
@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header"><h4>Edit Platform</h4></div>
            <div class="card-body">
                <form action="{{ route('admin.platforms.store') }}" method="POST">
                    @csrf @method("PUT")
                    <div class="mb-3">
                        <label for="name" class="form-label">Platform Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.platforms.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Create Platform</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
