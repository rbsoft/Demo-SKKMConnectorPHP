<?php

declare(strict_types=1);

namespace Skkm\Demo;

use RBSoftSkkm\SkkmConnector;

/** Экземпляр коннектора демо-приложения. */
final class Connector
{
    private static ?SkkmConnector $instance = null;

    public static function instance(): SkkmConnector
    {
        return self::$instance ??= new SkkmConnector();
    }
}
