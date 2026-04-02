<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportFile extends Model
{
    protected $fillable = [
        'filename',
        'remote_path',
        'file_hash',
        'last_modified_at',
        'status',
        'total_rows',
        'success_rows',
        'failed_rows',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'last_modified_at' => 'datetime',
            'processed_at' => 'datetime',
            'total_rows' => 'integer',
            'success_rows' => 'integer',
            'failed_rows' => 'integer',
        ];
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class, 'source_file_id');
    }
}
