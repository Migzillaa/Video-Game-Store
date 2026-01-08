<?php

namespace App\Rules;

use App\Services\RawgApiService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GameExistsInApi implements ValidationRule
{
    protected $releaseYear;

    public function __construct($releaseYear = null)
    {
        $this->releaseYear = $releaseYear;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $apiService = new RawgApiService();
        $result = $apiService->validateGameExists($value, $this->releaseYear);

        if (!$result['exists']) {
            $message = $result['message'];
            
            if (!empty($result['suggestions'])) {
                $suggestions = collect($result['suggestions'])
                    ->take(3)
                    ->map(function ($suggestion) {
                        return "{$suggestion['name']} ({$suggestion['year']})";
                    })
                    ->implode(', ');
                
                $message .= " Did you mean: {$suggestions}?";
            }
            
            $fail($message);
        }
    }
}