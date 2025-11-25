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
        if ($this->environment === 'dev') {
            return;
        }

        $request   = $event->getRequest();
        $throwable = $event->getThrowable();

        if ($request->isMethod('OPTIONS')) {
            return;
        }

        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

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
