<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reklamacje', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('nr_zamowienia');
            $table->text('powod');
            $table->uuid('sprzedawca_id');
            $table->date('data_reklamacji')->useCurrent();

            $table->foreign('nr_zamowienia')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('sprzedawca_id')->references('id')->on('sprzedawcy')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reklamacje');
    }
};
