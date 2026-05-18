<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Exception;

final class ValidationException extends RusWalletException
{
    /**
     * @param array<string, array<int, string>> $errors
     */
    public function __construct(
        string $message,
        public readonly array $errors,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 422, $previous);
    }
}
