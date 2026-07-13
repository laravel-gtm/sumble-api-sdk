<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Laravel;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\ServiceProvider;
use LaravelGtm\SumbleSdk\SumbleConnector;
use LaravelGtm\SumbleSdk\SumbleSdk;
use Saloon\RateLimitPlugin\Stores\LaravelCacheStore;

class SumbleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/sumble-sdk.php', 'sumble-sdk');

        $this->app->singleton(SumbleConnector::class, function (): SumbleConnector {
            $configRepository = $this->app->make(ConfigRepository::class);
            $cacheFactory = $this->app->make(CacheFactory::class);
            /** @var array<string, mixed> $config */
            $config = (array) $configRepository->get('sumble-sdk', []);

            return new SumbleConnector(
                isset($config['base_url']) ? (string) $config['base_url'] : null,
                isset($config['token']) ? (string) $config['token'] : null,
                new LaravelCacheStore($cacheFactory->store()),
            );
        });

        $this->app->singleton(SumbleSdk::class, function (): SumbleSdk {
            return new SumbleSdk($this->app->make(SumbleConnector::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/sumble-sdk.php' => $this->app->configPath('sumble-sdk.php'),
            ], 'sumble-sdk-config');
        }
    }
}
