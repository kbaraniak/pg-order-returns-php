<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produkt_kategorie', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nazwa', 120)->unique();
            $table->text('opis')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produkt_kategorie');
    }
};
