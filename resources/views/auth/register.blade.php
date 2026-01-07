@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Register</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Registration is disabled in this demo version.</p>
                <p>To access admin features, use HTTP Basic Authentication with the demo credentials.</p>
                
                <div class="alert alert-warning">
                    <strong>Note:</strong> This is a simplified demo for assignment purposes.
                    A full application would include user registration and proper authentication.
                </div>
                
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Go to Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection