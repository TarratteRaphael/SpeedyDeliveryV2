<?php
require_once __DIR__ . '/enums/BulkType.php';
require_once __DIR__ . '/merchandise/Merchandise.php';
require_once __DIR__ . '/merchandise/RawMaterial.php';
require_once __DIR__ . '/merchandise/ManufacturedProduct.php';


$sand = new RawMaterial('RM-001', 500.0, 0.3, 120.0, BulkType::SOLID, 'CERT-42');
echo $sand->technicalDataSheet();

$shoes = new ManufacturedProduct('MP-001', 2.0, 0.02, 100.0, '3760123456789', true, 0.20);
echo $shoes->technicalDataSheet() . PHP_EOL;
echo $shoes->getBarcode() . PHP_EOL;
echo $shoes->calculateTaxAmount() . PHP_EOL;   // 25

$chair = new ManufacturedProduct('MP-002', 12.5, 0.15, 150.0, '3012345678901', false, 0.20);
echo $chair->technicalDataSheet() . PHP_EOL;
echo $chair->calculateTaxAmount() . PHP_EOL;   // 30