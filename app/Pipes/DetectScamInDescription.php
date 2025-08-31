<?php
namespace App\Pipes;

use Closure;
use App\Services\ScamDetector;

class DetectScamInDescription
{
    protected ScamDetector $detector;

    public function __construct(ScamDetector $detector)
    {
        $this->detector = $detector;
    }

    public function handle(array $data, Closure $next)
    {
        if ($this->detector->isScam($data['description'])) {
            throw new \App\Exceptions\ScamDetectedException("Contenu suspecté d’être une arnaque");

        }

        return $next($data);
    }
}
