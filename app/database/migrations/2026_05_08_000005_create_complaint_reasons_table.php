<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('complaint_reasons')) {
            Schema::create('complaint_reasons', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name', 120)->unique();
                $table->string('category', 60)->default('general')->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $defaults = [
            ['name' => 'Uszkodzony produkt', 'category' => 'quality'],
            ['name' => 'Niezgodny z opisem', 'category' => 'quality'],
            ['name' => 'Brakujące elementy', 'category' => 'logistics'],
        ];

        foreach ($defaults as $row) {
            $exists = DB::table('complaint_reasons')->where('name', $row['name'])->exists();
            if (! $exists) {
                DB::table('complaint_reasons')->insert([
                    'id' => (string) Str::uuid(),
                    'name' => $row['name'],
                    'category' => $row['category'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_reasons');
    }
};
