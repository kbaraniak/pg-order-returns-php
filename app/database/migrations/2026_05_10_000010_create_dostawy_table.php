<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dostawy', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('firma', 255);
            $table->decimal('max_wysokosc', 10, 2);
            $table->decimal('max_szerokosc', 10, 2);
            $table->decimal('max_dlugosc', 10, 2);
            $table->decimal('kwota', 12, 2);
            $table->uuid('opakowania_id');
            $table->integer('czas_dostawy');
            $table->integer('piorytet');

            $table->check('max_wysokosc >= 0');
            $table->check('max_szerokosc >= 0');
            $table->check('max_dlugosc >= 0');
            $table->check('kwota >= 0');
            $table->check('czas_dostawy >= 0');
            $table->check('piorytet >= 0');
            $table->foreign('opakowania_id')->references('id')->on('opakowania')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dostawy');
    }
};
