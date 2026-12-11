
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable();
            $table->string('avatar_path')->nullable();

            $table->boolean('notify_approaching')->default(true);
            $table->boolean('notify_delays')->default(true);
            $table->boolean('newsletter')->default(false);

            $table->string('language', 10)->default('en-US');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'avatar_path',
                'notify_approaching',
                'notify_delays',
                'newsletter',
                'language',
            ]);
        });
    }
};
