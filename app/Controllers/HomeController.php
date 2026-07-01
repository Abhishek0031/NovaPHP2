<?php

declare(strict_types=1);

namespace App\Controllers;

class HomeController
{
    public function index(): string
    {
        return "<h1>🏠 Welcome to NovaPHP</h1>";
    }

    public function about(): string
    {
        return "<h1>📘 About NovaPHP</h1>";
    }
}