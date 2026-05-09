<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vat', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(\Illuminate\Support\Str::uuid());
            $table->string('kategoria', 10);
            $table->decimal('wartosc', 5, 2);

            $table->check("kategoria IN ('A', 'B', 'C')");
            $table->check('wartosc >= 0');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vat');
    }
};
