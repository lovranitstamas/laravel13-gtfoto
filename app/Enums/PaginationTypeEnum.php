<?php

namespace App\Enums;

use Rexlabs\Enum\Enum;

/**
 * The FriendshipStatus enum.
 *
 * @method static self LIST()
 * @method static self PAGE()
 * @method static self OPENING()
 */
class PaginationTypeEnum extends Enum
{
    const LIST = 'LIST';
    const PAGE = 'PAGE';
    const OPENING = 'OPENING';
}
