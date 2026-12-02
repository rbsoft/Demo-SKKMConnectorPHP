<?php

declare(strict_types=1);

require __DIR__.'/bootstrap.php';

Skkm\Demo\Job::execute($argv[1] ?? '');
