<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\Gallery\GalleryCategory
 *
 * @property int $id
 * @property string $slug
 * @property int|null $parent_category_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ParentCategory|null $parent_category
 * @method static Builder|GalleryCategory newModelQuery()
 * @method static Builder|GalleryCategory newQuery()
 * @method static Builder|GalleryCategory query()
 * @method static Builder|GalleryCategory whereCreatedAt($value)
 * @method static Builder|GalleryCategory whereId($value)
 * @method static Builder|GalleryCategory whereSlug($value)
 * @method static Builder|GalleryCategory whereParentCategoryId($value)
 * @method static Builder|GalleryCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GalleryCategory extends Model
{
  use HasFactory;

  public function parent_category(): BelongsTo
  {
    return $this->belongsTo(ParentCategory::class);
  }
}
