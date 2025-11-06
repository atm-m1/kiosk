<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use WorkOS\WorkOS;
use BladeUI\Icons\Factory;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;
use App\Socialite\KeycloakProvider;
use SocialiteProviders\Microsoft\Provider as MicrosoftProvider;
use SocialiteProviders\Azure\Provider as AzureProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        WorkOS::setApiKey(config('services.workos.secret'));
        WorkOS::setClientId(config('services.workos.client_id'));


        Event::listen(SocialiteWasCalled::class, function (SocialiteWasCalled $event) {
            $event->extendSocialite('keycloak', KeycloakProvider::class);
            $event->extendSocialite('microsoft', MicrosoftProvider::class);
            $event->extendSocialite('azure', AzureProvider::class);
        });

        $this->callAfterResolving(Factory::class, function (Factory $factory) {
            $factory->add('myicons', [
                'path' => base_path() . '/resources/svg',
                'prefix' => 'myicon',
            ]);
        });
    }
}

// public static function getApiKey()
// {
//     if (isset(self::$apiKey)) {
//         return self::$apiKey;
//     }

//     $envValue = self::getEnvVariable("WORKOS_API_KEY");

//     if ($envValue) {
//         self::$apiKey = $envValue;
//         return self::$apiKey;
//     }

//     // Fallback to Laravel config if env variable is not found
//     if (function_exists('config')) {
//         $configValue = config('services.workos.secret');
//         if ($configValue) {
//             self::$apiKey = $configValue;
//             return self::$apiKey;
//         }
//     }
//     throw new \WorkOS\Exception\ConfigurationException("\$apiKey is required");
// }
