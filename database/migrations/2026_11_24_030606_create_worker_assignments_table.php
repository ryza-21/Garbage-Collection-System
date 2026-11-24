<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('collection_date', 50);
            $table->string('area_route', 191);
            $table->text('assigned_workers');
            $table->string('assignment_details', 100);
            $table->string('status', 30)->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_assignments');
    }
};