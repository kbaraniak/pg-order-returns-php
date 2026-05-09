<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atrybuty_produktu', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('produkt_id');
            $table->string('nazwa', 120);
            $table->string('wartosc', 255);
            $table->string('jednostka', 30)->nullable();

            $table->unique(['produkt_id', 'nazwa']);
            $table->foreign('produkt_id')->references('id')->on('produkt')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atrybuty_produktu');
    }
};
