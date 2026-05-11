<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gwarancje', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('wariant_id');
            $table->string('typ', 30);
            $table->integer('czas_trwania_miesiace');
            $table->text('opis')->nullable();

            $table->unique(['wariant_id', 'typ']);
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE gwarancje ADD CONSTRAINT gwarancje_typ_check CHECK (typ IN ('producenta', 'sprzedawcy', 'rozszerzona'))");
        DB::statement("ALTER TABLE gwarancje ADD CONSTRAINT gwarancje_czas_trwania_miesiace_check CHECK (czas_trwania_miesiace > 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('gwarancje');
    }
};
