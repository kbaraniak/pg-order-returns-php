<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusy_zamowienia', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('zamowienie_id');
            $table->string('status', 30);
            $table->timestampTz('data_zmiany')->useCurrent();

            $table->check("status IN ('nowe', 'opłacone', 'w_realizacji', 'wysłane', 'zakończone', 'anulowane', 'zwrócone')");
            $table->foreign('zamowienie_id')->references('id')->on('zamowienia')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statusy_zamowienia');
    }
};
