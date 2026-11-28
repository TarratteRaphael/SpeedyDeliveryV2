<?php
require_once __DIR__ . '/enums/BulkType.php';
require_once __DIR__ . '/merchandise/Merchandise.php';
require_once __DIR__ . '/merchandise/RawMaterial.php';

$sand = new RawMaterial('RM-001', 500.0, 0.3, 120.0, BulkType::SOLID, 'CERT-42');
echo $sand->technicalDataSheet();