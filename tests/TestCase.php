<?php

declare(strict_types=1);

namespace FifoQueue\FifoQueue\Tests;

use FifoQueue\FifoQueue\FifoQueueServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            FifoQueueServiceProvider::class,
        ];
    }
}
