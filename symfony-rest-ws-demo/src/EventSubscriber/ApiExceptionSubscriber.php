<?php

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

final class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger,
        #[Autowire('%kernel.environment%')] private string $environment,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        // 1) Si estamos en dev -> no tocamos nada, dejamos que Symfony muestre el error completo
        if ($this->environment === 'dev') {
            return;
        }

        $request   = $event->getRequest();
        $throwable = $event->getThrowable();

        // 2) No interceptamos las preflight OPTIONS (ya las maneja CORS)
        if ($request->isMethod('OPTIONS')) {
            return;
        }

        // 3) Sólo API (/api/*). Si no, no nos metemos.
        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

        // 4) Si es una HttpException "controlada" (por ej. que lances en tu servicio)
        if ($throwable instanceof HttpExceptionInterface) {
            $statusCode = $throwable->getStatusCode();
            $message    = $throwable->getMessage() ?: 'Ha ocurrido un error.';

            $response = new JsonResponse(
                ['message' => $message],
                $statusCode
            );

            $event->setResponse($response);
            return;
        }

        // 5) Para cualquier otro error inesperado:
        $this->logger->error('Unexpected error in API request', [
            'exception' => $throwable,
        ]);

        $response = new JsonResponse(
            ['message' => 'Ha ocurrido un error inesperado.'],
            JsonResponse::HTTP_INTERNAL_SERVER_ERROR
        );

        $event->setResponse($response);
    }
}
