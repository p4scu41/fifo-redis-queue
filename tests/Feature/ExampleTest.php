<?php

declare(strict_types=1);

use FifoQueue\FifoQueue\FifoQueue;

it('resolves the singleton', function () {
    expect(app(FifoQueue::class))->toBeInstanceOf(FifoQueue::class);
});

it('returns the same instance from the container', function () {
    expect(app(FifoQueue::class))->toBe(app(FifoQueue::class));
});

it('merges the package config', function () {
    expect(config('fifo-redis-queue.placeholder'))->toBe('default');
});

it('registers the artisan command', function () {
    $this->artisan('fifo-redis-queue:placeholder')
        ->expectsOutputToContain('FifoQueue placeholder command executed.')
        ->assertSuccessful();
});
