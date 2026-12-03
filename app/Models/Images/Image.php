<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $imageable_id
 * @property string $imageable_type
 * @property int $avatar_image
 * @property string $path
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Model|\Eloquent $imageable
 * @method static Builder<static>|Image newModelQuery()
 * @method static Builder<static>|Image newQuery()
 * @method static Builder<static>|Image query()
 * @method static Builder<static>|Image whereAvatarImage($value)
 * @method static Builder<static>|Image whereCreatedAt($value)
 * @method static Builder<static>|Image whereId($value)
 * @method static Builder<static>|Image whereImageableId($value)
 * @method static Builder<static>|Image whereImageableType($value)
 * @method static Builder<static>|Image wherePath($value)
 * @method static Builder<static>|Image whereStatus($value)
 * @method static Builder<static>|Image whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Image extends Model
{
  use HasFactory;

  protected $fillable = [
    'imageable_id',
    'imageable_type',
    'avatar_image',
    'path',
    'status'
  ];

  public function imageable(): MorphTo
  {
    return $this->morphTo();
  }
}
