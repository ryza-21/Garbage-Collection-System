<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_routes', function (Blueprint $table) {
            $table->id();
            $table->string('area', 191);
            $table->string('route_number', 50);
            $table->string('status', 30)->default('Active');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('team', 100);
            $table->timestamps();

            $table->unique(['area', 'route_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_routes');
    }
};