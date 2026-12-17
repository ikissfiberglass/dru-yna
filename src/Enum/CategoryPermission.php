<?php

namespace App\Enum;

enum CategoryPermission: string
{
    case View = 'view';
    case Edit = 'edit';
}
