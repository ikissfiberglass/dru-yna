<?php

namespace App\Enum;

enum ReminderKind: string
{
    case Measurement = 'measurement';
    case Training = 'training';
}
