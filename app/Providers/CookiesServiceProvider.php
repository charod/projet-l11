<?php
namespace App\Providers;

use Whitecube\LaravelCookieConsent\Consent;
use Whitecube\LaravelCookieConsent\Facades\Cookies;
use Whitecube\LaravelCookieConsent\CookiesServiceProvider as ServiceProvider;

class CookiesServiceProvider extends ServiceProvider
{
    protected function registerCookies(): void
    {
        // Cookies essentiels
        Cookies::essentials()
            ->session()
            ->csrf();

        // Google Analytics (facultatif)
        Cookies::analytics()
            ->google(
                id: config('cookieconsent.google_analytics.id'),
                anonymizeIp: config('cookieconsent.google_analytics.anonymize_ip')
            );

        // Exemple de cookie personnalisé (préférence utilisateur)
        Cookies::optional()
            ->name('darkmode_enabled')
            ->description('Mémorise si l’utilisateur préfère le mode sombre.')
            ->duration(60 * 24 * 365) // 1 an
            ->accepted(fn(Consent $consent) => $consent->cookie(value: 'true'));
    }
       
}