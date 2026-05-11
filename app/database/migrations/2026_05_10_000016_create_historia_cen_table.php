<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historia_cen', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('wariant_id');
            $table->decimal('cena', 12, 2);
            $table->date('od_kiedy');
            $table->date('do_kiedy')->nullable();

            $table->foreign('wariant_id')->references('id')->on('warianty_produktu')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        DB::statement("ALTER TABLE historia_cen ADD CONSTRAINT historia_cen_cena_check CHECK (cena >= 0)");
        DB::statement("ALTER TABLE historia_cen ADD CONSTRAINT historia_cen_do_kiedy_check CHECK (do_kiedy IS NULL OR do_kiedy >= od_kiedy)");
    }
    public function down(): void
    {
        Schema::dropIfExists('historia_cen');
    }
};
