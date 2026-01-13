<div class="col-md-4 col-lg-3 mb-4">
    <div class="card game-card h-100">
        @if($game->is_on_sale)
            <div class="position-absolute top-0 end-0 m-2">
                <span class="badge bg-danger">SAVE {{ $game->discountPercentage }}%</span>
            </div>
        @endif

        @if($game->is_featured)
            <div class="position-absolute top-0 start-0 m-2">
                <span class="badge bg-warning">FEATURED</span>
            </div>
        @endif
        
        @if($game->image_url)
            <img src="{{ $game->image_url }}" class="card-img-top game-img" alt="{{ $game->title }}">
        @else
            <div class="card-img-top game-img bg-secondary d-flex align-items-center justify-content-center">
                <i class="fas fa-gamepad fa-3x text-light"></i>
            </div>
        @endif
        
        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $game->title }}</h5>
            <p class="card-text">
                <span class="badge bg-info">{{ $game->genre->name }}</span>
                <span class="badge bg-secondary">{{ $game->platform->name }}</span>
            </p>
            
            <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        @if($game->is_on_sale && $game->sale_price)
                            <span class="text-muted text-decoration-line-through">${{ $game->price }}</span>
                            <span class="h5 text-danger ms-2">${{ $game->sale_price }}</span>
                        @else
                            <span class="h5">${{ $game->price }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($game->rating / 2))
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                            <small>({{ $game->rating }})</small>
                        </span>
                    </div>
                </div>
                
                <a href="{{ route('games.show', $game->slug) }}" class="btn btn-primary w-100 mt-2">
                    <i class="fas fa-eye"></i> View Details
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="card-footer bg-transparent border-top-0 pt-0">
                            <form action="{{ route('admin.games.destroy', $game) }}" 
                                method="POST" 
                                onsubmit="return confirm('Delete {{ $game->title }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                    <i class="fas fa-trash"></i> Delete Game
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
