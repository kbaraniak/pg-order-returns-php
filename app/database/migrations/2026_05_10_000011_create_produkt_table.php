<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produkt', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nazwa', 255);
            $table->decimal('cena', 12, 2);
            $table->uuid('vat_id');
            $table->uuid('kategoria_id')->nullable();
            $table->uuid('producent_id')->nullable();

            $table->check('cena >= 0');
            $table->foreign('vat_id')->references('id')->on('vat')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kategoria_id')->references('id')->on('produkt_kategorie')
                ->onUpdate('cascade')->onDelete('setNull');
            $table->foreign('producent_id')->references('id')->on('producenci')
                ->onUpdate('cascade')->onDelete('setNull');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produkt');
    }
};
