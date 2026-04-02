<?php

namespace App\Console\Commands;

use App\Services\InventoryImportService;
use Illuminate\Console\Command;

class SyncFtpInventory extends Command
{
    protected $signature = 'inventory:sync-ftp';

    protected $description = 'Download and import inventory files from the FTP server';

    public function handle(InventoryImportService $service): int
    {
        $this->info('Starting FTP inventory sync...');

        try {
            $stats = $service->sync();

            $this->info("Sync complete: {$stats['processed']} imported, {$stats['skipped']} skipped, {$stats['failed']} failed.");

            return $stats['failed'] > 0 ? self::FAILURE : self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Sync aborted: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
