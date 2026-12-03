<?php

namespace SpeedyDelivery\Application;

use SpeedyDelivery\Enums\Authorization;
use SpeedyDelivery\Enums\BulkType;

use SpeedyDelivery\Exceptions\LogisticsException;

use SpeedyDelivery\Factories\CargoBikeFactory;
use SpeedyDelivery\Factories\DroneFactory;
use SpeedyDelivery\Factories\VanFactory;
use SpeedyDelivery\Fleet\DeliveryPerson;

use SpeedyDelivery\Merchandise\ManufacturedProduct;
use SpeedyDelivery\Merchandise\Package;
use SpeedyDelivery\Merchandise\RawMaterial;

use SpeedyDelivery\Hub\LogisticsHub;

use SpeedyDelivery\Strategies\DeliveryCostCalculator;
use SpeedyDelivery\Strategies\EcoFriendlyPricing;
use SpeedyDelivery\Strategies\ExpressPricing;
use SpeedyDelivery\Strategies\StandardPricing;

/**
* Programme principal : déroule le scénario complet de la logistique Speed Delivery.
*/
class ApplicationMain
{
    /**
    * Lance le scénario : hub, véhicules, colis, contrôle du quai, chargements, tournée et tarifs.
    */
    public static function runApp(): void
    {
        $hub = LogisticsHub::getInstance();

        $van = (new VanFactory())->commissionVehicle('AB-234-CD');
        $bike = (new CargoBikeFactory())->commissionVehicle('VC-001');
        $drone = (new DroneFactory())->commissionVehicle('DR-001');

        $nicole = new DeliveryPerson('DP-001', 'Nicole', [Authorization::LICENSE_B]);
        $billy = new DeliveryPerson('DP-002', 'Billy', [Authorization::DRONE_LICENSE]);

        $cement = new RawMaterial('RM-001', 500, 0.3, 120, BulkType::SOLID, 'CERT-42');
        $shoes = new ManufacturedProduct('MP-001', 2.0, 0.1, 100, '3760123456789', true, 0.20);
        $chair = new ManufacturedProduct('MP-002', 6.5, 0.2, 150, '3014532349403', false, 0.20);

        $cementBox = new Package('PKG-003', $cement, false);
        $shoesBox = new Package('PKG-004', $shoes, true);
        $chairBox = new Package('PKG-005', $chair, false);

        echo 'Quai de réception' . PHP_EOL;
        $hub->addToReceptionDock($cementBox);
        $hub->addToReceptionDock($shoesBox);
        $hub->addToReceptionDock($chairBox);
        $hub->controlReceptionDock();

        echo PHP_EOL . 'Affectation des livreurs' . PHP_EOL;

           try {
            $van->assignDeliveryPerson($nicole);
            echo 'Nicole affectée à la camionnette.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        try {
            $bike->assignDeliveryPerson($billy);
            echo 'Billy affecté au vélo cargo.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        try {
            $drone->assignDeliveryPerson($billy);
            echo 'Billy affecté au drone.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }


         echo PHP_EOL . 'Chargements' . PHP_EOL;
        
        try {
            $van->loadPackage($cementBox);
            echo 'Ciment chargé dans la camionnette' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        try {
            $bike->loadPackage($cementBox);
            echo 'Ciment chargé dans le vélo.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        try {
            $bike->loadPackage($shoesBox);
            echo 'Chaussures chargées dans le vélo' . PHP_EOL;
        }catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }


        $hub->setStrongWindWeatherAlert(true);

        try {
            $drone->loadPackage($shoesBox);
            echo 'Chaussures chargées dans le drone' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        try {
            $drone->loadPackage($chairBox);
            echo 'Chaise chargée dans le drone' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }


        echo PHP_EOL . 'Tournée' . PHP_EOL;

        try {
            $van->makeTrip(60);
            echo 'Energie restante de la camionnette: ' . $van->getEnergyLevel() . '%.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

         try {
            $drone->makeTrip(40);
            echo 'Energie restante du drone: ' . $drone->getEnergyLevel() . '%.' . PHP_EOL;
        } catch (LogisticsException $e) {
            echo $e->getMessage() . PHP_EOL;
        }


        echo PHP_EOL . 'Tarifs pour 10 km' . PHP_EOL;

        $calculator = new DeliveryCostCalculator(new StandardPricing());
        echo 'Standard : ' . $calculator->calculate(10.0, $shoesBox) . ' €' . PHP_EOL;

        $calculator->setStrategy(new ExpressPricing());
        echo 'Express : ' . $calculator->calculate(10.0, $shoesBox) . ' €' . PHP_EOL;

        $calculator->setStrategy(new EcoFriendlyPricing());
        echo 'Eco : ' . $calculator->calculate(10.0, $shoesBox) . ' €' . PHP_EOL;
        }
    }

