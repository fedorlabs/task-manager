<?php

declare(strict_types=1);

namespace App\Domain\Enum;

enum SortOrder: string
{
    case ASC = 'asc';
    case DESC = 'desc';
}
