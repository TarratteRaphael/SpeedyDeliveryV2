<?php

namespace SpeedyDelivery\Factories;

use SpeedyDelivery\Fleet\Vehicle;
use SpeedyDelivery\Hub\LogisticsHub;

/**
 * Fabrique abstraite de véhicules (Factory Method).
 */
abstract class VehicleFactory
{
    /**
     * Crée un véhicule du type propre à la fabrique.
     *
     * @param string $registration Immatriculation du véhicule
     */
    abstract public function createVehicle(string $registration): Vehicle;

        /**
     * Crée un véhicule et l'enregistre automatiquement dans le hub logistique.
     *
     * @param string $registration Immatriculation du véhicule
     * @return Vehicle Le véhicule créé et enregistré
     */
    public function commissionVehicle(string $registration): Vehicle
    {
        $vehicle = $this->createVehicle($registration);
        LogisticsHub::getInstance()->registerVehicle($vehicle);

        return $vehicle;
    }
}