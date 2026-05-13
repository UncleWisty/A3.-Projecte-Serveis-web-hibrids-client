<?php

declare(strict_types=1);

namespace App\Auth\Domain;

enum UserRole: string
{
    case ADMIN   = 'ADMIN';
    case TEACHER = 'TEACHER';
    case STUDENT = 'STUDENT';
}
