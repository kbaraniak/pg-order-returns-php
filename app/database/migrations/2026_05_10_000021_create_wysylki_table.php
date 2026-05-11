<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wysylki', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('zamowienie_id');
            $table->uuid('dostawa_id');
            $table->string('numer_sledzenia', 100)->nullable();
            $table->string('status', 30);
            $table->timestampTz('data_nadania')->nullable();
            $table->timestampTz('data_doreczenia')->nullable();
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('dostawa_id')->references('id')->on('dostawy')
                ->onUpdate('cascade')->onDelete('restrict');
        });
        DB::statement("ALTER TABLE wysylki ADD CONSTRAINT wysylki_status_check CHECK (status IN ('przygotowanie', 'nadana', 'w_drodze', 'dostarczona', 'zwrocona'))");
        DB::statement("ALTER TABLE wysylki ADD CONSTRAINT wysylki_data_check CHECK (data_doreczenia IS NULL OR data_nadania IS NULL OR data_doreczenia >= data_nadania)");
    }

    public function down(): void
    {
        Schema::dropIfExists('wysylki');
    }
};
