<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('audit_logs')) {
            return;
        }

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('loggable_type', 100)->index();
            $table->string('loggable_id', 100)->index();
            $table->string('action', 100)->index();
            $table->json('old_value')->nullable();
            $table->json('new_value')->nullable();
            $table->string('actor_type', 50)->nullable();
            $table->string('actor_id', 100)->nullable();
            $table->timestamp('timestamp')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
