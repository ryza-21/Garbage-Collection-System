<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_action_resolutions', function (Blueprint $table) {
            $table->string('after_photo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('report_action_resolutions', function (Blueprint $table) {
            $table->dropColumn('after_photo');
        });
    }
};