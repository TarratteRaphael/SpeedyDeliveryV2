<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/autoload.php';

use SpeedyDelivery\App\ApplicationMain;

ApplicationMain::runApp();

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