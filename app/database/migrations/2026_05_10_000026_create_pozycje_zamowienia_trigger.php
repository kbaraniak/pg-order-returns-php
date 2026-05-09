<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create trigger function for pozycje_zamowienia
        DB::unprepared('
            CREATE OR REPLACE FUNCTION trg_set_pozycje_zamowienia_cena_brutto()
            RETURNS trigger AS $$
            DECLARE
                v_stawka_vat numeric;
                v_podstawa_netto numeric;
            BEGIN
                SELECT wartosc / 100.0
                INTO v_stawka_vat
                FROM vat
                WHERE id = NEW.vat_id;

                IF v_stawka_vat IS NULL THEN
                    RAISE EXCEPTION \'Nie znaleziono stawki VAT dla vat_id %\', NEW.vat_id;
                END IF;

                v_podstawa_netto := (NEW.cena_jednostkowa * NEW.ilosc) - NEW.rabat;

                IF v_podstawa_netto < 0 THEN
                    RAISE EXCEPTION \'Kwota netto po rabacie nie może być ujemna\';
                END IF;

                NEW.cena_brutto := calculate_gross_price(v_podstawa_netto, v_stawka_vat);
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ');

        // Create trigger
        DB::unprepared('
            DROP TRIGGER IF EXISTS before_pozycje_zamowienia_set_cena_brutto ON pozycje_zamowienia;
        ');

        DB::unprepared('
            CREATE TRIGGER before_pozycje_zamowienia_set_cena_brutto
            BEFORE INSERT OR UPDATE OF cena_jednostkowa, ilosc, rabat, vat_id
            ON pozycje_zamowienia
            FOR EACH ROW
            EXECUTE FUNCTION trg_set_pozycje_zamowienia_cena_brutto();
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS before_pozycje_zamowienia_set_cena_brutto ON pozycje_zamowienia');
        DB::unprepared('DROP FUNCTION IF EXISTS trg_set_pozycje_zamowienia_cena_brutto()');
    }
};
