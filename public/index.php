<?php

declare(strict_types=1);

use App\Core\Application;

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->run();