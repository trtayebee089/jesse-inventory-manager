<?php

namespace App\Http\Controllers;

use App\Models\ImportFile;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $lastImport = ImportFile::orderByDesc('created_at')->first();

        return response()->json([
            'inventory_count' => InventoryItem::count(),
            'total_imports' => ImportFile::count(),
            'successful_imports' => ImportFile::where('status', 'completed')->count(),
            'failed_imports' => ImportFile::where('status', 'failed')->count(),
            'user_count' => User::count(),
            'last_sync' => $lastImport ? [
                'filename' => $lastImport->filename,
                'status' => $lastImport->status,
                'processed_at' => $lastImport->processed_at?->toDateTimeString(),
                'success_rows' => $lastImport->success_rows,
                'failed_rows' => $lastImport->failed_rows,
            ] : null,
        ]);
    }
}
