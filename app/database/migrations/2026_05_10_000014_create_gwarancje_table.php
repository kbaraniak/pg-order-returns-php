<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gwarancje', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('wariant_id');
            $table->string('typ', 30);
            $table->integer('czas_trwania_miesiace');
            $table->text('opis')->nullable();

            $table->check("typ IN ('producenta', 'sprzedawcy', 'rozszerzona')");
            $table->check('czas_trwania_miesiace > 0');
            $table->unique(['wariant_id', 'typ']);
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gwarancje');
    }
};
