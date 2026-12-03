<?php 
namespace SpeedyDelivery\Merchandise;
/**
 * Marchandise transportée dans un colis : classe mère de RawMaterial et ManufacturedProduct.
 */
abstract class Merchandise
{
    protected string $reference;
    protected float $weightKg;
    protected float $volumeM3;
    protected float $declaredValue;

    /**
    * Crée une marchandise à partir de sa référence, de son poids, de son volume et de sa valeur déclarée.
    *
    * @param string $reference     Référence de la marchandise
    * @param float  $weightKg      Poids en kilogrammes
    * @param float  $volumeM3      Volume en mètres cubes
    * @param float  $declaredValue Valeur déclarée
    */
    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue) {
        $this->reference = $reference;
        $this->weightKg = $weightKg;
        $this->volumeM3 = $volumeM3;
        $this->declaredValue = $declaredValue;
    }
    
    /**
    * Retourne la fiche technique de la marchandise, propre à chaque type.
    */
    abstract public function technicalDataSheet(): string;

    /**
    * Retourne le poids de la marchandise en kilogrammes.
    */
    public function getWeightKg(): float
    {
    return $this->weightKg;
    }
}