<?php

declare(strict_types=1);

namespace FifoQueue\FifoQueue\Console\Commands;

use Illuminate\Console\Command;

class FifoQueueCommand extends Command
{
    /**
     * The command signature.
     */
    protected $signature = 'fifo-redis-queue:placeholder';

    /**
     * The command description.
     */
    protected $description = 'Placeholder Artisan command shipped by the package fifo-redis-queue.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('FifoQueue placeholder command executed.');

        return self::SUCCESS;
    }
}
