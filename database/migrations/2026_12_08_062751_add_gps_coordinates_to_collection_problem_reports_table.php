
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('collection_problem_reports', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }

            if (!Schema::hasColumn('collection_problem_reports', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }

            if (!Schema::hasColumn('collection_problem_reports', 'location_accuracy')) {
                $table->decimal('location_accuracy', 10, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            $columns = ['latitude', 'longitude', 'location_accuracy'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('collection_problem_reports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
