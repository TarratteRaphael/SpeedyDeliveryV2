<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/autoload.php';

use SpeedyDelivery\Application\ApplicationMain;

echo '<pre>';
ApplicationMain::runApp();
echo '</pre>';
