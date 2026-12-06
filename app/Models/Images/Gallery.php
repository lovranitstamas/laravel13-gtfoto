<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;


/**
 * @property int $id
 * @property int $year
 * @property string|null $title
 * @property string|null $description
 * @property int $gallery_category_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read GalleryCategory $gallery_category
 * @property-read Collection<int, Image> $images
 * @property-read int|null $images_count
 * @method static Builder<static>|Gallery newModelQuery()
 * @method static Builder<static>|Gallery newQuery()
 * @method static Builder<static>|Gallery query()
 * @method static Builder<static>|Gallery whereCreatedAt($value)
 * @method static Builder<static>|Gallery whereDescription($value)
 * @method static Builder<static>|Gallery whereGalleryCategoryId($value)
 * @method static Builder<static>|Gallery whereId($value)
 * @method static Builder<static>|Gallery whereTitle($value)
 * @method static Builder<static>|Gallery whereUpdatedAt($value)
 * @method static Builder<static>|Gallery whereYear($value)
 * @mixin \Eloquent
 */
class Gallery extends Model
{
	use HasFactory;
	
	public function gallery_category(): BelongsTo
	{
		return $this->belongsTo(GalleryCategory::class);
	}
	
	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

  public function image(): MorphOne
  {
    return $this->morphOne(Image::class, 'imageable');
  }
}
