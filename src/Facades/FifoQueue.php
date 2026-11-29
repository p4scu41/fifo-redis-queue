<?php

declare(strict_types=1);

namespace FifoQueue\FifoQueue\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \FifoQueue\FifoQueue\FifoQueue
 */
class FifoQueue extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \FifoQueue\FifoQueue\FifoQueue::class;
    }
}
