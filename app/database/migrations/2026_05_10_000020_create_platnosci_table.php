<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platnosci', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('zamowienie_id');
            $table->string('metoda', 30);
            $table->decimal('kwota', 12, 2);
            $table->string('status', 30);
            $table->timestampTz('data')->useCurrent();
            $table->string('numer_transakcji', 100)->nullable();
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE platnosci ADD CONSTRAINT platnosci_metoda_check CHECK (metoda IN ('przelew', 'blik', 'karta', 'gotowka', 'paypal', 'inna'))");
        DB::statement("ALTER TABLE platnosci ADD CONSTRAINT platnosci_status_check CHECK (status IN ('oczekuje', 'opłacona', 'odrzucona', 'zwrócona'))");
        DB::statement("ALTER TABLE platnosci ADD CONSTRAINT platnosci_kwota_check CHECK (kwota >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('platnosci');
    }
};
