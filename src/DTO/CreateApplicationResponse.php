<?php
declare(strict_types=1);

namespace RusWallet\Sdk\DTO;

use RusWallet\Sdk\Enums\ApplicationStatus;

final class CreateApplicationResponse
{
    /**
     * @param array<string, mixed> $raw
     */
    public function __construct(
        public readonly string $id,
        public readonly string $orderId,
        public readonly ApplicationStatus $status,
        public readonly ?string $gatewayUrl,
        public readonly ?string $customerFormUrl,
        public readonly array $raw,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $data = $payload['data'] ?? $payload;

        return new self(
            id: (string) ($data['id'] ?? ''),
            orderId: (string) ($data['order_id'] ?? ''),
            status: ApplicationStatus::from((string) ($data['status'] ?? 'created')),
            gatewayUrl: $data['gateway_url'] ?? null,
            customerFormUrl: $payload['customer_form_url'] ?? null,
            raw: $payload,
        );
    }

    /**
     * Returns the URL the browser should be redirected to next:
     * the RusWallet hosted customer form (two-phase flow) if RusWallet
     * still needs PII, otherwise the broker gateway URL.
     */
    public function redirectUrl(): ?string
    {
        return $this->customerFormUrl ?? $this->gatewayUrl;
    }
}
