<?php

declare(strict_types=1);

namespace App\Controllers;

class UserController
{
    public function index(): string
    {
        return "<h1>👨 Users List</h1>";
    }

    public function show(): string
    {
        return "<h1>👤 Single User</h1>";
    }
}