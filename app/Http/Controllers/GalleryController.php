<?php

namespace App\Http\Controllers;

use App\Enums\ProgressStatusEnum;
use App\Http\Requests\CreateGalleryRequest;
use App\Models\Images\Gallery;
use App\Models\Images\Image;
use App\Models\Images\ImageHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

//Main controller
class GalleryController extends Controller
{
	
	/**
	 * Store a newly created resource in storage.
	 *
	 * @param CreateGalleryRequest $request
	 * @return JsonResponse
	 */
	public function store(CreateGalleryRequest $request): JsonResponse
	{
		
		DB::beginTransaction();
		
		try {
			
			$responseImages = [];
			
			foreach ($request->input('unique_ids') as $key => $id) {
				$gallery = new Gallery();
				
				$gallery->gallery_category_id = $request->gallery_category_id;
				$gallery->year = $request->images[$key]['year'];
				$gallery->title = $request->images[$key]['title'] ?? null;
				$gallery->description = $request->images[$key]['description'] ?? null;
				
				$gallery->save();

        //Copy url from temporary table
				$imageUrl = ImageHandler::where([
					['form_id', addUserIdPrefixToImageIdentifier($request->form_id)],
					['unique_id', addUserIdPrefixToImageIdentifier($id)]
				])
					->first()
					->path;
				
				$image = new Image();
				$image->path = $imageUrl;
				$image->avatar_image = 0;
				$image->status = ProgressStatusEnum::ACCEPTED;
				$image->imageable()->associate($gallery);
				$image->save();
				
				$responseImages[] = $gallery;
			}
			
			DB::commit();
			
			$customizedResponse = [];
			
			foreach ($responseImages as $responseImage) {
				$modelWithRelations = $this->loadModelRelations($responseImage)
					->find($responseImage->id);
				
				$this->appendCustomAttributes($modelWithRelations);
        getFullPath($modelWithRelations);
				
				$customizedResponse[] = $modelWithRelations;
			}
			
			return response()->json([
				'data' => $customizedResponse
			], 200);
			
		} catch (\Exception $e) {
			DB::rollBack();
			
			return response()->json($e, 500);
		}
	}
	
	/**
	 * Load location relations
	 *
	 * @param $query
	 * @return mixed
	 */
	private function loadModelRelations($query): mixed
	{
		return $query->with([
			// belongsTo
			'gallery_category' => function ($query) {
				$query->select(['id', 'slug']); // Select only the 'id' and 'slug' attributes
			},
			// morphTo connection
			'image'
		]);
	}
	
	/**
	 * Append custom attributes
	 *
	 * @param Gallery $model
	 * @return Gallery
	 */
	private function appendCustomAttributes(Gallery $model): Gallery
	{
		$model['test'] = 'test';

		return $model;
	}
	
	
}
