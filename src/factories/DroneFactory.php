<?php
namespace SpeedyDelivery\Factories;

use SpeedyDelivery\Fleet\DeliveryDrone;
use SpeedyDelivery\Fleet\Vehicle;

/**
 * Fabrique de drones de livraison.
 */
class DroneFactory extends VehicleFactory
{
    /**
     * Crée un drone de livraison.
     *
     * @param string $registration Immatriculation du véhicule
     * @return Vehicle Le drone créé
     */
    public function createVehicle(string $registration): Vehicle
    {
        return new DeliveryDrone($registration);
    }
}