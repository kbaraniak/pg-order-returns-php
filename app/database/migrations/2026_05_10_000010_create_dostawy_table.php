<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dostawy', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('firma', 255);
            $table->decimal('max_wysokosc', 10, 2);
            $table->decimal('max_szerokosc', 10, 2);
            $table->decimal('max_dlugosc', 10, 2);
            $table->decimal('kwota', 12, 2);
            $table->uuid('opakowania_id');
            $table->integer('czas_dostawy');
            $table->integer('piorytet');
            $table->foreign('opakowania_id')->references('id')->on('opakowania')
                ->onUpdate('cascade')->onDelete('restrict');
        });
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_max_wysokosc_check CHECK (max_wysokosc >= 0)");
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_max_szerokosc_check CHECK (max_szerokosc >= 0)");
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_max_dlugosc_check CHECK (max_dlugosc >= 0)");
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_kwota_check CHECK (kwota >= 0)");
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_czas_dostawy_check CHECK (czas_dostawy >= 0)");
        DB::statement("ALTER TABLE dostawy ADD CONSTRAINT dostawy_piorytet_check CHECK (piorytet >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('dostawy');
    }
};
