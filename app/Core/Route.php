<?php

declare(strict_types=1);

namespace App\Core;

class Route
{
    public function __construct(
        protected string $method,
        protected string $uri,
        protected mixed $action
    ) {
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getAction(): mixed
    {
        return $this->action;
    }

    public function matches(string $method, string $uri): bool
    {
        return $this->method === $method
            && $this->uri === $uri;
    }
}