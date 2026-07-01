<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    public string $method;

    public string $uri;

    public array $query;

    public array $post;

    public function __construct()
    {
        $this->capture();
    }

    private function capture(): void
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $this->uri = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $this->query = $_GET;

        $this->post = $_POST;
    }

    public static function captureRequest(): self
    {
        return new self();
    }
}