<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historia_cen', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('wariant_id');
            $table->decimal('cena', 12, 2);
            $table->date('od_kiedy');
            $table->date('do_kiedy')->nullable();

            $table->check('cena >= 0');
            $table->check('do_kiedy IS NULL OR do_kiedy >= od_kiedy');
            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historia_cen');
    }
};
