<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platnosci', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('zamowienie_id');
            $table->string('metoda', 30);
            $table->decimal('kwota', 12, 2);
            $table->string('status', 30);
            $table->timestampTz('data')->useCurrent();
            $table->string('numer_transakcji', 100)->nullable();

            $table->check("metoda IN ('przelew', 'blik', 'karta', 'gotowka', 'paypal', 'inna')");
            $table->check("status IN ('oczekuje', 'opłacona', 'odrzucona', 'zwrócona')");
            $table->check('kwota >= 0');
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platnosci');
    }
};
