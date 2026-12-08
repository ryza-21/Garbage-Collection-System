
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_monitorings', function (Blueprint $table) {
            $table->unsignedBigInteger('worker_assignment_id')
                ->nullable()
                ->unique();

            $table->date('collection_date')->nullable();

            $table->string('assignment_details', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('collection_monitorings', function (Blueprint $table) {
            $table->dropUnique(['worker_assignment_id']);

            $table->dropColumn([
                'worker_assignment_id',
                'collection_date',
                'assignment_details',
            ]);
        });
    }
};
