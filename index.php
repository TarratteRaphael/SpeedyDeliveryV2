<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/autoload.php';

use SpeedyDelivery\Enums\Authorization;
use SpeedyDelivery\Enums\BulkType;

use SpeedyDelivery\Exceptions\InsufficientEnergyException;
use SpeedyDelivery\Exceptions\MissingAuthorizationException;
use SpeedyDelivery\Exceptions\LogisticsException;
use SpeedyDelivery\Exceptions\VehicleOverloadException;

use SpeedyDelivery\Fleet\DeliveryPerson;
use SpeedyDelivery\Fleet\Van;
use SpeedyDelivery\Fleet\CargoBike;
use SpeedyDelivery\Fleet\DeliveryDrone;


use SpeedyDelivery\Merchandise\ManufacturedProduct;
use SpeedyDelivery\Merchandise\Package;
use SpeedyDelivery\Merchandise\RawMaterial;



$sand = new RawMaterial('RM-001', 500.0, 0.3, 120.0, BulkType::SOLID, 'CERT-42');
echo $sand->technicalDataSheet() . PHP_EOL;


$shoes = new ManufacturedProduct('MP-001', 2.0, 0.02, 100.0, '3760123456789', true, 0.20);
echo $shoes->technicalDataSheet() . PHP_EOL;
echo $shoes->getBarcode() . PHP_EOL;
echo $shoes->calculateTaxAmount() . PHP_EOL;

$chair = new ManufacturedProduct('MP-002', 12.5, 0.15, 150.0, '3012345678901', false, 0.20);
echo $chair->technicalDataSheet() . PHP_EOL;
echo $chair->calculateTaxAmount() . PHP_EOL;


$box = new Package('PKG-001', $shoes, true);
echo $box->getTotalWeight() . PHP_EOL;
echo $box->getMerchandise()->technicalDataSheet() . PHP_EOL;
var_dump($box->isFragile());
$box->markAsDelivered();

// Test des exceptions

// surcharge
try {
    throw new VehicleOverloadException(150.0, 200.0);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

//énergie insuffisante
try {
    throw new InsufficientEnergyException(50, 20);
} catch (Exception $e) {
    echo $e->getMessage() . PHP_EOL;
}

// habilitation manquante
try {
    throw new MissingAuthorizationException(Authorization::DRONE_LICENSE);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}
$nicole = new DeliveryPerson('DP-001', 'Nicole', [Authorization::LICENSE_B, Authorization::BULK_HANDLING]);
echo $nicole->getName() . PHP_EOL;
var_dump($nicole->hasAuthorization(Authorization::LICENSE_B));
var_dump($nicole->hasAuthorization(Authorization::DRONE_LICENSE));


// Test de la camionnette
$van = new Van('AA-123-AA');
$van->assignDeliveryPerson($nicole);

$sandBox = new Package('PKG-002', $sand, false);

$van->loadPackage($sandBox);
echo $van->getCurrentLoad() . PHP_EOL;

try {
    $van->loadPackage($sandBox);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}


// Drone
echo PHP_EOL . '--- Drone ---' . PHP_EOL;
$drone = new DeliveryDrone('DR-001');

try {
    $drone->assignDeliveryPerson($nicole);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $drone->assignDeliveryPerson($bob);
    $drone->loadPackage($shoesBox);
    echo $drone->getCurrentLoad() . PHP_EOL;

    $drone->setStrongWind(true);
    $drone->loadPackage($shoesBox);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $drone->loadPackage($chairBox);
    echo $drone->getCurrentLoad() . PHP_EOL;
    $drone->makeTrip(40.0);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}


// Vélo cargo
echo '--- Vélo cargo ---' . PHP_EOL;
$bike = new CargoBike('VC-001');

try {
    $bike->assignDeliveryPerson($nicole);
    $bike->loadPackage($chairBox);
    echo $bike->getCurrentLoad() . PHP_EOL;
    $bike->loadPackage($sandBox);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $bike->makeTrip(30.0);
    echo $bike->getEnergyLevel() . PHP_EOL;
    $bike->makeTrip(30.0);
} catch (LogisticsException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$bike->rechargeBattery();
echo $bike->getEnergyLevel() . PHP_EOL;