<?php
/**
 * USAGE EXAMPLES — VatService
 *
 * This file demonstrates practical ways to use the VatService class
 * for calculating VAT and prices in your Laravel application.
 */

use App\Services\VatService;

// ============================================================================
// EXAMPLE 1: Direct instantiation with VAT rate (0-1 format)
// ============================================================================
$vat = new VatService();

// Calculate gross price from net price
$netPrice = 100.00;
$vatRate = 0.23; // 23%
$grossPrice = $vat->calculateGrossPrice($netPrice, $vatRate);
echo "Net: {$netPrice} → Gross: {$grossPrice}\n"; // Net: 100 → Gross: 123

// Calculate VAT amount
$vatAmount = $vat->calculateVatAmount($netPrice, $vatRate);
echo "VAT amount: {$vatAmount}\n"; // VAT amount: 23

// ============================================================================
// EXAMPLE 2: Using VAT database records by category
// ============================================================================

// Get VAT rate by category (A, B, or C)
$rateA = $vat->getVatRate('A'); // Returns float like 0.23

// Calculate gross price using database VAT category
if ($rateA !== null) {
    $grossPrice = $vat->calculateGrossPrice(100, $rateA);
    echo "Category A gross price: {$grossPrice}\n";
}

// ============================================================================
// EXAMPLE 3: Using VAT by UUID
// ============================================================================

$vatId = 'some-uuid-from-database';

// Calculate gross price with VAT ID lookup
$grossPrice = $vat->calculateGrossPriceByVatId(100, $vatId);
echo "Gross price by VAT ID: {$grossPrice}\n";

// Calculate VAT amount with VAT ID lookup
$vatAmount = $vat->calculateVatAmountByVatId(100, $vatId);
echo "VAT amount by ID: {$vatAmount}\n";

// ============================================================================
// EXAMPLE 4: Reverse calculation (from gross to net)
// ============================================================================

$grossPrice = 123.00;
$vatRate = 0.23;
$netPrice = $vat->calculateNetPrice($grossPrice, $vatRate);
echo "Gross: {$grossPrice} → Net: {$netPrice}\n"; // Gross: 123 → Net: 100

// ============================================================================
// EXAMPLE 5: Working with database - inserting order item
// ============================================================================

use Illuminate\Support\Facades\DB;

$vatService = new VatService();
$vatId = 'uuid-for-23-percent';
$quantity = 2;
$unitPrice = 100.00; // net price

// Calculate gross price for the item
$grossPrice = $vatService->calculateGrossPriceByVatId($unitPrice, $vatId);

// Insert into order items
DB::table('pozycje_zamowienia')->insert([
    'id' => 'generated-uuid',
    'zamowienie_id' => 'order-uuid',
    'wariant_id' => 'variant-uuid',
    'ilosc' => $quantity,
    'cena_jednostkowa' => $unitPrice,
    'rabat' => 0.00,
    'vat_id' => $vatId,
    'cena_brutto' => $grossPrice, // ← Calculated using VatService
]);

// ============================================================================
// EXAMPLE 6: In Livewire component (dependency injection)
// ============================================================================

/*
use App\Services\VatService;
use Livewire\Component;

class OrderPanel extends Component
{
    public function __construct(protected VatService $vatService) {}

    public function addOrderItem($variantId, $quantity, $unitPrice, $vatId)
    {
        // Calculate gross price using injected service
        $grossPrice = $this->vatService->calculateGrossPriceByVatId($unitPrice, $vatId);

        // Use the calculated price for your order
        DB::table('pozycje_zamowienia')->insert([
            // ... other fields
            'cena_brutto' => $grossPrice,
        ]);
    }
}
*/

// ============================================================================
// EXAMPLE 7: Get all VAT rates (for dropdowns, reports, etc.)
// ============================================================================

$allVatRates = $vat->getAllVatRates();
foreach ($allVatRates as $rate) {
    echo "Category {$rate->kategoria}: {$rate->wartosc}%\n";
}

// ============================================================================
// EXAMPLE 8: Error handling
// ============================================================================

try {
    // This will throw InvalidArgumentException
    $vat->calculateGrossPrice(-100, 0.23);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// ============================================================================
// NOTES
// ============================================================================
// - All prices use bcmath for precise decimal calculations
// - VAT rates are stored as percentages in database (23 = 23%), 
//   but methods expect decimal format (0.23 = 23%)
// - The service converts automatically when using getVatRate()
// - Null is returned when VAT ID/category is not found
