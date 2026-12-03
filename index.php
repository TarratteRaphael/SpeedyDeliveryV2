<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/autoload.php';

use SpeedyDelivery\Enums\Authorization;
use SpeedyDelivery\Enums\BulkType;

use SpeedyDelivery\Exceptions\LogisticsException;

use SpeedyDelivery\Fleet\CargoBike;
use SpeedyDelivery\Fleet\DeliveryDrone;
use SpeedyDelivery\Fleet\DeliveryPerson;

use SpeedyDelivery\Merchandise\ManufacturedProduct;
use SpeedyDelivery\Merchandise\Package;
use SpeedyDelivery\Merchandise\RawMaterial;

use SpeedyDelivery\Hub\LogisticsHub;

use SpeedyDelivery\Strategies\DeliveryCostCalculator;
use SpeedyDelivery\Strategies\EcoFriendlyPricing;
use SpeedyDelivery\Strategies\ExpressPricing;
use SpeedyDelivery\Strategies\StandardPricing;

// Création des objets
$sand = new RawMaterial('RM-001', 500.0, 0.3, 120.0, BulkType::SOLID, 'CERT-42');
$shoes = new ManufacturedProduct('MP-001', 2.0, 0.02, 100.0, '3760123456789', true, 0.20);
$heavyBox = new Package('PKG-001', $sand, false);    // 500 kg
$fragileBox = new Package('PKG-002', $shoes, true);  // 2 kg, fragile

$nicole = new DeliveryPerson('DP-001', 'Nicole', [Authorization::LICENSE_B]);
$bob = new DeliveryPerson('DP-002', 'Bob', [Authorization::DRONE_LICENSE]);

$bike = new CargoBike('VC-001');
$drone = new DeliveryDrone('DR-001');

// Vélo cargo
echo 'Vélo cargo' . PHP_EOL;

try {
    $bike->assignDeliveryPerson($bob);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $bike->assignDeliveryPerson($nicole);
    $bike->loadPackage($heavyBox);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $bike->makeTrip(80.0);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Drone
echo PHP_EOL . 'Drone' . PHP_EOL;

try {
    $drone->assignDeliveryPerson($nicole);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$drone->assignDeliveryPerson($bob);
$drone->loadPackage($fragileBox);
echo $drone->getCurrentLoad() . PHP_EOL;
$drone->setStrongWind(true);

try {
    $drone->loadPackage($fragileBox);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $drone->makeTrip(40.0);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$hub1 = LogisticsHub::getInstance();
$hub2 = LogisticsHub::getInstance();
var_dump($hub1 === $hub2);

$hub1->addToReceptionDock($heavyBox);
$hub1->addToReceptionDock($fragileBox);
$hub1->controlReceptionDock();


$calculator = new DeliveryCostCalculator(new StandardPricing());
echo $calculator->calculate(10.0, $fragileBox) . PHP_EOL;

$calculator->setStrategy(new ExpressPricing());
echo $calculator->calculate(10.0, $fragileBox) . PHP_EOL;

$calculator->setStrategy(new EcoFriendlyPricing());
echo $calculator->calculate(10.0, $fragileBox) . PHP_EOL;