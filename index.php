<?php

require __DIR__ . '/vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\NullHandler;
use Composer\InstalledVersions;

$logger = new Logger('efactor-test');
$logger->pushHandler(new NullHandler());
$logger->info('Composer deployment successful');

?>
<!DOCTYPE html>
<html>
<head>
    <title>EFACTOR Composer Test</title>
</head>
<body>
    <h1>EFACTOR Composer Deployment</h1>

    <h2 style="color:green;">
        SUCCESS - Composer dependencies loaded
    </h2>

    <p>PHP Version: <?= PHP_VERSION ?></p>

    <p>Monolog Version:
        <?= InstalledVersions::getPrettyVersion('monolog/monolog') ?>
    </p>

    <p>Composer Autoload: Working</p>

    <p>Monolog Logger: Working</p>
</body>
</html>
