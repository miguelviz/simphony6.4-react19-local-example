<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class HealthController
{
    #[Route('/api/health', name: 'api_health', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        // En una app real podrías checar DB, Redis, etc.
        return new JsonResponse([
            'status'      => 'ok',
            'environment' => $_ENV['APP_ENV'] ?? 'dev',
            'php_version' => PHP_VERSION,
            'time'        => (new \DateTimeImmutable())->format(DATE_ATOM),
        ]);
    }
}