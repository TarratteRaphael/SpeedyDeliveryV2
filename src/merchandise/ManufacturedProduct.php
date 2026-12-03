<?php
namespace SpeedyDelivery\Merchandise;
/**
 * Produit manufacturé transporté dans un colis, 
 * identifié par un code-barres 
 * et soumis à la TVA et éventuellement aux droits de douane.
 */
class ManufacturedProduct extends Merchandise
{
    private const CUSTOMS_RATE = 0.05;
    private string $barcode;
    private bool $requiresCustomsDuties;
    private float $vatRate;


    /**
     * @param string $reference             Référence de la marchandise
     * @param float  $weightKg              Poids en kilogrammes
     * @param float  $volumeM3              Volume en mètres cubes
     * @param float  $declaredValue         Valeur déclarée
     * @param string $barcode               Code-barres du produit
     * @param bool   $requiresCustomsDuties true si des droits de douane s'appliquent
     * @param float  $vatRate               Taux de TVA en décimal (ex : 0.20 pour 20 %)
     */
    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue, string $barcode, bool $requiresCustomsDuties, float $vatRate)
    {
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
        $this->barcode = $barcode;
        $this->requiresCustomsDuties = $requiresCustomsDuties;
        $this->vatRate = $vatRate;
    }


    /**
     * Calcule le montant des taxes : TVA, plus droits de douane si nécessaire.
     *
     */
    public function calculateTaxAmount(): float
    {
        $taxes = $this->vatRate * $this->declaredValue;

        if($this->requiresCustomsDuties) 
        {
            $taxes += $this->declaredValue * self::CUSTOMS_RATE;
        }
        return $taxes;
    }

    /**
     * Retourne le code-barres du produit.
     */
    public function getBarcode(): string
    {
        return $this->barcode;
    }

        public function technicalDataSheet(): string
    {
        return 'Produit manufacturé ' . $this->reference . ' (code barre: ' . $this->barcode . ')';
    }
}