<?php

namespace Database\Seeders;

use App\Models\Images\GalleryCategory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GalleryCategoriesTableSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run(): void
	{
		
		/*
		* Gallery Categories
		*
		*/
		$items = [
			[
				'slug' => 'portrait',
				'parent_category_id' => null,
			],
			[
				'slug' => 'family',
				'parent_category_id' => null,
			],
			[
				'slug' => 'wedding',
				'parent_category_id' => null,
			],
			[
				'slug' => 'pregnant_mother',
				'parent_category_id' => null,
			],
			[
				'slug' => 'christening',
				'parent_category_id' => null,
			],
			[
				'slug' => 'kindergarten_photos',
				'parent_category_id' => null,
			],
			[
				'slug' => 'christmas_photos',
				'parent_category_id' => null,
			],
		];
		
		foreach ($items as $item) {
			/*            $newRankItem = Rank::updateOrCreate(
											$rankItem
									);*/
			
			GalleryCategory::firstOrCreate([
				"slug" => $item["slug"],
			], [
				"parent_category_id" => $item['parent_category_id'],
				"created_at" => Carbon::now(),
				"updated_at" => Carbon::now(),
			]);
		}
		
	}
}
