CREATE EXTENSION IF NOT EXISTS pgcrypto;

--- Tabele

CREATE TABLE IF NOT EXISTS vat (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    kategoria varchar(10) NOT NULL CHECK (kategoria IN ('A', 'B', 'C')),
    wartosc numeric(5,2) NOT NULL CHECK (wartosc >= 0)
);

CREATE TABLE IF NOT EXISTS telefony (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    kod_kraju varchar(10) NOT NULL,
    numer varchar(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS dane_kontaktowe (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    email varchar(255) NOT NULL UNIQUE,
    telefon_id uuid NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS klienci (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    imie varchar(100) NOT NULL,
    nazwisko varchar(100) NOT NULL,
    dane_kontaktowe_id uuid NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS sprzedawcy (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    imie varchar(100) NOT NULL,
    nazwisko varchar(100) NOT NULL,
    uprawnienia text[] NOT NULL DEFAULT '{}',
    dane_kontaktowe_id uuid NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS adresy_kl (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    klient_id uuid NOT NULL,
    miejscowosc varchar(100) NOT NULL,
    kod_pocztowy varchar(20) NOT NULL,
    ulica varchar(150),
    numer varchar(20) NOT NULL,
    nip varchar(20),
    typ varchar(20) NOT NULL CHECK (typ IN ('prywatne', 'firma'))
);

CREATE TABLE IF NOT EXISTS opakowania (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    typ varchar(20) NOT NULL CHECK (typ IN ('material', 'plastic', 'glass', 'unknown')),
    wysokosc numeric(10,2) NOT NULL CHECK (wysokosc >= 0),
    szerokosc numeric(10,2) NOT NULL CHECK (szerokosc >= 0),
    dlugosc numeric(10,2) NOT NULL CHECK (dlugosc >= 0),
    rozmiar varchar(10) NOT NULL CHECK (rozmiar IN ('A', 'B', 'C', 'unknown'))
);

CREATE TABLE IF NOT EXISTS produkt_kategorie (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nazwa varchar(120) NOT NULL UNIQUE,
    opis text
);

CREATE TABLE IF NOT EXISTS producenci (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nazwa varchar(160) NOT NULL UNIQUE,
    www varchar(255),
    kraj varchar(100)
);

CREATE TABLE IF NOT EXISTS dostawy (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    firma varchar(255) NOT NULL,
    max_wysokosc numeric(10,2) NOT NULL CHECK (max_wysokosc >= 0),
    max_szerokosc numeric(10,2) NOT NULL CHECK (max_szerokosc >= 0),
    max_dlugosc numeric(10,2) NOT NULL CHECK (max_dlugosc >= 0),
    kwota numeric(12,2) NOT NULL CHECK (kwota >= 0),
    opakowania_id uuid NOT NULL,
    czas_dostawy integer NOT NULL CHECK (czas_dostawy >= 0),
    piorytet integer NOT NULL CHECK (piorytet >= 0)
);

CREATE TABLE IF NOT EXISTS produkt (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nazwa varchar(255) NOT NULL,
    cena numeric(12,2) NOT NULL CHECK (cena >= 0),
    vat_id uuid NOT NULL,
    kategoria_id uuid,
    producent_id uuid
);

CREATE TABLE IF NOT EXISTS warianty_produktu (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    produkt_id uuid NOT NULL,
    kod_wariantu varchar(100) NOT NULL UNIQUE,
    nazwa varchar(255) NOT NULL,
    sku varchar(100) UNIQUE,
    cena numeric(12,2) CHECK (cena >= 0),
    aktywny boolean NOT NULL DEFAULT true
);

CREATE TABLE IF NOT EXISTS atrybuty_produktu (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    produkt_id uuid NOT NULL,
    nazwa varchar(120) NOT NULL,
    wartosc varchar(255) NOT NULL,
    jednostka varchar(30),
    UNIQUE (produkt_id, nazwa)
);

CREATE TABLE IF NOT EXISTS gwarancje (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    wariant_id uuid NOT NULL,
    typ varchar(30) NOT NULL CHECK (typ IN ('producenta', 'sprzedawcy', 'rozszerzona')),
    czas_trwania_miesiace integer NOT NULL CHECK (czas_trwania_miesiace > 0),
    opis text,
    UNIQUE (wariant_id, typ)
);

CREATE TABLE IF NOT EXISTS zamowienia (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    klient_id uuid NOT NULL,
    sprzedawca_id uuid NOT NULL,
    numer_zamowienia varchar(50) NOT NULL UNIQUE,
    data_zamowienia timestamptz NOT NULL DEFAULT now(),
    uwagi text
);

CREATE TABLE IF NOT EXISTS pozycje_zamowienia (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    zamowienie_id uuid NOT NULL,
    wariant_id uuid NOT NULL,
    ilosc integer NOT NULL CHECK (ilosc > 0),
    cena_jednostkowa numeric(12,2) NOT NULL CHECK (cena_jednostkowa >= 0),
    rabat numeric(12,2) NOT NULL DEFAULT 0 CHECK (rabat >= 0),
    vat_id uuid NOT NULL,
    cena_brutto numeric(12,2) NOT NULL CHECK (cena_brutto >= 0)
);

CREATE TABLE IF NOT EXISTS statusy_zamowienia (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    zamowienie_id uuid NOT NULL,
    status varchar(30) NOT NULL CHECK (status IN ('nowe', 'opłacone', 'w_realizacji', 'wysłane', 'zakończone', 'anulowane', 'zwrócone')),
    data_zmiany timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS platnosci (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    zamowienie_id uuid NOT NULL,
    metoda varchar(30) NOT NULL CHECK (metoda IN ('przelew', 'blik', 'karta', 'gotowka', 'paypal', 'inna')),
    kwota numeric(12,2) NOT NULL CHECK (kwota >= 0),
    status varchar(30) NOT NULL CHECK (status IN ('oczekuje', 'opłacona', 'odrzucona', 'zwrócona')),
    data timestamptz NOT NULL DEFAULT now(),
    numer_transakcji varchar(100)
);

CREATE TABLE IF NOT EXISTS wysylki (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    zamowienie_id uuid NOT NULL,
    dostawa_id uuid NOT NULL,
    numer_sledzenia varchar(100),
    status varchar(30) NOT NULL CHECK (status IN ('przygotowanie', 'nadana', 'w_drodze', 'dostarczona', 'zwrocona')),
    data_nadania timestamptz,
    data_doreczenia timestamptz,
    CHECK (data_doreczenia IS NULL OR data_nadania IS NULL OR data_doreczenia >= data_nadania)
);

CREATE TABLE IF NOT EXISTS magazyn (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    wariant_id uuid NOT NULL UNIQUE,
    ilosc integer NOT NULL CHECK (ilosc >= 0)
);

CREATE TABLE IF NOT EXISTS historia_cen (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    wariant_id uuid NOT NULL,
    cena numeric(12,2) NOT NULL CHECK (cena >= 0),
    od_kiedy date NOT NULL,
    do_kiedy date,
    CHECK (do_kiedy IS NULL OR do_kiedy >= od_kiedy)
);

CREATE TABLE IF NOT EXISTS faktury (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nr_faktury varchar(50) NOT NULL UNIQUE,
    zamowienie_id uuid NOT NULL UNIQUE,
    klient_id uuid NOT NULL,
    sprzedawca_id uuid NOT NULL,
    nip_sprzedawcy varchar(20),
    cena_netto numeric(12,2) NOT NULL CHECK (cena_netto >= 0),
    cena_brutto numeric(12,2) NOT NULL CHECK (cena_brutto >= 0),
    data_wystawienia date NOT NULL DEFAULT CURRENT_DATE
);

CREATE TABLE IF NOT EXISTS reklamacje (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nr_zamowienia uuid NOT NULL,
    powod text NOT NULL,
    sprzedawca_id uuid NOT NULL,
    data_reklamacji date NOT NULL DEFAULT CURRENT_DATE
);

CREATE TABLE IF NOT EXISTS zwroty (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    nr_zamowienia uuid NOT NULL,
    powod text NOT NULL,
    sprzedawca_id uuid NOT NULL,
    data_reklamacji date NOT NULL DEFAULT CURRENT_DATE
);

--- Indeksy do optymalizacji zapytań

CREATE INDEX IF NOT EXISTS idx_adresy_kl_klient_id ON adresy_kl (klient_id);
CREATE INDEX IF NOT EXISTS idx_dostawy_opakowania_id ON dostawy (opakowania_id);
CREATE INDEX IF NOT EXISTS idx_produkt_vat_id ON produkt (vat_id);
CREATE INDEX IF NOT EXISTS idx_produkt_kategoria_id ON produkt (kategoria_id);
CREATE INDEX IF NOT EXISTS idx_produkt_producent_id ON produkt (producent_id);
CREATE INDEX IF NOT EXISTS idx_warianty_produktu_produkt_id ON warianty_produktu (produkt_id);
CREATE INDEX IF NOT EXISTS idx_atrybuty_produktu_produkt_id ON atrybuty_produktu (produkt_id);
CREATE INDEX IF NOT EXISTS idx_gwarancje_wariant_id ON gwarancje (wariant_id);
CREATE INDEX IF NOT EXISTS idx_zamowienia_klient_id ON zamowienia (klient_id);
CREATE INDEX IF NOT EXISTS idx_zamowienia_sprzedawca_id ON zamowienia (sprzedawca_id);
CREATE INDEX IF NOT EXISTS idx_pozycje_zamowienia_zamowienie_id ON pozycje_zamowienia (zamowienie_id);
CREATE INDEX IF NOT EXISTS idx_pozycje_zamowienia_wariant_id ON pozycje_zamowienia (wariant_id);
CREATE INDEX IF NOT EXISTS idx_statusy_zamowienia_zamowienie_id ON statusy_zamowienia (zamowienie_id);
CREATE INDEX IF NOT EXISTS idx_platnosci_zamowienie_id ON platnosci (zamowienie_id);
CREATE INDEX IF NOT EXISTS idx_wysylki_zamowienie_id ON wysylki (zamowienie_id);
CREATE INDEX IF NOT EXISTS idx_wysylki_dostawa_id ON wysylki (dostawa_id);
CREATE INDEX IF NOT EXISTS idx_historia_cen_wariant_id ON historia_cen (wariant_id);
CREATE INDEX IF NOT EXISTS idx_magazyn_wariant_id ON magazyn (wariant_id);
CREATE INDEX IF NOT EXISTS idx_faktury_zamowienie_id ON faktury (zamowienie_id);
CREATE INDEX IF NOT EXISTS idx_reklamacje_zamowienie_id ON reklamacje (nr_zamowienia);
CREATE INDEX IF NOT EXISTS idx_zwroty_zamowienie_id ON zwroty (nr_zamowienia);

--- Relacje

ALTER TABLE dane_kontaktowe
    ADD CONSTRAINT fk_dane_kontaktowe_telefon
    FOREIGN KEY (telefon_id) REFERENCES telefony(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE klienci
    ADD CONSTRAINT fk_klienci_dane_kontaktowe
    FOREIGN KEY (dane_kontaktowe_id) REFERENCES dane_kontaktowe(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE sprzedawcy
    ADD CONSTRAINT fk_sprzedawcy_dane_kontaktowe
    FOREIGN KEY (dane_kontaktowe_id) REFERENCES dane_kontaktowe(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE adresy_kl
    ADD CONSTRAINT fk_adresy_kl_klient
    FOREIGN KEY (klient_id) REFERENCES klienci(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE dostawy
    ADD CONSTRAINT fk_dostawy_opakowania
    FOREIGN KEY (opakowania_id) REFERENCES opakowania(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE produkt
    ADD CONSTRAINT fk_produkt_vat
    FOREIGN KEY (vat_id) REFERENCES vat(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE produkt
    ADD CONSTRAINT fk_produkt_kategoria
    FOREIGN KEY (kategoria_id) REFERENCES produkt_kategorie(id)
    ON UPDATE CASCADE ON DELETE SET NULL;

ALTER TABLE produkt
    ADD CONSTRAINT fk_produkt_producent
    FOREIGN KEY (producent_id) REFERENCES producenci(id)
    ON UPDATE CASCADE ON DELETE SET NULL;

ALTER TABLE warianty_produktu
    ADD CONSTRAINT fk_warianty_produktu_produkt
    FOREIGN KEY (produkt_id) REFERENCES produkt(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE atrybuty_produktu
    ADD CONSTRAINT fk_atrybuty_produktu_produkt
    FOREIGN KEY (produkt_id) REFERENCES produkt(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE gwarancje
    ADD CONSTRAINT fk_gwarancje_wariant
    FOREIGN KEY (wariant_id) REFERENCES warianty_produktu(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE zamowienia
    ADD CONSTRAINT fk_zamowienia_klient
    FOREIGN KEY (klient_id) REFERENCES klienci(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE zamowienia
    ADD CONSTRAINT fk_zamowienia_sprzedawca
    FOREIGN KEY (sprzedawca_id) REFERENCES sprzedawcy(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE pozycje_zamowienia
    ADD CONSTRAINT fk_pozycje_zamowienia_zamowienie
    FOREIGN KEY (zamowienie_id) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE pozycje_zamowienia
    ADD CONSTRAINT fk_pozycje_zamowienia_wariant
    FOREIGN KEY (wariant_id) REFERENCES warianty_produktu(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE pozycje_zamowienia
    ADD CONSTRAINT fk_pozycje_zamowienia_vat
    FOREIGN KEY (vat_id) REFERENCES vat(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE statusy_zamowienia
    ADD CONSTRAINT fk_statusy_zamowienia_zamowienie
    FOREIGN KEY (zamowienie_id) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE platnosci
    ADD CONSTRAINT fk_platnosci_zamowienie
    FOREIGN KEY (zamowienie_id) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE wysylki
    ADD CONSTRAINT fk_wysylki_zamowienie
    FOREIGN KEY (zamowienie_id) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE wysylki
    ADD CONSTRAINT fk_wysylki_dostawa
    FOREIGN KEY (dostawa_id) REFERENCES dostawy(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE magazyn
    ADD CONSTRAINT fk_magazyn_wariant
    FOREIGN KEY (wariant_id) REFERENCES warianty_produktu(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE historia_cen
    ADD CONSTRAINT fk_historia_cen_wariant
    FOREIGN KEY (wariant_id) REFERENCES warianty_produktu(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE faktury
    ADD CONSTRAINT fk_faktury_zamowienie
    FOREIGN KEY (zamowienie_id) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE faktury
    ADD CONSTRAINT fk_faktury_klient
    FOREIGN KEY (klient_id) REFERENCES klienci(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE faktury
    ADD CONSTRAINT fk_faktury_sprzedawca
    FOREIGN KEY (sprzedawca_id) REFERENCES sprzedawcy(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE reklamacje
    ADD CONSTRAINT fk_reklamacje_zamowienie
    FOREIGN KEY (nr_zamowienia) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE reklamacje
    ADD CONSTRAINT fk_reklamacje_sprzedawca
    FOREIGN KEY (sprzedawca_id) REFERENCES sprzedawcy(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE zwroty
    ADD CONSTRAINT fk_zwroty_zamowienie
    FOREIGN KEY (nr_zamowienia) REFERENCES zamowienia(id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE zwroty
    ADD CONSTRAINT fk_zwroty_sprzedawca
    FOREIGN KEY (sprzedawca_id) REFERENCES sprzedawcy(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;


--- Ograniczenia

ALTER TABLE pozycje_zamowienia
    ADD CONSTRAINT uq_pozycje_zamowienia_zamowienie_wariant
    UNIQUE (zamowienie_id, wariant_id);

--- Funkcje i wyzwalacze

/**
 * Oblicz cenę brutto z ceny netto i stawki VAT
 * Przykład: calculate_gross_price(100, 0.23) = 123.00
 */
CREATE OR REPLACE FUNCTION calculate_gross_price(
    p_cena_netto numeric,
    p_stawka_vat numeric
) RETURNS numeric AS $$
BEGIN
    IF p_cena_netto < 0 THEN
        RAISE EXCEPTION 'Cena netto nie może być ujemna';
    END IF;
    IF p_stawka_vat < 0 THEN
        RAISE EXCEPTION 'Stawka VAT nie może być ujemna';
    END IF;
    RETURN ROUND(p_cena_netto * (1 + p_stawka_vat), 2);
END;
$$ LANGUAGE plpgsql IMMUTABLE STRICT;

/**
 * Wyzwalacz do automatycznego ustawiania ceny brutto w tabeli pozycje_zamowienia
 * Cena brutto = (cena_jednostkowa * ilosc - rabat) * (1 + stawka_vat)
 */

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
        RAISE EXCEPTION 'Nie znaleziono stawki VAT dla vat_id %', NEW.vat_id;
    END IF;

    v_podstawa_netto := (NEW.cena_jednostkowa * NEW.ilosc) - NEW.rabat;

    IF v_podstawa_netto < 0 THEN
        RAISE EXCEPTION 'Kwota netto po rabacie nie może być ujemna';
    END IF;

    NEW.cena_brutto := calculate_gross_price(v_podstawa_netto, v_stawka_vat);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS before_pozycje_zamowienia_set_cena_brutto ON pozycje_zamowienia;
CREATE TRIGGER before_pozycje_zamowienia_set_cena_brutto
BEFORE INSERT OR UPDATE OF cena_jednostkowa, ilosc, rabat, vat_id
ON pozycje_zamowienia
FOR EACH ROW
EXECUTE FUNCTION trg_set_pozycje_zamowienia_cena_brutto();