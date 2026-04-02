<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImportFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImportFileController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $imports = ImportFile::query()
            ->orderByDesc('created_at')
            ->paginate($request->input('per_page', 20));

        return response()->json($imports);
    }

    public function show(ImportFile $importFile): JsonResponse
    {
        return response()->json($importFile);
    }
}
