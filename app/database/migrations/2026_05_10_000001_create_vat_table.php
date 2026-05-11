<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vat', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kategoria', 10);
            $table->decimal('wartosc', 5, 2);
        });

        DB::statement("ALTER TABLE vat ADD CONSTRAINT vat_kategoria_check CHECK (kategoria IN ('A', 'B', 'C'))");
        DB::statement("ALTER TABLE vat ADD CONSTRAINT vat_wartosc_check CHECK (wartosc >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('vat');
    }
};
