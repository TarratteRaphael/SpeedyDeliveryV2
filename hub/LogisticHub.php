<?php

namespace SpeedyDelivery\Hub;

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
    * Ajoute un colis sur le quai.
    *
    * @param Package $package Colis reçu
    */
    public function addToReceptionDock(Package $package): void
    {
        $this->receptionDock[] = $package;
    }

    /**
    * Retourne l'unique instance du hub, en la créant au premier appel.
    */
    public static function getInstance(): LogisticsHub
    {
        if (self::$instance === null) {
            self::$instance = new LogisticsHub();
        }

        return self::$instance;
    }

    /**
    * Active ou désactive l'alerte de vent fort, et la transmet à tous les drones de la flotte.
    *
    * @param bool $alert true en cas de vent fort
    */
    public function setStrongWindWeatherAlert(bool $alert): void
    {
        $this->strongWindWeatherAlert = $alert;

        foreach ($this->fleet as $vehicle) {
            if ($vehicle instanceof DeliveryDrone) {
                $vehicle->setStrongWind($alert);
            }
        }
    }

    /**
    * Contrôle chaque colis du quai selon le type réel de sa marchandise (downcasting).
    */
    public function controlReceptionDock(): void
    {
        foreach ($this->receptionDock as $package) {
            $merchandise = $package->getMerchandise();

            if ($merchandise instanceof ManufacturedProduct) {
                /** @var ManufacturedProduct $product */
                $product = $merchandise;
                echo 'Produit manufacturé : code-barres ' . $product->getBarcode()
                    . ', taxes ' . $product->calculateTaxAmount() . PHP_EOL;
            } elseif ($merchandise instanceof RawMaterial) {
                /** @var RawMaterial $material */
                $material = $merchandise;
                echo 'Matière première : certificat '
                    . ($material->verifySealingCertificate() ? 'valide' : 'invalide') . PHP_EOL;
            }
        }
    }
}