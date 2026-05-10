<?php

namespace App\Enums;

enum OrderStatus: string
{
    case CREATED = 'CREATED';

    case PENDING_PAYMENT = 'PENDING_PAYMENT';

    case PAID = 'PAID';

    case PROCESSING = 'PROCESSING';

    case SHIPPED = 'SHIPPED';

    case COMPLETED = 'COMPLETED';

    case FAILED = 'FAILED';

    case CANCELLED = 'CANCELLED';
}