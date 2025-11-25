<?php

namespace App\Service\Auth;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class OtpAuthService
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
    ) {}

    /**
     * Genera y guarda un OTP para el usuario.
     * Devuelve el OTP (para usarlo SOLO en entorno de desarrollo).
     */
    public function requestOtp(string $accountIdentifier): string
    {
        /** @var User|null $user */
        $user = $this->userRepository->findOneBy([
            'accountIdentifier' => $accountIdentifier,
        ]);

        if (!$user) {
            $this->logger->info('OTP request for non-existing user', [
                'accountIdentifier' => $accountIdentifier,
            ]);

            throw new NotFoundHttpException(
                'No existe ninguna cuenta con ese identificador.'
            );
        }

        if (!$user->isActive()) {
            $this->logger->info('OTP request for inactive user', [
                'userId' => $user->getId(),
            ]);

            throw new AccessDeniedHttpException(
                'La cuenta está inactiva.'
            );
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = new \DateTimeImmutable('+5 minutes');

        $user->setOtpCode($otp);
        $user->setOtpExpiresAt($expiresAt);

        $this->em->flush();

        $this->logger->info('OTP generated for user', [
            'userId'     => $user->getId(),
            'expiresAt'  => $expiresAt->format(DATE_ATOM),
            'otp'        => $otp, // Logged for debug purposes
        ]);

        // Return the OTP so the controller can decide how to handle it (e.g., expose it in dev mode).
        return $otp;
    }

    public function verifyOtp(string $accountIdentifier, string $otpCode): User
    {
        /** @var User|null $user */
        $user = $this->userRepository->findOneBy([
            'accountIdentifier' => $accountIdentifier,
        ]);

        if (!$user) {
            $this->logger->info('OTP verification for non-existing user', [
                'accountIdentifier' => $accountIdentifier,
            ]);

            throw new NotFoundHttpException(
                'No existe ninguna cuenta con ese identificador.'
            );
        }

        if (!$user->isActive()) {
            $this->logger->info('OTP verification for inactive user', [
                'userId' => $user->getId(),
            ]);

            throw new AccessDeniedHttpException(
                'La cuenta está inactiva.'
            );
        }

        if ($user->getOtpCode() === null || $user->getOtpCode() !== $otpCode) {
            $this->logger->info('Invalid OTP', [
                'userId' => $user->getId(),
            ]);

            throw new BadRequestHttpException(
                'El código OTP es inválido.'
            );
        }

        $expiresAt = $user->getOtpExpiresAt();
        if ($expiresAt === null || $expiresAt < new \DateTimeImmutable()) {
            $this->logger->info('Expired OTP', [
                'userId' => $user->getId(),
            ]);

            throw new BadRequestHttpException(
                'El código OTP ha expirado, solicita uno nuevo.'
            );
        }

        $user->setLastLoginAt(new \DateTimeImmutable());
        // Opcional: invalidar OTP tras usarlo
        $user->setOtpCode(null);
        $user->setOtpExpiresAt(null);

        $this->em->flush();

        return $user;
    }
}
