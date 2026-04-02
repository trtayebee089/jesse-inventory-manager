<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    protected $fillable = [
        'sku',
        'qty',
        'style',
        'color',
        'roll_lot',
        'source_file_id',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'last_synced_at' => 'datetime',
        ];
    }

    public function sourceFile(): BelongsTo
    {
        return $this->belongsTo(ImportFile::class, 'source_file_id');
    }
}
