<?php

declare(strict_types=1);

namespace App\Core;

class ControllerDispatcher
{
    public function __construct(
        protected Container $container
    ) {
    }

    public function dispatch(array $action): mixed
    {
        [$controllerClass, $method] = $action;

        $controller = $this->container->make($controllerClass);

        return $controller->$method();
    }
}