<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Identificador de cuenta que usarás para login (username / handle / cuenta)
    #[ORM\Column(length: 50, unique: true)]
    private string $accountIdentifier;

    // Canales opcionales para enviar OTP (email / SMS / etc)
    #[ORM\Column(length: 180, unique: true, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phoneNumber = null;

    // --- OTP ---

    // Código OTP actual (para práctica lo guardamos plano; en algo serio, hash)
    #[ORM\Column(length: 10, nullable: true)]
    private ?string $otpCode = null;

    // Instante en que expira el OTP actual
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $otpExpiresAt = null;

    // Número de intentos que lleva el OTP actual
    #[ORM\Column(type: 'smallint', options: ['unsigned' => true])]
    private int $otpAttempts = 0;

    // Última vez que se solicitó un OTP (para rate limiting)
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $otpLastRequestedAt = null;

    // --- Seguridad / estado ---

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    // --- Timestamps generales del usuario ---

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;
    
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;

    public function __construct()
    {
        $this->roles = ['ROLE_USER'];
        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    // --- ID ---

    public function getId(): ?int
    {
        return $this->id;
    }

    // --- Account Identifier ---

    public function getAccountIdentifier(): string
    {
        return $this->accountIdentifier;
    }

    public function setAccountIdentifier(string $accountIdentifier): self
    {
        $this->accountIdentifier = $accountIdentifier;

        return $this;
    }

    // --- Email ---

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    // --- Phone ---

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?string $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    // --- OTP ---

    public function getOtpCode(): ?string
    {
        return $this->otpCode;
    }

    public function setOtpCode(?string $otpCode): self
    {
        $this->otpCode = $otpCode;

        return $this;
    }

    public function getOtpExpiresAt(): ?\DateTimeImmutable
    {
        return $this->otpExpiresAt;
    }

    public function setOtpExpiresAt(?\DateTimeImmutable $otpExpiresAt): self
    {
        $this->otpExpiresAt = $otpExpiresAt;

        return $this;
    }

    public function getOtpAttempts(): int
    {
        return $this->otpAttempts;
    }

    public function setOtpAttempts(int $otpAttempts): self
    {
        $this->otpAttempts = $otpAttempts;

        return $this;
    }

    public function incrementOtpAttempts(): self
    {
        $this->otpAttempts++;

        return $this;
    }

    public function resetOtpAttempts(): self
    {
        $this->otpAttempts = 0;

        return $this;
    }

    public function getOtpLastRequestedAt(): ?\DateTimeImmutable
    {
        return $this->otpLastRequestedAt;
    }

    public function setOtpLastRequestedAt(?\DateTimeImmutable $otpLastRequestedAt): self
    {
        $this->otpLastRequestedAt = $otpLastRequestedAt;

        return $this;
    }

    // --- Roles / estado ---

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    // --- Timestamps generales ---

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function setLastLoginAt(?\DateTimeImmutable $lastLoginAt): self
    {
        $this->lastLoginAt = $lastLoginAt;

        return $this;
    }
    public function touchUpdatedAt(): self
    {
        $this->updatedAt = new \DateTimeImmutable();

        return $this;
    }
}
