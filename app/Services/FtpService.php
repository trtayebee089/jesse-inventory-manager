<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FtpService
{
    /**
     * List inventory files on the FTP server.
     *
     * Returns an array of file metadata sorted by lastModified ascending,
     * so processing them in order means later files overwrite earlier ones.
     *
     * @return array<int, array{path: string, filename: string, lastModified: int, size: int}>
     */
    public function listFiles(): array
    {
        $disk = Storage::disk('ftp');
        $allFiles = $disk->files('/');

        $files = [];

        foreach ($allFiles as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            if (! in_array($ext, ['csv', 'xls', 'xlsx'])) {
                continue;
            }

            $lastModified = $disk->lastModified($path);

            $files[] = [
                'path' => $path,
                'filename' => basename($path),
                'lastModified' => $lastModified,
                'size' => $disk->size($path),
            ];
        }

        // Sort by lastModified ascending — later files processed last so they overwrite
        usort($files, fn ($a, $b) => $a['lastModified'] <=> $b['lastModified']);

        return $files;
    }

    /**
     * Download a file from FTP to local temp storage.
     *
     * @return string Local path to the downloaded file
     */
    public function download(string $remotePath): string
    {
        $disk = Storage::disk('ftp');
        $localDir = 'imports/tmp';
        $localPath = $localDir . '/' . basename($remotePath);

        Storage::disk('local')->put($localPath, $disk->get($remotePath));

        Log::info("FTP: Downloaded {$remotePath} to local {$localPath}");

        return Storage::disk('local')->path($localPath);
    }
}
