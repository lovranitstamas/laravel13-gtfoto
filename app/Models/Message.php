<?php

namespace App\Models;

use App\Models\Images\GalleryCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\Message\Message
 *
 * @property int $id
 * @property string $sender
 * @property string $email
 * @property string $contact
 * @property string $message
 * @property int $gallery_category_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read GalleryCategory|null $gallery_category
 * @method static Builder|Message newModelQuery()
 * @method static Builder|Message newQuery()
 * @method static Builder|Message query()
 * @method static Builder|Message whereContact($value)
 * @method static Builder|Message whereCreatedAt($value)
 * @method static Builder|Message whereEmail($value)
 * @method static Builder|Message whereGalleryCategoryId($value)
 * @method static Builder|Message whereId($value)
 * @method static Builder|Message whereMessage($value)
 * @method static Builder|Message whereSender($value)
 * @method static Builder|Message whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Message extends Model
{
	use HasFactory;
	
	public function gallery_category(): BelongsTo
	{
		return $this->belongsTo(GalleryCategory::class);
	}
	
}
