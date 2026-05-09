<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producenci', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nazwa', 160)->unique();
            $table->string('www', 255)->nullable();
            $table->string('kraj', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producenci');
    }
};
