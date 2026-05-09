<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zamowienia', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('klient_id');
            $table->uuid('sprzedawca_id');
            $table->string('numer_zamowienia', 50)->unique();
            $table->timestampTz('data_zamowienia')->useCurrent();
            $table->text('uwagi')->nullable();

            $table->foreign('klient_id')->references('id')->on('klienci')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('sprzedawca_id')->references('id')->on('sprzedawcy')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zamowienia');
    }
};
