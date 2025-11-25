<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\Auth\OtpAuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class AuthController extends AbstractController
{
    #[Route('/api/login/request-otp', name: 'api_login_request_otp', methods: ['POST'])]
    public function requestOtp(Request $request, OtpAuthService $auth): JsonResponse
    {
        $data = $this->getJsonBody($request);

        if (empty($data['accountIdentifier'])) {
            throw new BadRequestHttpException(
                'El campo "accountIdentifier" es obligatorio.'
            );
        }

        $otp = $auth->requestOtp($data['accountIdentifier']);

        $payload = [
            'message' => 'Se ha generado un código OTP para tu cuenta (simulado).',
        ];

        // In the development environment, expose the OTP to the client for debugging purposes.
        if ($this->getParameter('kernel.environment') === 'dev') {
            $payload['debugOtp'] = $otp;
        }

        return new JsonResponse($payload, JsonResponse::HTTP_OK);
    }

    #[Route('/api/login/verify-otp', name: 'api_login_verify_otp', methods: ['POST'])]
    public function verifyOtp(
        Request $request,
        OtpAuthService $auth,
        SessionInterface $session
    ): JsonResponse {
        $data = $this->getJsonBody($request);

        if (empty($data['accountIdentifier']) || empty($data['otpCode'])) {
            throw new BadRequestHttpException(
                'Los campos "accountIdentifier" y "otpCode" son obligatorios.'
            );
        }

        $user = $auth->verifyOtp($data['accountIdentifier'], $data['otpCode']);

        // Generar sesión en el backend
        $session->set('user_id', $user->getId());

        return new JsonResponse(
            [
                'message' => 'Autenticación correcta.',
                'userId' => $user->getId(),
            ],
            JsonResponse::HTTP_OK
        );
    }

    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(
        SessionInterface $session,
        UserRepository $userRepository
    ): JsonResponse {
        $userId = $session->get('user_id');

        if (!$userId) {
            // 401: no hay sesión activa
            throw new UnauthorizedHttpException(
                challenge: 'Session',
                message: 'No hay sesión activa.'
            );
        }

        $user = $userRepository->find($userId);

        if (!$user) {
            // Sesión “huérfana”: el usuario ya no existe
            throw new UnauthorizedHttpException(
                challenge: 'Session',
                message: 'La sesión no es válida.'
            );
        }

        // Devuelve datos mínimos de perfil, sin campos sensibles
        return new JsonResponse(
            [
                'id' => $user->getId(),
                'accountIdentifier' => $user->getAccountIdentifier(),
                'lastLoginAt' => $user->getLastLoginAt()?->format(DATE_ATOM),
                'roles' => $user->getRoles()
            ],
            JsonResponse::HTTP_OK
        );
    }

    /**
     * Helper to parse JSON body and throw 400 error if invalid.
     *
     * @param Request $request
     * @return array
     * @throws BadRequestHttpException
     */
    private function getJsonBody(Request $request): array
    {
        $content = $request->getContent();

        if ($content === '' || $content === null) {
            return [];
        }

        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new BadRequestHttpException('El cuerpo de la petición no es un JSON válido.');
        }

        return $data ?? [];
    }
}
