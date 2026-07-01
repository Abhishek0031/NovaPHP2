<?php

declare(strict_types=1);

namespace App\Core;

class RouteCollection
{
    /**
     * @var Route[]
     */
    private array $routes = [];

    public function add(Route $route): void
    {
        $this->routes[] = $route;
    }

    public function match(string $method, string $uri): ?Route
    {
        foreach ($this->routes as $route) {

            if ($route->matches($method, $uri)) {
                return $route;
            }

        }

        return null;
    }
}