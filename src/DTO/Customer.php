<?php
declare(strict_types=1);

namespace RusWallet\Sdk\DTO;

final class Customer implements \JsonSerializable
{
    public function __construct(
        public readonly string $phone,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly ?string $secondName = null,
        public readonly ?string $birthDate = null,
        public readonly ?string $email = null,
    ) {
    }

    /**
     * @return array<string, string>
     */
    public function jsonSerialize(): array
    {
        return array_filter([
            'phone' => $this->phone,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'second_name' => $this->secondName,
            'birth_date' => $this->birthDate,
            'email' => $this->email,
        ], static fn ($v) => $v !== null);
    }
}
