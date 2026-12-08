<?php

namespace App\Http\Controllers;

use App\Enums\PaginationPropertyEnum;
use App\Enums\PaginationTypeEnum;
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
   * Display a listing of the resource.
   *
   * @param Request $request
   * @return JsonResponse
   */
  public function index(Request $request): JsonResponse
  {

    $paginationParameters = getPaginationMainParameters();

    $query = Gallery::query();

    // load relations
    $query = $this->loadModelRelations($query);

    // counting
    $commutedModels = $query->where(fn($query) => $this->queryHelperMethodToIndex($query))
      ->count();

    // optional query
    $models = $query->where(fn($query) => $this->queryHelperMethodToIndex($query));

    // pagination
    $models = getDataBasedOnPaginationType($models, true);

    // append special attributes
    foreach ($models as $model) {
      $this->appendCustomAttributes($model);
      getFullPath($model);
    }

    if (request()->type === PaginationTypeEnum::LIST) {
      return response()->json([
        "data" => $models
      ], 200);
    }

    return response()->json([
      "size" => $paginationParameters[PaginationPropertyEnum::LIMIT],
      'total' => $commutedModels,
      "current_page" => $paginationParameters[PaginationPropertyEnum::PAGE],
      "last_page" => $commutedModels == 0 ? 1 :
        ceil($commutedModels / $paginationParameters[PaginationPropertyEnum::LIMIT]),
      "data" => $models
    ], 200);

  }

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
   * Remove the specified resource from storage.
   *
   * @param Gallery $gallery
   * @return JsonResponse
   */
  public function destroy(Gallery $gallery): JsonResponse
  {

    DB::beginTransaction();

    try {

      $galleryWithRelations = $gallery;
      $galleryWithRelations = $this->loadModelRelations($galleryWithRelations)
        ->find($gallery->id);

      // Delete the image associated with the gallery
      if ($gallery->image) {
        $gallery->image->delete();
      }

      // Delete the gallery
      $gallery->delete();

      DB::commit();

      // Delete files from server
      if ($gallery->image) {
        deleteFilesFromFolders($gallery->image);
      }

      return response()->json([
        'data' => $galleryWithRelations
      ], 200);

    } catch (\Exception $e) {
      DB::rollBack();

      return response()->json($e, 500);
    }
  }

  /**
   * Helper query function to index function
   *
   * @param $query
   * @return void
   */
  private function queryHelperMethodToIndex($query): void
  {

    $categoryFilter = request()->query('gallery_filter');

    if ($categoryFilter !== 'all') {
      $query->whereHas('gallery_category', function ($query) use ($categoryFilter) {
        //Todo: Update key to slug after migration in server
        $query->where('slug', $categoryFilter);
      });
    } else {
      $query->where(function ($query) {
      });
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
