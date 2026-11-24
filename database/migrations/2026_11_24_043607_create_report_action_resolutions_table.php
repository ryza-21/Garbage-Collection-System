<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_action_resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('report_id', 20)->unique();
            $table->string('problem', 191);
            $table->string('zone', 191)->nullable();
            $table->date('report_date')->nullable();
            $table->string('action_taken', 255);
            $table->text('action_details')->nullable();
            $table->date('action_date');
            $table->string('final_status', 50);
            $table->text('resolution_details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_action_resolutions');
    }
};