<?php

namespace SpeedyDelivery\Fleet;

use SpeedyDelivery\Enums\Authorization;

/**
 * Vélo cargo électrique : charge limitée à 150 kg, se recharge sur batterie.
 */
class CargoBike extends Vehicle implements Rechargeable
{
    private const MAX_CIRCULATION_LOAD = 150.0;

    private int $batteryCount;

    /**
     * Crée un vélo cargo limité à 150 kg, équipé d'une batterie.
     *
     * @param string $registration Immatriculation du véhicule
     */
    public function __construct(string $registration)
    {
        parent::__construct($registration, self::MAX_CIRCULATION_LOAD);
        $this->batteryCount = 1;
    }

     /**
     * Recharge la batterie : le niveau d'énergie repasse à 100 %.
     */
    public function rechargeBattery(): void
    {
        $this->energyLevel = 100;
    }

    /**
     * Calcule la consommation : 2 % d'énergie par kilomètre, arrondi à l'entier supérieur.
     *
     * @param float $distanceKm Distance du trajet en km
     * @return int Énergie consommée en pourcentage
     */
    public function calculateConsumption(float $distanceKm): int
    {
        return (int) ceil($distanceKm * 2);
    }

    /**
     * Un vélo cargo se conduit avec un permis B.
     */
    public function getRequiredAuthorization(): Authorization
    {
        return Authorization::LICENSE_B;
    }
}