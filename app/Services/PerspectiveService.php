<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class PerspectiveService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.perspective.key');
    }
public function analyzeText($text)
{
    $url = "https://commentanalyzer.googleapis.com/v1alpha1/comments:analyze?key={$this->apiKey}";

    $payload = [
        'comment' => ['text' => $text],
        'requestedAttributes' => [
            'TOXICITY' => (object)[],
            'INSULT' => (object)[],
            'THREAT' => (object)[],
           
            'PROFANITY' => (object)[],
        ],
        'languages' => ['fr'],
    ];

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
    ])->post($url, $payload);

    if ($response->successful()) {
        $json = $response->json();
        return $json['attributeScores'] ?? [];
    } else {
        logger()->error('Perspective API error', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);
        return null;
    }
}


}
