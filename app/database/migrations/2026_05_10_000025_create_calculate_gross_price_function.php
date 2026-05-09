<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create calculate_gross_price function
        DB::unprepared('
            CREATE OR REPLACE FUNCTION calculate_gross_price(
                p_cena_netto numeric,
                p_stawka_vat numeric
            ) RETURNS numeric AS $$
            BEGIN
                IF p_cena_netto < 0 THEN
                    RAISE EXCEPTION \'Cena netto nie może być ujemna\';
                END IF;
                IF p_stawka_vat < 0 THEN
                    RAISE EXCEPTION \'Stawka VAT nie może być ujemna\';
                END IF;
                RETURN ROUND(p_cena_netto * (1 + p_stawka_vat), 2);
            END;
            $$ LANGUAGE plpgsql IMMUTABLE STRICT;
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP FUNCTION IF EXISTS calculate_gross_price(numeric, numeric)');
    }
};
