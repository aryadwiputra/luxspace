<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'PENDING';
    case SUCCESS = 'SUCCESS';
    case CANCELLED = 'CANCELLED';
    case FAILED = 'FAILED';
    case SHIPPING = 'SHIPPING';
    case SHIPPED = 'SHIPPED';
}
