<?php
namespace SpeedyDelivery\Fleet;

use SpeedyDelivery\Enums\Authorization;


/**
 * Camionnette thermique : grosse capacité de chargement, se remplit de carburant.
 */
class Van extends Vehicle implements InternalCombustion
{
    private float $storageVolume;

    /**
    * Crée une camionnette de 900 kg de capacité et de 20 m³ de volume de stockage.
    *
    * @param string $registration Immatriculation du véhicule
    */
    public function __construct(string $registration)
    {
        parent::__construct($registration, 900);
        $this->storageVolume = 20;
    }

    /**
    * Fait le plein : le niveau d'énergie repasse à 100 %.
    */
    public function fillUp(): void
    {
        $this->energyLevel = 100;
    }

    /**
    * Calcule la consommation : 0,5 % d'énergie par kilomètre, arrondi à l'entier supérieur.
    *
    * @param float $distanceKm Distance du trajet en km
    * @return int Énergie consommée en pourcentage
    */
    public function calculateConsumption(float $distanceKm): int
    {
        return (int) ceil($distanceKm * 0.5);
    }

    /**
    * Une camionnette se conduit avec un permis B.
    */
    public function getRequiredAuthorization(): Authorization
    {
        return Authorization::LICENSE_B;
    }
}