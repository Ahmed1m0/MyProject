<?php

namespace App\Enum;

enum UserRole: string
{
    case CLIENT = 'ROLE_CLIENT';
    case DELIVERY = 'ROLE_DELIVERY';
    case ADMIN = 'ROLE_ADMIN';
}
