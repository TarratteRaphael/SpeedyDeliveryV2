<?php
/**
 * Produit manufacturé transporté dans un colis, identifié par un code-barres et soumis à la TVA et éventuellement aux droits de douane.
 */
class ManufacturedProduct extends Merchandise
{
    private const CUSTOMS_RATE = 0.05;
    private string $barcode;
    private bool $requiresCustomsDuties;
    private float $vatRate;

    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue, string $barcode, bool $requiresCustomsDuties, float $vatRate)
    {
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
        $this->barcode = $barcode;
        $this->requiresCustomsDuties = $requiresCustomsDuties;
        $this->vatRate = $vatRate;
    }

    public function calculateTaxAmount(): float
    {
        $taxes = $this->vatRate * $this->declaredValue;

        if($this->requiresCustomsDuties) 
        {
            $taxes += $this->declaredValue * self::CUSTOMS_RATE;
        }
        return $taxes;
    }

        public function technicalDataSheet(): string
    {
        return 'Matière première ' . $this->reference . ' (' . $this->bulkType->name . ')';
    }
}