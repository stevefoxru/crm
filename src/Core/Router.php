<?php
namespace App\Core;
class Router {
    public function __construct($app) {}
    public function dispatch($uri) {
        echo "Routing: $uri";
    }
}