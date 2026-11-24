<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_histories', function (Blueprint $table) {
            $table->id();
            $table->string('record_type', 100);
            $table->string('summary', 255);
            $table->string('related_id', 50);
            $table->dateTime('recorded_at');
            $table->date('activity_date');
            $table->timestamps();

            $table->unique(['record_type', 'related_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_histories');
    }
};