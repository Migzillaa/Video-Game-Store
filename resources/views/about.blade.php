@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-info-circle"></i> About Game Store</h2>
            </div>
            <div class="card-body">
                <h4>Welcome to Game Store!</h4>
                <p>Game Store is a demonstration e-commerce website built with Laravel 10 for a server-side scripting assignment.</p>
                
                <h5 class="mt-4">Features Implemented:</h5>
                <ul>
                    <li><strong>Full CRUD Operations:</strong> Create, Read, Update, Delete functionality for games</li>
                    <li><strong>SEO-Friendly URLs:</strong> Using slugs for clean, readable URLs</li>
                    <li><strong>MVC Architecture:</strong> Proper separation of Models, Views, and Controllers</li>
                    <li><strong>Filtering & Sorting:</strong> Filter by genre/platform, sort by price/rating/release date</li>
                    <li><strong>Admin Panel:</strong> Protected area for managing content</li>
                    <li><strong>Responsive Design:</strong> Works on mobile, tablet, and desktop</li>
                </ul>
                
                <h5 class="mt-4">Technical Stack:</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fab fa-php fa-3x text-primary"></i>
                                <h5>Laravel 10</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-database fa-3x text-success"></i>
                                <h5>MySQL</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fab fa-bootstrap fa-3x text-purple"></i>
                                <h5>Bootstrap 5</h5>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <h6><i class="fas fa-graduation-cap"></i> Assignment Details</h6>
                    <p>This project demonstrates server-side scripting concepts including:</p>
                    <ul class="mb-0">
                        <li>Database design with relationships</li>
                        <li>Form validation and error handling</li>
                        <li>User authentication and authorization</li>
                        <li>RESTful routing and controllers</li>
                        <li>Blade templating engine</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection