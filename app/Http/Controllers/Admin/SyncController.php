<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;

class SyncController extends Controller
{
    public function trigger(): JsonResponse
    {
        $exitCode = Artisan::call('inventory:sync-ftp');
        $output = Artisan::output();

        return response()->json([
            'success' => $exitCode === 0,
            'output' => trim($output),
        ], $exitCode === 0 ? 200 : 500);
    }
}
