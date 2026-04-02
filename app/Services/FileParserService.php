<?php

namespace App\Services;

use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class FileParserService
{
    /**
     * Header aliases — maps common variations to the canonical column names.
     */
    private const HEADER_MAP = [
        'sku'      => 'sku',
        'sku_code' => 'sku',
        'item'     => 'sku',
        'item_no'  => 'sku',
        'item_number' => 'sku',

        'qty'      => 'qty',
        'quantity' => 'qty',
        'on_hand'  => 'qty',
        'stock'    => 'qty',

        'style'    => 'style',
        'style_no' => 'style',

        'color'    => 'color',
        'colour'   => 'color',
        'color_code' => 'color',

        'roll_lot' => 'roll_lot',
        'roll'     => 'roll_lot',
        'lot'      => 'roll_lot',
        'lot_no'   => 'roll_lot',
        'roll_no'  => 'roll_lot',
    ];

    /**
     * Parse a local CSV/XLS/XLSX file into normalized rows.
     *
     * @return array{headers: array, rows: array<int, array>}
     */
    public function parse(string $localPath): array
    {
        $raw = Excel::toArray(null, $localPath);

        if (empty($raw) || empty($raw[0])) {
            return ['headers' => [], 'rows' => []];
        }

        // First sheet only
        $sheet = $raw[0];
        $rawHeaders = array_shift($sheet);

        $headers = $this->normalizeHeaders($rawHeaders);

        $rows = [];
        foreach ($sheet as $rowIndex => $rowData) {
            $mapped = [];
            foreach ($headers as $colIndex => $headerName) {
                if ($headerName === null) {
                    continue;
                }
                $mapped[$headerName] = $rowData[$colIndex] ?? null;
            }
            $rows[] = $mapped;
        }

        return ['headers' => array_filter($headers), 'rows' => $rows];
    }

    /**
     * Normalize raw header strings to canonical column names.
     *
     * Converts "Style No.", " QTY ", "Roll/Lot" etc. into snake_case
     * then looks them up in the alias map.
     */
    private function normalizeHeaders(array $rawHeaders): array
    {
        return array_map(function ($header) {
            if ($header === null || trim($header) === '') {
                return null;
            }

            $key = Str::snake(trim(strtolower($header)));
            // Remove trailing/leading underscores from conversion
            $key = trim($key, '_');
            // Collapse double underscores
            $key = preg_replace('/__+/', '_', $key);

            return self::HEADER_MAP[$key] ?? null;
        }, $rawHeaders);
    }
}
