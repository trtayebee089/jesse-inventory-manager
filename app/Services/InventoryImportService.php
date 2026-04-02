<?php

namespace App\Services;

use App\Models\ImportFile;
use App\Models\InventoryItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class InventoryImportService
{
    public function __construct(
        private FtpService $ftp,
        private FileParserService $parser,
    ) {}

    /**
     * Run a full sync: list FTP files, skip duplicates, import new/changed files.
     *
     * @return array{processed: int, skipped: int, failed: int}
     */
    public function sync(): array
    {
        $stats = ['processed' => 0, 'skipped' => 0, 'failed' => 0];

        $remoteFiles = $this->ftp->listFiles();

        Log::info('FTP sync: found ' . count($remoteFiles) . ' inventory file(s)');

        foreach ($remoteFiles as $file) {
            if ($this->shouldSkip($file)) {
                $stats['skipped']++;
                continue;
            }

            try {
                $this->importFile($file);
                $stats['processed']++;
            } catch (\Throwable $e) {
                $stats['failed']++;
                Log::error("FTP sync: failed to import {$file['path']}: {$e->getMessage()}");

                // Record the failure in import_files so admins can see it
                $this->recordFailure($file, $e->getMessage());
            }
        }

        return $stats;
    }

    /**
     * Determine if a file should be skipped.
     *
     * A file is skipped when an import_files record already exists with:
     *   - the same remote_path AND
     *   - the same last_modified_at timestamp AND
     *   - status = 'completed'
     *
     * This means:
     *   - If the client re-uploads the same filename with a new modified time, we re-process it.
     *   - If a previous import failed, we retry it.
     *   - If the file is truly unchanged, we skip it.
     */
    private function shouldSkip(array $file): bool
    {
        return ImportFile::where('remote_path', $file['path'])
            ->where('last_modified_at', Carbon::createFromTimestamp($file['lastModified']))
            ->where('status', 'completed')
            ->exists();
    }

    /**
     * Import a single file: download, parse, validate rows, upsert inventory.
     */
    private function importFile(array $file): void
    {
        $importRecord = ImportFile::create([
            'filename' => $file['filename'],
            'remote_path' => $file['path'],
            'last_modified_at' => Carbon::createFromTimestamp($file['lastModified']),
            'status' => 'processing',
        ]);

        $localPath = null;

        try {
            $localPath = $this->ftp->download($file['path']);

            // Compute file hash after download for additional duplicate detection
            $hash = md5_file($localPath);
            $importRecord->update(['file_hash' => $hash]);

            $parsed = $this->parser->parse($localPath);
            $rows = $parsed['rows'];

            $importRecord->update(['total_rows' => count($rows)]);

            $successCount = 0;
            $failedCount = 0;

            foreach ($rows as $index => $row) {
                $validation = $this->validateRow($row, $index);

                if ($validation !== null) {
                    $failedCount++;
                    Log::warning("Row {$index}: {$validation}");
                    continue;
                }

                $this->upsertInventoryItem($row, $importRecord);
                $successCount++;
            }

            $importRecord->update([
                'status' => 'completed',
                'success_rows' => $successCount,
                'failed_rows' => $failedCount,
                'processed_at' => now(),
            ]);

            Log::info("Imported {$file['filename']}: {$successCount} ok, {$failedCount} failed of " . count($rows) . " rows");
        } catch (\Throwable $e) {
            $importRecord->update([
                'status' => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 1000),
                'processed_at' => now(),
            ]);

            throw $e;
        } finally {
            // Clean up temp file
            if ($localPath && file_exists($localPath)) {
                unlink($localPath);
            }
        }
    }

    /**
     * Validate a single row. Returns error message or null if valid.
     */
    private function validateRow(array $row, int $index): ?string
    {
        $sku = trim($row['sku'] ?? '');
        if ($sku === '') {
            return "Missing SKU at row {$index}";
        }

        $qty = $row['qty'] ?? null;
        if ($qty === null || $qty === '' || ! is_numeric($qty)) {
            return "Invalid or missing qty at row {$index} (sku: {$sku})";
        }

        return null;
    }

    /**
     * Upsert an inventory item by SKU.
     *
     * Uses updateOrCreate so the latest file's values always win.
     * Since files are processed in lastModified ascending order,
     * the final state reflects the newest file.
     */
    private function upsertInventoryItem(array $row, ImportFile $importRecord): void
    {
        InventoryItem::updateOrCreate(
            ['sku' => trim($row['sku'])],
            [
                'qty' => (int) $row['qty'],
                'style' => isset($row['style']) ? trim($row['style']) : null,
                'color' => isset($row['color']) ? trim($row['color']) : null,
                'roll_lot' => isset($row['roll_lot']) ? trim($row['roll_lot']) : null,
                'source_file_id' => $importRecord->id,
                'last_synced_at' => now(),
            ]
        );
    }

    /**
     * Record a file-level failure without throwing.
     */
    private function recordFailure(array $file, string $message): void
    {
        try {
            ImportFile::updateOrCreate(
                [
                    'remote_path' => $file['path'],
                    'last_modified_at' => Carbon::createFromTimestamp($file['lastModified']),
                ],
                [
                    'filename' => $file['filename'],
                    'status' => 'failed',
                    'error_message' => mb_substr($message, 0, 1000),
                    'processed_at' => now(),
                ]
            );
        } catch (\Throwable $e) {
            Log::error("Could not record import failure: {$e->getMessage()}");
        }
    }
}
