<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VatService
{
    /**
     * Calculate gross price (cena brutto) from net price and VAT rate
     *
     * Formula: brutto = netto * (1 + vat_rate)
     * Example: 100 * (1 + 0.23) = 123
     *
     * @param float|int $netPrice Net price (cena netto)
     * @param float|int $vatRate VAT rate as decimal (0.23 for 23%)
     * @return float Gross price
     */
    public function calculateGrossPrice(float|int $netPrice, float|int $vatRate): float
    {
        if ($netPrice < 0) {
            throw new InvalidArgumentException('Net price cannot be negative.');
        }

        if ($vatRate < 0) {
            throw new InvalidArgumentException('VAT rate cannot be negative.');
        }

        return (float) bcmul((string) $netPrice, (string) (1 + $vatRate), 2);
    }

    /**
     * Calculate net price (cena netto) from gross price and VAT rate
     *
     * Formula: netto = brutto / (1 + vat_rate)
     * Example: 123 / (1 + 0.23) = 100
     *
     * @param float|int $grossPrice Gross price (cena brutto)
     * @param float|int $vatRate VAT rate as decimal (0.23 for 23%)
     * @return float Net price
     */
    public function calculateNetPrice(float|int $grossPrice, float|int $vatRate): float
    {
        if ($grossPrice < 0) {
            throw new InvalidArgumentException('Gross price cannot be negative.');
        }

        if ($vatRate < 0) {
            throw new InvalidArgumentException('VAT rate cannot be negative.');
        }

        if ($vatRate >= 1) {
            throw new InvalidArgumentException('VAT rate should be less than 1 (use 0.23 for 23%).');
        }

        return (float) bcdiv((string) $grossPrice, (string) (1 + $vatRate), 2);
    }

    /**
     * Calculate VAT amount (kwota VAT) from net price and VAT rate
     *
     * Formula: vat_amount = netto * vat_rate
     * Example: 100 * 0.23 = 23
     *
     * @param float|int $netPrice Net price (cena netto)
     * @param float|int $vatRate VAT rate as decimal (0.23 for 23%)
     * @return float VAT amount
     */
    public function calculateVatAmount(float|int $netPrice, float|int $vatRate): float
    {
        if ($netPrice < 0) {
            throw new InvalidArgumentException('Net price cannot be negative.');
        }

        if ($vatRate < 0) {
            throw new InvalidArgumentException('VAT rate cannot be negative.');
        }

        return (float) bcmul((string) $netPrice, (string) $vatRate, 2);
    }

    /**
     * Get VAT rate by category or ID
     *
     * @param string $categoryOrId VAT category (A, B, C) or UUID
     * @return float|null VAT rate as decimal (e.g., 0.23), or null if not found
     */
    public function getVatRate(string $categoryOrId): ?float
    {
        $vat = DB::table('vat')
            ->where(function ($query) use ($categoryOrId) {
                $query->where('kategoria', $categoryOrId)
                    ->orWhere('id', $categoryOrId);
            })
            ->select('wartosc')
            ->first();

        if (!$vat) {
            return null;
        }

        return (float) $vat->wartosc / 100;
    }

    /**
     * Calculate gross price by VAT ID
     *
     * @param float|int $netPrice Net price
     * @param string $vatId VAT table ID (UUID)
     * @return float|null Gross price, or null if VAT not found
     */
    public function calculateGrossPriceByVatId(float|int $netPrice, string $vatId): ?float
    {
        $vatRate = $this->getVatRate($vatId);

        if ($vatRate === null) {
            return null;
        }

        return $this->calculateGrossPrice($netPrice, $vatRate);
    }

    /**
     * Calculate net price by VAT ID
     *
     * @param float|int $grossPrice Gross price
     * @param string $vatId VAT table ID (UUID)
     * @return float|null Net price, or null if VAT not found
     */
    public function calculateNetPriceByVatId(float|int $grossPrice, string $vatId): ?float
    {
        $vatRate = $this->getVatRate($vatId);

        if ($vatRate === null) {
            return null;
        }

        return $this->calculateNetPrice($grossPrice, $vatRate);
    }

    /**
     * Calculate VAT amount by VAT ID
     *
     * @param float|int $netPrice Net price
     * @param string $vatId VAT table ID (UUID)
     * @return float|null VAT amount, or null if VAT not found
     */
    public function calculateVatAmountByVatId(float|int $netPrice, string $vatId): ?float
    {
        $vatRate = $this->getVatRate($vatId);

        if ($vatRate === null) {
            return null;
        }

        return $this->calculateVatAmount($netPrice, $vatRate);
    }

    /**
     * Get all available VAT rates from database
     *
     * @return array Array of ['kategoria' => 'A', 'wartosc' => 23, 'id' => 'uuid'] etc.
     */
    public function getAllVatRates(): array
    {
        return DB::table('vat')
            ->select('id', 'kategoria', 'wartosc')
            ->orderBy('kategoria')
            ->get()
            ->toArray();
    }
}
