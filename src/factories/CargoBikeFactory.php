<?php
namespace SpeedyDelivery\Factories;

use SpeedyDelivery\Fleet\CargoBike;
use SpeedyDelivery\Fleet\Vehicle;

/**
 * Fabrique de vélos cargo.
 */
class CargoBikeFactory extends VehicleFactory
{
    /**
     * Crée un vélo cargo.
     *
     * @param string $registration Immatriculation du véhicule
     * @return Vehicle Le vélo cargo créé
     */
    public function createVehicle(string $registration): Vehicle
    {
        return new CargoBike($registration);
    }
}