<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('browser_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_type')->default('snapshot'); // 'live', 'snapshot', 'manual', 'browser_closed'
            $table->boolean('is_active')->default(false); // Sadece o anki canlı durumda true olacak
            $table->integer('windows_count');
            $table->integer('tabs_count');
            $table->json('payload'); // Pencereler, sekmeler ve fav_icon'lar

            // Performans ve hızlı arama/listeleme için indeksler
            $table->index(['is_active', 'session_type']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('active_browser_sessions');
    }
};
