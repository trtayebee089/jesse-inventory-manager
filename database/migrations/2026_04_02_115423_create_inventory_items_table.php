<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->integer('qty')->default(0);
            $table->string('style')->nullable();
            $table->string('color')->nullable();
            $table->string('roll_lot')->nullable();
            $table->foreignId('source_file_id')->nullable()->constrained('import_files')->nullOnDelete();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index('style');
            $table->index('color');
            $table->index('roll_lot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
