<?php
use SpeedyDelivery\Fleet\DeliveryDrone;
use SpeedyDelivery\Fleet\Vehicle;
use SpeedyDelivery\Merchandise\ManufacturedProduct;
use SpeedyDelivery\Merchandise\Package;
use SpeedyDelivery\Merchandise\RawMaterial;

/**
 * Hub logistique central (Singleton) : supervise la flotte, le quai de réception
 * et l'alerte météo.
 */
class LogisticsHub
{
    private static ?LogisticsHub $instance = null;

    /** @var Vehicle[] */
    private array $fleet;
    /** @var Package[] */
    private array $receptionDock;
    private bool $strongWindWeatherAlert;

    /**
    * Constructeur privé : seul getInstance() peut créer le hub.
    */
    private function __construct()
    {
        $this->fleet = [];
        $this->receptionDock = [];
        $this->strongWindWeatherAlert = false;
    }

    /**
    * Enregistre un véhicule dans la flotte.
    *
    * @param Vehicle $vehicle Véhicule à enregistrer
    */
    public function registerVehicle(Vehicle $vehicle): void
    {
        $this->fleet[] = $vehicle;
    }

    /**
    * Ajoute un colis sur le quai de réception.
    *
    * @param Package $package Colis reçu
    */
    public function addToReceptionDock(Package $package): void
    {
        $this->receptionDock[] = $package;
    }
}