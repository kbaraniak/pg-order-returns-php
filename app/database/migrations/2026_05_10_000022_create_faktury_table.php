<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktury', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nr_faktury', 50)->unique();
            $table->uuid('zamowienie_id')->unique();
            $table->uuid('klient_id');
            $table->uuid('sprzedawca_id');
            $table->string('nip_sprzedawcy', 20)->nullable();
            $table->decimal('cena_netto', 12, 2);
            $table->decimal('cena_brutto', 12, 2);
            $table->date('data_wystawienia')->useCurrent();

            $table->check('cena_netto >= 0');
            $table->check('cena_brutto >= 0');
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('klient_id')->references('id')->on('klienci')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('sprzedawca_id')->references('id')->on('sprzedawcy')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktury');
    }
};
