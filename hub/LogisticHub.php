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

}