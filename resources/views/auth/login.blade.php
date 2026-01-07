@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">For this demo, we're using HTTP Basic Authentication for admin access.</p>
                <p>To access admin features, you'll be prompted for credentials when visiting admin pages.</p>
                
                <div class="alert alert-info">
                    <strong>Demo Credentials:</strong><br>
                    Username: admin@example.com<br>
                    Password: password123
                </div>
                
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    Go to Admin Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection