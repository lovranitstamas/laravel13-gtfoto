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
class ProgressStatusEnum extends Enum
{
    const ACCEPTED = 'ACCEPTED';
    const DENIED = 'DENIED';
    const IN_PROGRESS = 'IN_PROGRESS';
}
