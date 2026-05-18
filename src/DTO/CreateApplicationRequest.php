<?php
declare(strict_types=1);

namespace RusWallet\Sdk\DTO;

use RusWallet\Sdk\Enums\CreditType;

final class CreateApplicationRequest implements \JsonSerializable
{
    /**
     * @param Item[]                 $items
     * @param array<int, CreditType> $creditTypes
     * @param int[]|null             $installmentPeriods
     */
    public function __construct(
        public readonly string $orderId,
        public readonly array $items,
        public readonly array $creditTypes,
        public readonly string $formSuccessUrl,
        public readonly ?string $formCancelUrl = null,
        public readonly ?Customer $customer = null,
        public readonly ?string $pointCode = null,
        public readonly ?array $installmentPeriods = null,
        public readonly ?float $maxDiscount = null,
        public readonly ?float $downpayment = null,
        public readonly ?string $additionalOrderId = null,
        public readonly ?string $comment = null,
    ) {
    }

    public function jsonSerialize(): array
    {
        $payload = [
            'order_id' => $this->orderId,
            'items' => array_map(static fn (Item $i) => $i->jsonSerialize(), $this->items),
            'credit_types' => array_map(static fn (CreditType $t) => $t->value, $this->creditTypes),
            'form_success_url' => $this->formSuccessUrl,
        ];

        if ($this->formCancelUrl !== null) {
            $payload['form_cancel_url'] = $this->formCancelUrl;
        }

        if ($this->customer !== null) {
            $payload['customer'] = $this->customer->jsonSerialize();
        }

        if ($this->pointCode !== null) {
            $payload['point_code'] = $this->pointCode;
        }

        if ($this->installmentPeriods !== null) {
            $payload['installment_periods'] = $this->installmentPeriods;
        }

        if ($this->maxDiscount !== null) {
            $payload['max_discount'] = $this->maxDiscount;
        }

        if ($this->downpayment !== null) {
            $payload['downpayment'] = $this->downpayment;
        }

        if ($this->additionalOrderId !== null) {
            $payload['additional_order_id'] = $this->additionalOrderId;
        }

        if ($this->comment !== null) {
            $payload['comment'] = $this->comment;
        }

        return $payload;
    }
}
