<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opakowania', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('typ', 20);
            $table->decimal('wysokosc', 10, 2);
            $table->decimal('szerokosc', 10, 2);
            $table->decimal('dlugosc', 10, 2);
            $table->string('rozmiar', 10);
        });
        DB::statement("ALTER TABLE opakowania ADD CONSTRAINT opakowania_typ_check CHECK (typ IN ('material', 'plastic', 'glass', 'unknown'))");
        DB::statement("ALTER TABLE opakowania ADD CONSTRAINT opakowania_wysokosc_check CHECK (wysokosc >= 0)");
        DB::statement("ALTER TABLE opakowania ADD CONSTRAINT opakowania_szerokosc_check CHECK (szerokosc >= 0)");
        DB::statement("ALTER TABLE opakowania ADD CONSTRAINT opakowania_dlugosc_check CHECK (dlugosc >= 0)");
        DB::statement("ALTER TABLE opakowania ADD CONSTRAINT opakowania_rozmiar_check CHECK (rozmiar IN ('A', 'B', 'C', 'unknown'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('opakowania');
    }
};
