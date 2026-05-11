<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusy_zamowienia', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('zamowienie_id');
            $table->string('status', 30);
            $table->timestampTz('data_zmiany')->useCurrent();
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE statusy_zamowienia ADD CONSTRAINT statusy_zamowienia_status_check CHECK (status IN ('nowe', 'opłacone', 'w_realizacji', 'wysłane', 'zakończone', 'anulowane', 'zwrócone'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('statusy_zamowienia');
    }
};
