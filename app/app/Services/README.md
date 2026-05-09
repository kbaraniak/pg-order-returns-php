# VatService — Serwer do obliczania VAT i cen

## Opis

`VatService` to usługa serwer odpowiadająca za obliczanie podatku VAT i konwersję cen między ceną netto a brutto. Usługa:

- Oblicza cenę brutto z ceny netto
- Oblicza cenę netto z ceny brutto
- Oblicza kwotę VAT
- Pobiera stawki VAT z bazy danych
- Pracuje zarówno z identyfikatorami VAT (UUID), jak i kategoriami (A, B, C)
- Używa `bcmath` do precyzyjnych obliczeń dziesiętnych

## Lokalizacja

```
app/app/Services/VatService.php
```

## Instalacja / Setup

Usługa jest gotowa do użycia. Wystarczy zaimportować:

```php
use App\Services\VatService;

$vatService = new VatService();
```

## Główne metody

### 1. `calculateGrossPrice(float|int $netPrice, float|int $vatRate): float`

Oblicza cenę brutto z ceny netto:

```php
$grossPrice = $vatService->calculateGrossPrice(100, 0.23);
// Wynik: 123.0 (100 * 1.23)
```

**Parametry:**
- `$netPrice`: Cena netto (liczba >= 0)
- `$vatRate`: Stawka VAT jako liczba dziesiętna (0.23 dla 23%, nie 23!)

**Zwraca:** Cena brutto (float)

**Zgłasza:** `InvalidArgumentException` dla ujemnych cen

---

### 2. `calculateNetPrice(float|int $grossPrice, float|int $vatRate): float`

Oblicza cenę netto z ceny brutto:

```php
$netPrice = $vatService->calculateNetPrice(123, 0.23);
// Wynik: 100.0
```

**Parametry:**
- `$grossPrice`: Cena brutto (liczba >= 0)
- `$vatRate`: Stawka VAT jako liczba dziesiętna

**Zwraca:** Cena netto (float)

---

### 3. `calculateVatAmount(float|int $netPrice, float|int $vatRate): float`

Oblicza kwotę podatku VAT:

```php
$vatAmount = $vatService->calculateVatAmount(100, 0.23);
// Wynik: 23.0
```

**Parametry:**
- `$netPrice`: Cena netto
- `$vatRate`: Stawka VAT jako liczba dziesiętna

**Zwraca:** Kwota VAT (float)

---

### 4. `getVatRate(string $categoryOrId): ?float`

Pobiera stawkę VAT z bazy danych po kategorii (A/B/C) lub UUID:

```php
// Po kategorii
$rate = $vatService->getVatRate('A'); // 0.23

// Po UUID
$rate = $vatService->getVatRate('550e8400-e29b-41d4-a716-446655440000'); // 0.23
```

**Parametry:**
- `$categoryOrId`: Kategoria VAT (A, B, C) lub UUID z tabeli `vat`

**Zwraca:** Stawka VAT jako liczba dziesiętna, lub `null` jeśli nie znaleziono

---

### 5. `calculateGrossPriceByVatId(float|int $netPrice, string $vatId): ?float`

Oblicza cenę brutto, automatycznie pobierając stawkę VAT z bazy:

```php
$grossPrice = $vatService->calculateGrossPriceByVatId(100, $vatIdUuid);
// Zwraca: 123.0 (jeśli VAT znaleziono) lub null (jeśli nie znaleziono)
```

**Parametry:**
- `$netPrice`: Cena netto
- `$vatId`: UUID rekordu z tabeli `vat`

**Zwraca:** Cena brutto, lub `null` jeśli VAT nie istnieje

---

### 6. `calculateNetPriceByVatId(float|int $grossPrice, string $vatId): ?float`

Oblicza cenę netto z ID VAT:

```php
$netPrice = $vatService->calculateNetPriceByVatId(123, $vatIdUuid);
```

---

### 7. `calculateVatAmountByVatId(float|int $netPrice, string $vatId): ?float`

Oblicza kwotę VAT z ID VAT:

```php
$vatAmount = $vatService->calculateVatAmountByVatId(100, $vatIdUuid);
```

---

### 8. `getAllVatRates(): array`

Pobiera wszystkie stawki VAT z bazy (przydatne dla dropdownów, raportów):

```php
$rates = $vatService->getAllVatRates();
// Zwraca:
// [
//   { id: 'uuid', kategoria: 'A', wartosc: 23 },
//   { id: 'uuid', kategoria: 'B', wartosc: 8 },
//   { id: 'uuid', kategoria: 'C', wartosc: 5 }
// ]
```

---

## Przykłady użycia

### Użycie w komponencie Livewire

```php
<?php

namespace App\Livewire;

use App\Services\VatService;
use Livewire\Component;

class OrderPanel extends Component
{
    protected VatService $vatService;

    public function __construct()
    {
        parent::__construct();
        $this->vatService = new VatService();
    }

    public function addItem($variantId, $quantity, $unitPrice, $vatId)
    {
        // Automatycznie oblicz cenę brutto
        $grossPrice = $this->vatService->calculateGrossPriceByVatId($unitPrice, $vatId);

        if ($grossPrice === null) {
            $this->actionNotice = 'Invalid VAT';
            return;
        }

        DB::table('pozycje_zamowienia')->insert([
            'zamowienie_id' => $this->selectedOrderId,
            'wariant_id' => $variantId,
            'ilosc' => $quantity,
            'cena_jednostkowa' => $unitPrice,
            'vat_id' => $vatId,
            'cena_brutto' => $grossPrice,
        ]);
    }
}
```

### Pobieranie stawek dla селектора HTML

```php
$vatRates = $this->vatService->getAllVatRates();

// W Blade:
@foreach ($vatRates as $rate)
    <option value="{{ $rate->id }}">
        {{ $rate->kategoria }} — {{ $rate->wartosc }}%
    </option>
@endforeach
```

### Walidacja i obliczenia podczas edycji

```php
$unitPrice = request('unit_price');
$selectedVatId = request('vat_id');

$grossPrice = $vatService->calculateGrossPriceByVatId($unitPrice, $selectedVatId);

if ($grossPrice === null) {
    return back()->withErrors(['vat_id' => 'Invalid VAT']);
}

// Zapisz do bazy
DB::table('pozycje_zamowienia')->update([
    'cena_brutto' => $grossPrice,
]);
```

---

## Walidacja błędów

Metody zgłaszają `InvalidArgumentException` dla nieprawidłowych danych:

```php
try {
    $vat->calculateGrossPrice(-100, 0.23); // ❌ Ujemna cena
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(); // "Net price cannot be negative."
}

try {
    $vat->calculateNetPrice(123, 1.5); // ❌ Stawka >= 1
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(); // "VAT rate should be less than 1..."
}
```

Metody z `*ById` zwracają `null` zamiast zgłaszać błąd, jeśli VAT nie istnieje:

```php
$price = $vat->calculateGrossPriceByVatId(100, 'invalid-uuid');
// Zwraca: null (zamiast wyjątku)
```

---

## Precyzja obliczeń

Wszystkie obliczenia używają funkcji `bcmath`, które zapewniają precyzję do 2 miejsc po przecinku (standard dla walut EUR/PLN).

```php
// Wynik zawsze ma dokładnie 2 miejsca po przecinku
$result = $vat->calculateGrossPrice(100.333, 0.23);
// Wynik: 123.41
```

---

## Schema bazy danych

Tabela `vat` zawiera:

```sql
CREATE TABLE vat (
    id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
    kategoria varchar(10) NOT NULL CHECK (kategoria IN ('A', 'B', 'C')),
    wartosc numeric(5,2) NOT NULL CHECK (wartosc >= 0)
);
```

- `kategoria`: Kategoria VAT (A, B, C) — zazwyczaj odpowiada stawkom domyślnym
- `wartosc`: Procent VAT (23, 8, 5 itp.) — **nie** liczba dziesiętna

Podczas pobierania z bazy, usługa automatycznie konwertuje `wartosc` (23) na format dziesiętny (0.23).

---

## Notatki

- ✅ Obsługuje zarówno kategorie (A/B/C) jak i UUID
- ✅ Automatycznie konwertuje procenty z bazy na liczby dziesiętne
- ✅ Precyzyjne obliczenia za pomocą bcmath
- ✅ Zwraca `null` dla nieistniejących rekordów (bezpieczne)
- ✅ Zgłasza wyjątki dla nieprawidłowych danych wejściowych
- ✅ Pełne wsparcie PHP 8.3+ (union types, named params)

---

## Dalsze kroki

Aby używać tę usługę w aplikacji:

1. Zainicjuj VAT w bazie danych (tabela `vat`)
2. Importuj `VatService` w komponentach/kontrolerach
3. Używaj metod do obliczania cen gdzie potrzebne (formularz, API, raport)
4. Zawsze sprawdzaj wynik w przypadku metod `*ById` (mogą zwrócić `null`)
