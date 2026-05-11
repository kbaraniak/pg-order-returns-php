<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produkt', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nazwa', 255);
            $table->decimal('cena', 12, 2);
            $table->uuid('vat_id');
            $table->uuid('kategoria_id')->nullable();
            $table->uuid('producent_id')->nullable();
            $table->foreign('vat_id')->references('id')->on('vat')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kategoria_id')->references('id')->on('produkt_kategorie')
                ->onUpdate('cascade')->nullOnDelete();
            $table->foreign('producent_id')->references('id')->on('producenci')
                ->onUpdate('cascade')->nullOnDelete();
        });
        DB::statement("ALTER TABLE produkt ADD CONSTRAINT produkt_cena_check CHECK (cena >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('produkt');
    }
};
