<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_problem_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_id', 20)->unique();
            $table->date('report_date');
            $table->string('resident', 150);
            $table->string('area', 191);
            $table->string('type', 100);
            $table->string('status', 50)->default('New');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_problem_reports');
    }
};