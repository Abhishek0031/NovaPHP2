<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    protected RouteCollection $routes;

    protected ControllerDispatcher $dispatcher;

    public function __construct(
        protected Container $container
    ) {
        $this->routes = new RouteCollection();

        $this->dispatcher = new ControllerDispatcher(
            $this->container
        );
    }

    public function get(string $uri, mixed $action): void
    {
        $this->routes->add(
            new Route('GET', $uri, $action)
        );
    }

    public function post(string $uri, mixed $action): void
    {
        $this->routes->add(
            new Route('POST', $uri, $action)
        );
    }


    public function dispatch(Request $request): string
    {
        $route = $this->routes->match(
            $request->method,
            $request->uri
        );

        if (!$route) {
            http_response_code(404);

            return "<h1>404 - Page Not Found</h1>";
        }

        $action = $route->getAction();

        if ($action instanceof \Closure) {
            return $action();
        }

        if (is_array($action)) {
            return $this->dispatcher->dispatch($action);
        }

        return "Invalid Route";
    }
}
