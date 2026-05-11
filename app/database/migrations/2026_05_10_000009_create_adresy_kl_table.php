<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adresy_kl', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('klient_id');
            $table->string('miejscowosc', 100);
            $table->string('kod_pocztowy', 20);
            $table->string('ulica', 150)->nullable();
            $table->string('numer', 20);
            $table->string('nip', 20)->nullable();
            $table->string('typ', 20);

            $table->foreign('klient_id')->references('id')->on('klienci')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        DB::statement("ALTER TABLE adresy_kl ADD CONSTRAINT adresy_kl_typ_check CHECK (typ IN ('prywatne', 'firma'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('adresy_kl');
    }
};
