<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class CorsSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            // Se ejecuta MUY temprano para poder responder los preflight
            KernelEvents::REQUEST  => ['onKernelRequest', 255],
            // Se ejecuta después del controlador para añadir headers CORS
            KernelEvents::RESPONSE => ['onKernelResponse', 0],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // Solo nos interesan las rutas de API
        if (!$this->isApiRequest($request)) {
            return;
        }

        // Preflight CORS
        if ($request->isMethod('OPTIONS')) {
            $response = new Response();
            $response->setStatusCode(Response::HTTP_NO_CONTENT);

            $this->addCorsHeaders($response, $request);

            // Muy importante: devolvemos respuesta aquí
            $event->setResponse($response);
        }
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $request  = $event->getRequest();

        if (!$this->isApiRequest($request)) {
            return;
        }

        $response = $event->getResponse();
        $this->addCorsHeaders($response, $request);
    }

    private function isApiRequest(Request $request): bool
    {
        return str_starts_with($request->getPathInfo(), '/api/');
    }

    private function addCorsHeaders(Response $response, Request $request): void
    {
        $origin = $request->headers->get('Origin');

        // Aquí puedes endurecer la validación si quieres
        if ($origin === 'http://localhost:5173') {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Vary', 'Origin'); // para caches

            // Si quieres cookies / Authorization
            $response->headers->set('Access-Control-Allow-Credentials', 'true');

            $response->headers->set(
                'Access-Control-Allow-Headers',
                'Content-Type, Authorization, X-Requested-With'
            );

            $response->headers->set(
                'Access-Control-Allow-Methods',
                'GET, POST, PUT, PATCH, DELETE, OPTIONS'
            );

            $response->headers->set('Access-Control-Max-Age', '3600');
        }
    }
}
