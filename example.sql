-- Przykladowe dane do schema.sql
-- Kolejnosc wstawiania uwzglednia relacje miedzy tabelami.

INSERT INTO vat (id, kategoria, wartosc) VALUES
('11111111-1111-1111-1111-111111111111', 'A', 23.00),
('22222222-2222-2222-2222-222222222222', 'B', 8.00),
('33333333-3333-3333-3333-333333333333', 'C', 0.00);

INSERT INTO telefony (id, kod_kraju, numer) VALUES
('aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa', '+48', '500100200'),
('bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb', '+48', '600200300'),
('cccccccc-cccc-cccc-cccc-cccccccccccc', '+48', '700300400'),
('dddddddd-dddd-dddd-dddd-dddddddddddd', '+48', '800400500');

INSERT INTO dane_kontaktowe (id, email, telefon_id) VALUES
('10101010-1010-1010-1010-101010101010', 'jan.kowalski@example.com', 'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa'),
('20202020-2020-2020-2020-202020202020', 'anna.nowak@example.com', 'bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb'),
('30303030-3030-3030-3030-303030303030', 'sprzedawca1@example.com', 'cccccccc-cccc-cccc-cccc-cccccccccccc'),
('40404040-4040-4040-4040-404040404040', 'sprzedawca2@example.com', 'dddddddd-dddd-dddd-dddd-dddddddddddd');

INSERT INTO klienci (id, imie, nazwisko, dane_kontaktowe_id) VALUES
('11111111-2222-3333-4444-555555555555', 'Jan', 'Kowalski', '10101010-1010-1010-1010-101010101010'),
('66666666-7777-8888-9999-000000000000', 'Anna', 'Nowak', '20202020-2020-2020-2020-202020202020');

INSERT INTO sprzedawcy (id, imie, nazwisko, uprawnienia, dane_kontaktowe_id) VALUES
('aaaa1111-bbbb-2222-cccc-3333dddd4444', 'Piotr', 'Zielinski', ARRAY['orders', 'invoices', 'complaints'], '30303030-3030-3030-3030-303030303030'),
('eeee1111-ffff-2222-aaaa-3333bbbb4444', 'Marta', 'Wisniewska', ARRAY['orders', 'warehouse'], '40404040-4040-4040-4040-404040404040');

INSERT INTO adresy_kl (id, klient_id, miejscowosc, kod_pocztowy, ulica, numer, nip, typ) VALUES
('aaaa0000-0000-0000-0000-000000000001', '11111111-2222-3333-4444-555555555555', 'Warszawa', '00-001', 'Marszalkowska', '10', NULL, 'prywatne'),
('aaaa0000-0000-0000-0000-000000000002', '66666666-7777-8888-9999-000000000000', 'Krakow', '30-002', 'Dluga', '20A', '1234567890', 'firma');

INSERT INTO opakowania (id, typ, wysokosc, szerokosc, dlugosc, rozmiar) VALUES
('99990000-0000-0000-0000-000000000001', 'material', 20.00, 30.00, 40.00, 'A'),
('99990000-0000-0000-0000-000000000002', 'glass', 35.00, 45.00, 55.00, 'B');

INSERT INTO produkt_kategorie (id, nazwa, opis) VALUES
('aaaa9999-0000-0000-0000-000000000001', 'Laptopy', 'Komputery przenosne i ultrabooki'),
('aaaa9999-0000-0000-0000-000000000002', 'Akcesoria', 'Myszy, klawiatury, podklady i dodatki');

INSERT INTO producenci (id, nazwa, www, kraj) VALUES
('bbbb9999-0000-0000-0000-000000000001', 'Lenovo', 'https://www.lenovo.com', 'Chiny'),
('bbbb9999-0000-0000-0000-000000000002', 'Logitech', 'https://www.logitech.com', 'Szwajcaria');

INSERT INTO dostawy (id, firma, max_wysokosc, max_szerokosc, max_dlugosc, kwota, opakowania_id, czas_dostawy, piorytet) VALUES
('dddd9999-0000-0000-0000-000000000001', 'InPost', 60.00, 60.00, 60.00, 15.99, '99990000-0000-0000-0000-000000000001', 2, 1),
('dddd9999-0000-0000-0000-000000000002', 'DHL', 80.00, 80.00, 80.00, 29.99, '99990000-0000-0000-0000-000000000002', 1, 2);

INSERT INTO produkt (id, nazwa, cena, vat_id, kategoria_id, producent_id) VALUES
('11111111-1111-1111-1111-111111111121', 'Lenovo ThinkPad E14', 3299.00, '11111111-1111-1111-1111-111111111111', 'aaaa9999-0000-0000-0000-000000000001', 'bbbb9999-0000-0000-0000-000000000001'),
('11111111-1111-1111-1111-111111111122', 'Logitech MX Master 3S', 499.00, '11111111-1111-1111-1111-111111111111', 'aaaa9999-0000-0000-0000-000000000002', 'bbbb9999-0000-0000-0000-000000000002');

INSERT INTO warianty_produktu (id, produkt_id, kod_wariantu, nazwa, sku, cena, aktywny) VALUES
('22222222-2222-2222-2222-222222222221', '11111111-1111-1111-1111-111111111121', 'TP-E14-8-256', '8GB RAM / 256GB SSD', 'TP-E14-8256', 3299.00, true),
('22222222-2222-2222-2222-222222222222', '11111111-1111-1111-1111-111111111121', 'TP-E14-16-512', '16GB RAM / 512GB SSD', 'TP-E14-16512', 3799.00, true),
('22222222-2222-2222-2222-222222222223', '11111111-1111-1111-1111-111111111122', 'MX3S-BLK', 'Czarna', 'MX3S-BLK', 499.00, true);

INSERT INTO atrybuty_produktu (id, produkt_id, nazwa, wartosc, jednostka) VALUES
('33333333-3333-3333-3333-333333333331', '11111111-1111-1111-1111-111111111121', 'Matryca', '14', 'cal'),
('33333333-3333-3333-3333-333333333332', '11111111-1111-1111-1111-111111111121', 'Procesor', 'Intel Core i5', NULL),
('33333333-3333-3333-3333-333333333333', '11111111-1111-1111-1111-111111111122', 'Technologia', 'Bluetooth', NULL);

INSERT INTO gwarancje (id, wariant_id, typ, czas_trwania_miesiace, opis) VALUES
('44444444-4444-4444-4444-444444444441', '22222222-2222-2222-2222-222222222221', 'producenta', 24, 'Standardowa gwarancja producenta'),
('44444444-4444-4444-4444-444444444442', '22222222-2222-2222-2222-222222222222', 'producenta', 24, 'Standardowa gwarancja producenta'),
('44444444-4444-4444-4444-444444444443', '22222222-2222-2222-2222-222222222223', 'producenta', 24, 'Gwarancja producenta na akcesoria');

INSERT INTO magazyn (id, wariant_id, ilosc) VALUES
('55555555-5555-5555-5555-555555555551', '22222222-2222-2222-2222-222222222221', 5),
('55555555-5555-5555-5555-555555555552', '22222222-2222-2222-2222-222222222222', 3),
('55555555-5555-5555-5555-555555555553', '22222222-2222-2222-2222-222222222223', 12);

INSERT INTO historia_cen (id, wariant_id, cena, od_kiedy, do_kiedy) VALUES
('66666666-6666-6666-6666-666666666661', '22222222-2222-2222-2222-222222222221', 3199.00, '2025-01-01', '2025-12-31'),
('66666666-6666-6666-6666-666666666662', '22222222-2222-2222-2222-222222222222', 3799.00, '2025-01-01', NULL),
('66666666-6666-6666-6666-666666666663', '22222222-2222-2222-2222-222222222223', 499.00, '2025-01-01', NULL);

INSERT INTO zamowienia (id, klient_id, sprzedawca_id, numer_zamowienia, data_zamowienia, uwagi) VALUES
('77777777-7777-7777-7777-777777777771', '11111111-2222-3333-4444-555555555555', 'aaaa1111-bbbb-2222-cccc-3333dddd4444', 'ZAM/2026/0001', '2026-05-01 10:15:00+02', 'Odbior osobisty po potwierdzeniu'),
('77777777-7777-7777-7777-777777777772', '66666666-7777-8888-9999-000000000000', 'eeee1111-ffff-2222-aaaa-3333bbbb4444', 'ZAM/2026/0002', '2026-05-02 14:20:00+02', 'Wysylka kurierem');

INSERT INTO pozycje_zamowienia (id, zamowienie_id, wariant_id, ilosc, cena_jednostkowa, rabat, vat_id, cena_brutto) VALUES
('88888888-8888-8888-8888-888888888881', '77777777-7777-7777-7777-777777777771', '22222222-2222-2222-2222-222222222221', 1, 3299.00, 0.00, '11111111-1111-1111-1111-111111111111', 4057.77),
('88888888-8888-8888-8888-888888888882', '77777777-7777-7777-7777-777777777771', '22222222-2222-2222-2222-222222222223', 1, 499.00, 50.00, '11111111-1111-1111-1111-111111111111', 551.37),
('88888888-8888-8888-8888-888888888883', '77777777-7777-7777-7777-777777777772', '22222222-2222-2222-2222-222222222222', 1, 3799.00, 100.00, '11111111-1111-1111-1111-111111111111', 4549.77);

INSERT INTO statusy_zamowienia (id, zamowienie_id, status, data_zmiany) VALUES
('99999999-9999-9999-9999-999999999991', '77777777-7777-7777-7777-777777777771', 'nowe', '2026-05-01 10:15:00+02'),
('99999999-9999-9999-9999-999999999992', '77777777-7777-7777-7777-777777777771', 'opłacone', '2026-05-01 10:20:00+02'),
('99999999-9999-9999-9999-999999999993', '77777777-7777-7777-7777-777777777772', 'nowe', '2026-05-02 14:20:00+02'),
('99999999-9999-9999-9999-999999999994', '77777777-7777-7777-7777-777777777772', 'w_realizacji', '2026-05-02 15:00:00+02');

INSERT INTO platnosci (id, zamowienie_id, metoda, kwota, status, data, numer_transakcji) VALUES
('aaaaaaaa-1111-1111-1111-111111111111', '77777777-7777-7777-7777-777777777771', 'blik', 4609.14, 'opłacona', '2026-05-01 10:21:00+02', 'BLIK-20260501-001'),
('aaaaaaaa-1111-1111-1111-111111111112', '77777777-7777-7777-7777-777777777772', 'przelew', 4549.77, 'oczekuje', '2026-05-02 14:25:00+02', 'PRZELEW-20260502-002');

INSERT INTO wysylki (id, zamowienie_id, dostawa_id, numer_sledzenia, status, data_nadania, data_doreczenia) VALUES
('bbbbbbbb-1111-1111-1111-111111111111', '77777777-7777-7777-7777-777777777771', 'dddd9999-0000-0000-0000-000000000001', 'INP-TRACK-0001', 'nadana', '2026-05-01 16:00:00+02', NULL),
('bbbbbbbb-1111-1111-1111-111111111112', '77777777-7777-7777-7777-777777777772', 'dddd9999-0000-0000-0000-000000000002', 'DHL-TRACK-0002', 'przygotowanie', NULL, NULL);

INSERT INTO faktury (id, nr_faktury, zamowienie_id, klient_id, sprzedawca_id, nip_sprzedawcy, cena_netto, cena_brutto, data_wystawienia) VALUES
('cccccccc-1111-1111-1111-111111111111', 'FV/2026/05/0001', '77777777-7777-7777-7777-777777777771', '11111111-2222-3333-4444-555555555555', 'aaaa1111-bbbb-2222-cccc-3333dddd4444', '1234567890', 3748.00, 4609.14, '2026-05-01'),
('cccccccc-1111-1111-1111-111111111112', 'FV/2026/05/0002', '77777777-7777-7777-7777-777777777772', '66666666-7777-8888-9999-000000000000', 'eeee1111-ffff-2222-aaaa-3333bbbb4444', '1234567890', 3699.00, 4549.77, '2026-05-02');

INSERT INTO reklamacje (id, nr_zamowienia, powod, sprzedawca_id, data_reklamacji) VALUES
('dddddddd-1111-1111-1111-111111111111', '77777777-7777-7777-7777-777777777771', 'Uszkodzone opakowanie podczas dostawy', 'aaaa1111-bbbb-2222-cccc-3333dddd4444', '2026-05-03');

INSERT INTO zwroty (id, nr_zamowienia, powod, sprzedawca_id, data_reklamacji) VALUES
('eeeeeeee-1111-1111-1111-111111111111', '77777777-7777-7777-7777-777777777772', 'Klient odstapil od umowy', 'eeee1111-ffff-2222-aaaa-3333bbbb4444', '2026-05-03');