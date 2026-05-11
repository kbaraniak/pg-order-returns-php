<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magazyn', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('wariant_id')->unique();
            $table->integer('ilosc');
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE magazyn ADD CONSTRAINT magazyn_ilosc_check CHECK (ilosc >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('magazyn');
    }
};
