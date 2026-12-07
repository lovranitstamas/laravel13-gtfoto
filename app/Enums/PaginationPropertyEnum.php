<?php

namespace App\Enums;

use Rexlabs\Enum\Enum;

/**
 * The FriendshipStatus enum.
 *
 * @method static self ACCEPTED()
 * @method static self DENIED()
 * @method static self IN_PROGRESS()
 */
class PaginationPropertyEnum extends Enum
{
    const PAGE = 'PAGE';
    const OFFSET = 'OFFSET';
    const LIMIT = 'LIMIT';
    const FROM = 'FROM';
}
