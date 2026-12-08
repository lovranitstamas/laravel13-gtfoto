<?php

namespace App\Http\Controllers;

use App\Enums\PaginationPropertyEnum;
use App\Enums\PaginationTypeEnum;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
	
	/**
	 * Display a listing of the resource.
	 *
	 * @return JsonResponse
	 */
	public function index(): JsonResponse
	{
		
		$paginationParameters = getPaginationMainParameters();
		
		$query = Message::query();
		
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
   * Remove the specified resource from storage.
   *
   * @param Message $message
   * @return JsonResponse
   */
  public function destroy(Message $message): JsonResponse
  {

    DB::beginTransaction();

    try {

      $modelWithRelations = $message;
      $modelWithRelations = $this->loadModelRelations($modelWithRelations)
        ->find($message->id);

      $message->delete();

      DB::commit();

      return response()->json([
        'data' => $modelWithRelations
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
		$query->where(function ($query) {
		});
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
				$query->select(['id', 'slug']); // Select only the 'id' and 'name' attributes
			},
		]);
	}
	
	/**
	 * Append custom attributes
	 *
	 * @param Message $message
	 * @return Message
	 */
	private function appendCustomAttributes(Message $message): Message
	{
		$message['test'] = 'test';
		
		return $message;
	}
	
	
}
