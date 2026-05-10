<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case PENDING = 'PENDING';

    case SHIPPED = 'SHIPPED';

    case DELIVERED = 'DELIVERED';
}