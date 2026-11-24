
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_areas', function (Blueprint $table) {
            $table->id();
            $table->string('zone_name', 191);
            $table->string('route_description', 191);
            $table->string('collection_day', 20);
            $table->string('frequency', 30);
            $table->string('status', 20)->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_areas');
    }
};
