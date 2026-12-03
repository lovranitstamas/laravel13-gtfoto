<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $form_id
 * @property string $unique_id
 * @property string $path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder<static>|ImageHandler newModelQuery()
 * @method static Builder<static>|ImageHandler newQuery()
 * @method static Builder<static>|ImageHandler query()
 * @method static Builder<static>|ImageHandler whereCreatedAt($value)
 * @method static Builder<static>|ImageHandler whereFormId($value)
 * @method static Builder<static>|ImageHandler wherePath($value)
 * @method static Builder<static>|ImageHandler whereUniqueId($value)
 * @method static Builder<static>|ImageHandler whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ImageHandler extends Model
{
  use HasFactory;

  protected $primaryKey = null;
  public $incrementing = false;

  protected $fillable = [
    'form_id',
    'unique_id',
    'path'
  ];
}
