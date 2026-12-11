<?php

namespace App\Enum;

enum Visibility: string
{
    case Private = 'private';
    case Friends = 'friends';
    case Public = 'public';
}
