<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Enums;

enum CreditType: string
{
    case Classic = 'classic';
    case Installment = 'installment';
}
