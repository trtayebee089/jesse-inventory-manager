<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = InventoryItem::query();

        if ($request->filled('sku')) {
            $query->where('sku', 'like', '%' . $request->input('sku') . '%');
        }

        if ($request->filled('style')) {
            $query->where('style', 'like', '%' . $request->input('style') . '%');
        }

        if ($request->filled('color')) {
            $query->where('color', 'like', '%' . $request->input('color') . '%');
        }

        if ($request->filled('roll_lot')) {
            $query->where('roll_lot', 'like', '%' . $request->input('roll_lot') . '%');
        }

        $items = $query
            ->orderBy('sku')
            ->paginate($request->input('per_page', 25));

        return response()->json($items);
    }
}
