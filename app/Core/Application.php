<?php

declare(strict_types=1);

namespace App\Core;

class Application
{
    protected Container $container;

    public function __construct()
    {
        $this->container = new Container();

        $this->container->instance(
            Container::class,
            $this->container
        );
    }

    public function run(): void
    {
        $kernel = $this->container->make(
            Kernel::class
        );

        $request = Request::captureRequest();

        $kernel->handle($request);
    }
}