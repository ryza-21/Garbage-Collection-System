
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_alerts', function (Blueprint $table) {
            $table->id();
            $table->timestamp('sent_at');
            $table->string('area', 191);
            $table->string('type', 50);
            $table->text('message');
            $table->string('status', 30)->default('delivered');
            $table->string('sent_by', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_alerts');
    }
};
