<?php
declare(strict_types=1);

namespace RusWallet\Sdk\DTO;

use RusWallet\Sdk\Enums\CreditType;

final class CreateApplicationRequest implements \JsonSerializable
{
    /**
     * @param Item[]     $items
     * @param int[]|null $installmentPeriods
     */
    public function __construct(
        public readonly string $orderId,
        public readonly array $items,
        public readonly string $formSuccessUrl,
        // Single credit type. Default: installment (рассрочка).
        public readonly CreditType $creditType = CreditType::Installment,
        public readonly ?string $formCancelUrl = null,
        public readonly ?Customer $customer = null,
        public readonly ?string $pointCode = null,
        public readonly ?array $installmentPeriods = null,
        // FinBox-specific calculator params — HIDDEN until Vanta/FinConnect are
        // integrated (no equivalent in their create endpoints). See ruswallet-service
        // solution-docs/refactoring_api/01-...FIELD-AUDIT.md §4.2 / §7.
        // public readonly ?float $maxDiscount = null,
        // public readonly ?float $downpayment = null,
        // FinBox-specific — HIDDEN until Vanta/FinConnect are integrated. Restore
        // together with the jsonSerialize block below. See FIELD-AUDIT.md §4.2.
        // public readonly ?string $additionalOrderId = null,
        public readonly ?string $comment = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $payload = [
            'order_id' => $this->orderId,
            'items' => array_map(static fn (Item $i) => $i->jsonSerialize(), $this->items),
            'credit_type' => $this->creditType->value,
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

        // FinBox-specific calculator params — HIDDEN (restore with the constructor
        // properties above when Vanta/FinConnect support them).
        // if ($this->maxDiscount !== null) {
        //     $payload['max_discount'] = $this->maxDiscount;
        // }
        // if ($this->downpayment !== null) {
        //     $payload['downpayment'] = $this->downpayment;
        // }

        // FinBox-specific — HIDDEN (restore with the constructor property above).
        // if ($this->additionalOrderId !== null) {
        //     $payload['additional_order_id'] = $this->additionalOrderId;
        // }

        if ($this->comment !== null) {
            $payload['comment'] = $this->comment;
        }

        return $payload;
    }
}
