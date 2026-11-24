
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_routes', function (Blueprint $table) {
            $table->dropUnique('collection_routes_area_route_number_unique');

            $table->string('record_key', 20)->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('collection_routes', function (Blueprint $table) {
            $table->dropUnique(['record_key']);
            $table->dropColumn('record_key');

            $table->unique(
                ['area', 'route_number'],
                'collection_routes_area_route_number_unique'
            );
        });
    }
};
