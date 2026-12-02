<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

abstract class BilliardDomainException extends RuntimeException
{
    public function __construct(
        string $message,
        protected readonly string $errorType,
        protected readonly int $httpStatus = 422,
        /** @var array<string, mixed> */
        protected readonly array $details = []
    ) {
        parent::__construct($message, $httpStatus);
    }

    public function getErrorType(): string
    {
        return $this->errorType;
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    /**
     * @return array<string, mixed>
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'status' => false,
            'error_type' => $this->errorType,
            'message' => $this->getMessage(),
            'details' => $this->details,
        ];
    }
}
