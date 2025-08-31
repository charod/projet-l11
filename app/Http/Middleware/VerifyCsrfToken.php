<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Les routes que tu veux exclure de la protection CSRF.
     *
     * @var array
     */
    protected $except = [
        'photos/*', // Exclure la vérification CSRF pour la suppression des photos
    ];
}
