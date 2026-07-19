<?php

declare(strict_types=1);

namespace Fixture\Project\Enums;

enum Status: string
{
    case Draft = 'draft';
    case Paid = 'paid';
}
