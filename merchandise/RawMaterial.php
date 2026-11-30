<?php
namespace SpeedyDelivery\Merchandise;
use SpeedyDelivery\Enums\BulkType;
/**
 * Matière première transportée en vrac, avec un type de vrac et un certificat de conformité.
 */
class RawMaterial extends Merchandise
{
    private BulkType $bulkType;
    private string $certificateConformity;

    /**
     * Crée une matière première à partir des informations d'une marchandise, de son type de vrac et de son certificat.
     *
     * @param string   $reference             Référence de la marchandise
     * @param float    $weightKg              Poids en kilogrammes
     * @param float    $volumeM3              Volume en mètres cubes
     * @param float    $declaredValue         Valeur déclarée
     * @param BulkType $bulkType              Forme sous laquelle la matière est transportée
     * @param string   $certificateConformity Certificat de conformité
     */
    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue, BulkType $bulkType, string $certificateConformity) {
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
        $this->bulkType = $bulkType;
        $this->certificateConformity = $certificateConformity;
    }

    /**
     * Vérifie que le certificat de conformité est renseigné (non vide).
     *
     * @return bool true si le certificat est valide
     */
    public function verifySealingCertificate(): bool 
    {
        if($this->certificateConformity === '') 
        {
            return false;
        }
        return true;
    }

    public function technicalDataSheet(): string
    {
        return 'Matière première ' . $this->reference . ' (' . $this->bulkType->name . ')';
    }
}