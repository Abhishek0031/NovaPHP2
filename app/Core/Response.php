<?php

declare(strict_types=1);

namespace App\Core;

class Response
{
    public function send(string $content): void
    {
        echo $content;
    }

    public function status(int $code): void
    {
        http_response_code($code);
    }

    public function json(array $data): void
    {
        header('Content-Type: application/json');

        echo json_encode($data);
    }
}