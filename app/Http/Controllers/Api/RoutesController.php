<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RoutesController extends Controller
{
    public function __invoke(): array
    {
        $routes = Route::getRoutes();

        $data = [];
        /** @var \Illuminate\Routing\Route $route */
        foreach ($routes as $route) {
            if ($this->isApiRoute($route)) {
                $data[$route->getName()] = $route->uri();
            }
        }

        return $data;
    }

    private function isApiRoute(\Illuminate\Routing\Route $route): bool
    {
        return Str::contains($route->getPrefix(), 'api');
    }
}
