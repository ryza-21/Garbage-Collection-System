<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->date('expected_collection_date')->nullable();
            $table->string('photo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropColumn([
                'user_id',
                'expected_collection_date',
                'photo_path'
            ]);
        });
    }
};