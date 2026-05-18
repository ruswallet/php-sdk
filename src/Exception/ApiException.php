<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Exception;

final class ApiException extends RusWalletException
{
    /**
     * @param array<string, mixed>             $response
     * @param array<string, array<int, string>> $errors
     */
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly array $response = [],
        public readonly array $errors = [],
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }
}
