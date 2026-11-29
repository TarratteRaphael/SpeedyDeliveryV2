<?php
require_once __DIR__ . '/enums/BulkType.php';
require_once __DIR__ . '/enums/Status.php';
require_once __DIR__ . '/enums/Authorization.php';

require_once __DIR__ . '/fleet/Rechargeable.php';
require_once __DIR__ . '/fleet/InternalCombustion.php';

require_once __DIR__ . '/fleet/DeliveryPerson.php';

require_once __DIR__ . '/merchandise/Merchandise.php';
require_once __DIR__ . '/merchandise/RawMaterial.php';
require_once __DIR__ . '/merchandise/ManufacturedProduct.php';
require_once __DIR__ . '/merchandise/Package.php';

require_once __DIR__ . '/exceptions/LogisticsException.php';
require_once __DIR__ . '/exceptions/VehicleOverloadException.php';
require_once __DIR__ . '/exceptions/InsufficientEnergyException.php';
require_once __DIR__ . '/exceptions/MissingAuthorizationException.php';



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