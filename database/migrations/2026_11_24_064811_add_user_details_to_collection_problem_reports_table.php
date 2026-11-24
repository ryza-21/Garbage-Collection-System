
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->text('admin_remarks')->nullable();
            $table->text('follow_up')->nullable();
            $table->date('resolution_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('collection_problem_reports', function (Blueprint $table) {
            $table->dropColumn([
                'user_id',
                'admin_remarks',
                'follow_up',
                'resolution_date',
            ]);
        });
    }
};
