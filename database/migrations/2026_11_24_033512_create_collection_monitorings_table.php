<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_monitorings', function (Blueprint $table) {
            $table->id();
            $table->string('activity_id', 20)->unique();
            $table->string('area_route', 191);
            $table->string('assigned_worker', 150);
            $table->string('collection_status', 30);
            $table->string('collection_outcome', 50);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_monitorings');
    }
};