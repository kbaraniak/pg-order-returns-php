<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pozycje_zamowienia', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('zamowienie_id');
            $table->uuid('wariant_id');
            $table->integer('ilosc');
            $table->decimal('cena_jednostkowa', 12, 2);
            $table->decimal('rabat', 12, 2)->default(0);
            $table->uuid('vat_id');
            $table->decimal('cena_brutto', 12, 2);

            $table->unique(['zamowienie_id', 'wariant_id']);
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('vat_id')->references('id')->on('vat')
                ->onUpdate('cascade')->onDelete('restrict');
        });
        DB::statement("ALTER TABLE pozycje_zamowienia ADD CONSTRAINT pozycje_zamowienia_ilosc_check CHECK (ilosc > 0)");
        DB::statement("ALTER TABLE pozycje_zamowienia ADD CONSTRAINT pozycje_zamowienia_cena_jednostkowa_check CHECK (cena_jednostkowa >= 0)");
        DB::statement("ALTER TABLE pozycje_zamowienia ADD CONSTRAINT pozycje_zamowienia_rabat_check CHECK (rabat >= 0)");
        DB::statement("ALTER TABLE pozycje_zamowienia ADD CONSTRAINT pozycje_zamowienia_cena_brutto_check CHECK (cena_brutto >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('pozycje_zamowienia');
    }
};
