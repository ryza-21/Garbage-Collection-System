
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_monitorings', function (Blueprint $table) {
            $table->string('activity_id', 20)->unique();
            $table->string('area_route', 191);
            $table->string('assigned_worker', 150);
            $table->string('collection_status', 30);
            $table->string('collection_outcome', 50);
            $table->text('remarks')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('collection_monitorings', function (Blueprint $table) {
            $table->dropUnique(['activity_id']);
            $table->dropColumn([
                'activity_id',
                'area_route',
                'assigned_worker',
                'collection_status',
                'collection_outcome',
                'remarks',
            ]);
        });
    }
};
