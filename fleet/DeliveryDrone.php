<?php
namespace SpeedyDelivery\Fleet;

use SpeedyDelivery\Enums\Authorization;
use SpeedyDelivery\Exceptions\LogisticsException;
use SpeedyDelivery\Merchandise\Package;

/**
 * Drone de livraison électrique : charge légère, sensible au vent,
 * interdit aux colis fragiles en cas de vent fort.
 */
class DeliveryDrone extends Vehicle implements Rechargeable
{
    private float $flightAltitude;
    private bool $strongWind;

    /**
     * Crée un drone de 20 kg de capacité, volant à 50 m, sans vent fort.
     *
     * @param string $registration Immatriculation du véhicule
     */
    public function __construct(string $registration)
    {
        parent::__construct($registration, 20.0);
        $this->flightAltitude = 50.0;
        $this->strongWind = false;
    }

    /**
    * Indique si un vent fort est actif pour ce drone.
    *
    * @param bool $strongWind true en cas de vent fort
    */
    public function setStrongWind(bool $strongWind): void
    {
        $this->strongWind = $strongWind;
    }

    /**
    * Recharge la batterie : le niveau d'énergie repasse à 100 %.
    */
    public function rechargeBattery(): void
    {
        $this->energyLevel = 100;
    }

    /**
    * Calcule la consommation : 3 % d'énergie par kilomètre, arrondi à l'entier supérieur.
    *
    * @param float $distanceKm Distance du trajet en km
    * @return int Énergie consommée en pourcentage
    */
    public function calculateConsumption(float $distanceKm): int
    {
        return (int) ceil($distanceKm * 3);
    }
    /**
    * Un drone se conduit avec une licence drone.
    */
    public function getRequiredAuthorization(): Authorization
    {
        return Authorization::DRONE_LICENSE;
    }


    /**
    * Charge un colis, sauf s'il est fragile et que le vent est fort.
    *
    * @param Package $package Colis à charger
    * @throws LogisticsException si le colis est fragile et le vent fort
    */
    public function loadPackage(Package $package): void
    {
        if ($this->strongWind && $package->isFragile()) {
            throw new LogisticsException('Colis fragile refusé, le vent est trop fort pour le drone.');
        }

        parent::loadPackage($package);
    }


}