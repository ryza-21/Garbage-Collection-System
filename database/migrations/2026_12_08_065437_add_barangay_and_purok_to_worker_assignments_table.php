<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('worker_assignments', function (Blueprint $table) {
            $table->unsignedBigInteger('barangay_id')
                ->nullable()
                ->index();

            $table->unsignedBigInteger('purok_id')
                ->nullable()
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('worker_assignments', function (Blueprint $table) {
            $table->dropIndex(['barangay_id']);
            $table->dropIndex(['purok_id']);

            $table->dropColumn(['barangay_id', 'purok_id']);
        });
    }
};