<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sprzedawcy', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('imie', 100);
            $table->string('nazwisko', 100);
            $table->text('uprawnienia')->default('[]'); // JSON array
            $table->uuid('dane_kontaktowe_id')->unique();

            $table->foreign('dane_kontaktowe_id')->references('id')->on('dane_kontaktowe')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sprzedawcy');
    }
};
