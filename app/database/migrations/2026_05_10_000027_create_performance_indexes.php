<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add performance indexes for FK columns and frequently queried fields
        
        // Klienci indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_klienci_dane_kontaktowe_id ON klienci(dane_kontaktowe_id)');
        
        // Sprzedawcy indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_sprzedawcy_dane_kontaktowe_id ON sprzedawcy(dane_kontaktowe_id)');
        
        // Dane_kontaktowe indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_dane_kontaktowe_email ON dane_kontaktowe(email)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_dane_kontaktowe_telefon_id ON dane_kontaktowe(telefon_id)');
        
        // Adresy_kl indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_adresy_kl_klient_id ON adresy_kl(klient_id)');
        
        // Dostawy indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_dostawy_opakowania_id ON dostawy(opakowania_id)');
        
        // Produkt indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_produkt_vat_id ON produkt(vat_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_produkt_kategoria_id ON produkt(kategoria_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_produkt_producent_id ON produkt(producent_id)');
        
        // Warianty_produktu indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_warianty_produktu_produkt_id ON warianty_produktu(produkt_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_warianty_produktu_kod ON warianty_produktu(kod_wariantu)');
        
        // Atrybuty_produktu indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_atrybuty_produktu_produkt_id ON atrybuty_produktu(produkt_id)');
        
        // Gwarancje indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_gwarancje_wariant_id ON gwarancje(wariant_id)');
        
        // Magazyn indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_magazyn_wariant_id ON magazyn(wariant_id)');
        
        // Historia_cen indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_historia_cen_wariant_id ON historia_cen(wariant_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_historia_cen_od_kiedy ON historia_cen(od_kiedy)');
        
        // Zamowienia indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_zamowienia_klient_id ON zamowienia(klient_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_zamowienia_sprzedawca_id ON zamowienia(sprzedawca_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_zamowienia_numer ON zamowienia(numer_zamowienia)');
        
        // Pozycje_zamowienia indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pozycje_zamowienia_zamowienie_id ON pozycje_zamowienia(zamowienie_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pozycje_zamowienia_wariant_id ON pozycje_zamowienia(wariant_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pozycje_zamowienia_vat_id ON pozycje_zamowienia(vat_id)');
        
        // Statusy_zamowienia indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_statusy_zamowienia_zamowienie_id ON statusy_zamowienia(zamowienie_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_statusy_zamowienia_data_zmiany ON statusy_zamowienia(data_zmiany)');
        
        // Platnosci indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_platnosci_zamowienie_id ON platnosci(zamowienie_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_platnosci_status ON platnosci(status)');
        
        // Wysylki indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_wysylki_zamowienie_id ON wysylki(zamowienie_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_wysylki_dostawa_id ON wysylki(dostawa_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_wysylki_status ON wysylki(status)');
        
        // Faktury indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_faktury_zamowienie_id ON faktury(zamowienie_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_faktury_klient_id ON faktury(klient_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_faktury_sprzedawca_id ON faktury(sprzedawca_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_faktury_nr ON faktury(nr_faktury)');
        
        // Reklamacje indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_reklamacje_nr_zamowienia ON reklamacje(nr_zamowienia)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_reklamacje_sprzedawca_id ON reklamacje(sprzedawca_id)');
        
        // Zwroty indexes
        DB::statement('CREATE INDEX IF NOT EXISTS idx_zwroty_nr_zamowienia ON zwroty(nr_zamowienia)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_zwroty_sprzedawca_id ON zwroty(sprzedawca_id)');
    }

    public function down(): void
    {
        // Drop all indexes
        DB::statement('DROP INDEX IF EXISTS idx_klienci_dane_kontaktowe_id');
        DB::statement('DROP INDEX IF EXISTS idx_sprzedawcy_dane_kontaktowe_id');
        DB::statement('DROP INDEX IF EXISTS idx_dane_kontaktowe_email');
        DB::statement('DROP INDEX IF EXISTS idx_dane_kontaktowe_telefon_id');
        DB::statement('DROP INDEX IF EXISTS idx_adresy_kl_klient_id');
        DB::statement('DROP INDEX IF EXISTS idx_dostawy_opakowania_id');
        DB::statement('DROP INDEX IF EXISTS idx_produkt_vat_id');
        DB::statement('DROP INDEX IF EXISTS idx_produkt_kategoria_id');
        DB::statement('DROP INDEX IF EXISTS idx_produkt_producent_id');
        DB::statement('DROP INDEX IF EXISTS idx_warianty_produktu_produkt_id');
        DB::statement('DROP INDEX IF EXISTS idx_warianty_produktu_kod');
        DB::statement('DROP INDEX IF EXISTS idx_atrybuty_produktu_produkt_id');
        DB::statement('DROP INDEX IF EXISTS idx_gwarancje_wariant_id');
        DB::statement('DROP INDEX IF EXISTS idx_magazyn_wariant_id');
        DB::statement('DROP INDEX IF EXISTS idx_historia_cen_wariant_id');
        DB::statement('DROP INDEX IF EXISTS idx_historia_cen_od_kiedy');
        DB::statement('DROP INDEX IF EXISTS idx_zamowienia_klient_id');
        DB::statement('DROP INDEX IF EXISTS idx_zamowienia_sprzedawca_id');
        DB::statement('DROP INDEX IF EXISTS idx_zamowienia_numer');
        DB::statement('DROP INDEX IF EXISTS idx_pozycje_zamowienia_zamowienie_id');
        DB::statement('DROP INDEX IF EXISTS idx_pozycje_zamowienia_wariant_id');
        DB::statement('DROP INDEX IF EXISTS idx_pozycje_zamowienia_vat_id');
        DB::statement('DROP INDEX IF EXISTS idx_statusy_zamowienia_zamowienie_id');
        DB::statement('DROP INDEX IF EXISTS idx_statusy_zamowienia_data_zmiany');
        DB::statement('DROP INDEX IF EXISTS idx_platnosci_zamowienie_id');
        DB::statement('DROP INDEX IF EXISTS idx_platnosci_status');
        DB::statement('DROP INDEX IF EXISTS idx_wysylki_zamowienie_id');
        DB::statement('DROP INDEX IF EXISTS idx_wysylki_dostawa_id');
        DB::statement('DROP INDEX IF EXISTS idx_wysylki_status');
        DB::statement('DROP INDEX IF EXISTS idx_faktury_zamowienie_id');
        DB::statement('DROP INDEX IF EXISTS idx_faktury_klient_id');
        DB::statement('DROP INDEX IF EXISTS idx_faktury_sprzedawca_id');
        DB::statement('DROP INDEX IF EXISTS idx_faktury_nr');
        DB::statement('DROP INDEX IF EXISTS idx_reklamacje_nr_zamowienia');
        DB::statement('DROP INDEX IF EXISTS idx_reklamacje_sprzedawca_id');
        DB::statement('DROP INDEX IF EXISTS idx_zwroty_nr_zamowienia');
        DB::statement('DROP INDEX IF EXISTS idx_zwroty_sprzedawca_id');
    }
};
