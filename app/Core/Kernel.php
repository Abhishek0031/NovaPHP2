<?php

declare(strict_types=1);

namespace App\Core;

class Kernel
{
    protected Router $router;

    public function __construct(
        Router $router
    ) {
        $this->router = $router;

        $routerInstance = $this->router;

        require dirname(__DIR__, 2) . '/routes/web.php';
    }

    public function handle(Request $request): Response
    {
        $response = new Response();

        $response->send(
            $this->router->dispatch($request)
        );

        return $response;
    }
}