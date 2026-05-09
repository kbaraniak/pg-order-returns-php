<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opakowania', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('typ', 20);
            $table->decimal('wysokosc', 10, 2);
            $table->decimal('szerokosc', 10, 2);
            $table->decimal('dlugosc', 10, 2);
            $table->string('rozmiar', 10);

            $table->check("typ IN ('material', 'plastic', 'glass', 'unknown')");
            $table->check('wysokosc >= 0');
            $table->check('szerokosc >= 0');
            $table->check('dlugosc >= 0');
            $table->check("rozmiar IN ('A', 'B', 'C', 'unknown')");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opakowania');
    }
};
