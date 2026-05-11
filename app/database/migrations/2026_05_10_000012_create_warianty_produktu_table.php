<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warianty_produktu', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('produkt_id');
            $table->string('kod_wariantu', 100)->unique();
            $table->string('nazwa', 255);
            $table->string('sku', 100)->unique()->nullable();
            $table->decimal('cena', 12, 2)->nullable();
            $table->boolean('aktywny')->default(true);
            $table->foreign('produkt_id')->references('id')->on('produkt')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE warianty_produktu ADD CONSTRAINT warianty_produktu_cena_check CHECK (cena >= 0 OR cena IS NULL)");
    }

    public function down(): void
    {
        Schema::dropIfExists('warianty_produktu');
    }
};
