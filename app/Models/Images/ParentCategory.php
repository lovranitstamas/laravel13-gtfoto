<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\Gallery\ParentCategory
 *
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|ParentCategory newModelQuery()
 * @method static Builder|ParentCategory newQuery()
 * @method static Builder|ParentCategory query()
 * @method static Builder|ParentCategory whereCreatedAt($value)
 * @method static Builder|ParentCategory whereId($value)
 * @method static Builder|ParentCategory whereName($value)
 * @method static Builder|ParentCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ParentCategory extends Model
{
  use HasFactory;
}
