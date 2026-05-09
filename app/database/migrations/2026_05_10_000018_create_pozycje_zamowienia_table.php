<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pozycje_zamowienia', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('zamowienie_id');
            $table->uuid('wariant_id');
            $table->integer('ilosc');
            $table->decimal('cena_jednostkowa', 12, 2);
            $table->decimal('rabat', 12, 2)->default(0);
            $table->uuid('vat_id');
            $table->decimal('cena_brutto', 12, 2);

            $table->check('ilosc > 0');
            $table->check('cena_jednostkowa >= 0');
            $table->check('rabat >= 0');
            $table->check('cena_brutto >= 0');
            $table->unique(['zamowienie_id', 'wariant_id']);
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('vat_id')->references('id')->on('vat')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pozycje_zamowienia');
    }
};
