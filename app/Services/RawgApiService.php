<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class RawgApiService
{
    protected $client;
    protected $apiKey;
    protected $baseUrl = 'https://api.rawg.io/api';

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 10,
            'verify' => false, // Only for local development
        ]);
        
        // Get API key from .env or use a demo key
        $this->apiKey = env('RAWG_API_KEY', 'demo-key');
    }

    /**
     * Validate if a game exists in RAWG database
     */
    public function validateGameExists(string $title, int $releaseYear = null): array
    {
        try {
            $response = $this->client->get($this->baseUrl . '/games', [
                'query' => [
                    'key' => $this->apiKey,
                    'search' => $title,
                    'page_size' => 5,
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            
            if (empty($data['results'])) {
                return [
                    'exists' => false,
                    'message' => 'Game not found in RAWG database.',
                    'suggestions' => []
                ];
            }

            $matches = [];
            foreach ($data['results'] as $game) {
                $gameYear = date('Y', strtotime($game['released'] ?? ''));
                
                // Check for close matches
                $similarity = $this->calculateSimilarity($title, $game['name']);
                
                $matches[] = [
                    'name' => $game['name'],
                    'released' => $game['released'] ?? 'Unknown',
                    'rating' => $game['rating'] ?? 0,
                    'similarity' => $similarity,
                    'year' => $gameYear,
                ];
            }

            // Check for exact or close match
            $exactMatch = collect($matches)->first(function ($match) use ($title, $releaseYear) {
                $titleMatch = $this->calculateSimilarity($title, $match['name']) >= 90;
                $yearMatch = !$releaseYear || 
                           !$match['year'] || 
                           abs($releaseYear - $match['year']) <= 1;
                
                return $titleMatch && $yearMatch;
            });

            return [
                'exists' => (bool)$exactMatch,
                'message' => $exactMatch 
                    ? 'Game found in RAWG database!' 
                    : 'Game not found. Check suggestions below.',
                'suggestions' => $matches,
                'match' => $exactMatch
            ];

        } catch (\Exception $e) {
            Log::error('RAWG API Error: ' . $e->getMessage());
            
            return [
                'exists' => false,
                'message' => 'Unable to verify game. API service unavailable.',
                'suggestions' => []
            ];
        }
    }

    /**
     * Calculate similarity between two strings
     */
    private function calculateSimilarity(string $string1, string $string2): int
    {
        similar_text(
            strtolower($string1),
            strtolower($string2),
            $percent
        );
        
        return (int)$percent;
    }

    /**
     * Get game suggestions based on search
     */
    public function getGameSuggestions(string $searchTerm): array
    {
        try {
            $response = $this->client->get($this->baseUrl . '/games', [
                'query' => [
                    'key' => $this->apiKey,
                    'search' => $searchTerm,
                    'page_size' => 10,
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            
            return array_map(function ($game) {
                return [
                    'name' => $game['name'],
                    'released' => $game['released'] ?? 'Unknown',
                    'rating' => $game['rating'] ?? 0,
                    'background_image' => $game['background_image'] ?? null,
                ];
            }, $data['results'] ?? []);

        } catch (\Exception $e) {
            Log::error('RAWG API Suggestions Error: ' . $e->getMessage());
            return [];
        }
    }
}