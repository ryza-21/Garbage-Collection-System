
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_collection_alert_reads')) {
            Schema::create('user_collection_alert_reads', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('alert_id');

                $table->timestamp('read_at')->nullable();

                $table->unique(
                    ['user_id', 'alert_id'],
                    'user_alert_read_unique'
                );

                $table->index('user_id');
                $table->index('alert_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_collection_alert_reads');
    }
};
