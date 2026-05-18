<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Enums;

enum ItemType: string
{
    case Product = 'product';
    case Service = 'service';
    case Delivery = 'delivery';
}
