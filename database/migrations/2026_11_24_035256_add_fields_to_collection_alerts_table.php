<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_alerts', function (Blueprint $table) {
            $table->timestamp('sent_at')->nullable();
            $table->string('area', 191)->nullable();
            $table->string('type', 50)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('delivered');
            $table->string('sent_by', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('collection_alerts', function (Blueprint $table) {
            $table->dropColumn([
                'sent_at',
                'area',
                'type',
                'message',
                'status',
                'sent_by',
            ]);
        });
    }
};