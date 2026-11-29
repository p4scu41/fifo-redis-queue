<?php

declare(strict_types=1);

namespace FifoQueue\FifoQueue;

use FifoQueue\FifoQueue\Console\Commands\FifoQueueCommand;
use Illuminate\Support\ServiceProvider;

class FifoQueueServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/fifo-redis-queue.php', 'fifo-redis-queue');

        $this->app->singleton(FifoQueue::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/fifo-redis-queue.php');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/fifo-redis-queue.php' => config_path('fifo-redis-queue.php'),
        ], ['fifo-redis-queue', 'fifo-redis-queue-config']);

        $this->commands([
            FifoQueueCommand::class,
        ]);
    }
}
