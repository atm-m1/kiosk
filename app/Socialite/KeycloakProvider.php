<?php

namespace App\Socialite;

use SocialiteProviders\Keycloak\Provider as BaseKeycloakProvider;
use GuzzleHttp\ClientInterface;

class KeycloakProvider extends BaseKeycloakProvider
{
    protected function getHttpClient(): ClientInterface
    {
        return new \GuzzleHttp\Client([
            'verify' => config('services.keycloak.ca_cert') ?: false,
        ]);
    }
}