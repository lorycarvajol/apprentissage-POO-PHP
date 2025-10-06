<?php

namespace App\Config;

class Cors
{
    public static function handle(): void
    {
        $allowedOrigin = $_ENV['CORS_ORIGIN'] ?? 'http://localhost:5173';

        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header("Access-Control-Allow-Origin: $allowedOrigin");
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization');
            header('Access-Control-Max-Age: 86400');
            http_response_code(200);
            exit;
        }

        // Set CORS headers for all requests
        header("Access-Control-Allow-Origin: $allowedOrigin");
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
}
