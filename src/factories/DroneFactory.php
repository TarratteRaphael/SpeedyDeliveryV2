<?php
namespace SpeedyDelivery\Factories;

use SpeedyDelivery\Fleet\Van;
use SpeedyDelivery\Fleet\Vehicle;

/**
 * Fabrique de camionnettes.
 */
class VanFactory extends VehicleFactory
{
    /**
     * Crée une camionnette.
     *
     * @param string $registration Immatriculation du véhicule
     */
    public function createVehicle(string $registration): Vehicle
    {
        return new DeliveryDrone($registration);
    }
}