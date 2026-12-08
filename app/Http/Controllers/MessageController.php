<?php

namespace App\Http\Controllers;

use App\Enums\PaginationPropertyEnum;
use App\Enums\PaginationTypeEnum;
use App\Http\Requests\CreateMessageRequest;
use App\Mail\MessageMail;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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
   * Store a newly created resource in storage.
   *
   * @param CreateMessageRequest $request
   * @return JsonResponse
   */
  public function store(CreateMessageRequest $request): JsonResponse
  {

    DB::beginTransaction();

    try {

      $message = new Message();

      $message->gallery_category_id = $request->gallery_category_id;
      $message->sender = $request->sender;
      $message->email = $request->email;
      $message->contact = $request->contact;
      $message->message = $request->message;

      $message->save();

      DB::commit();

      $modelWithRelations = $this->loadModelRelations($message)
        ->find($message->id);

      $this->appendCustomAttributes($modelWithRelations);

      if (config('system.cc_to_owner')) {

        $mail = new MessageMail(
          $message->sender,
          $message->email,
          $message->contact,
          $message->message,
          $message->created_at,
          $message->gallery_category->slug
        );

        $mail->replyTo($message->email, $message->sender);

        Mail::to(config('system.owner_email_address'))
          ->queue($mail);
      }

      if (config('system.cc_to_system_administrator')) {

        $mail = new MessageMail(
          $message->sender,
          $message->email,
          $message->contact,
          $message->message,
          $message->created_at,
          $message->gallery_category->slug
          //__('Category_' . $message->gallery_category->slug)
        );

        $mail->replyTo($message->email, $message->sender);

        Mail::to(config('system.system_administrator_email_address'))
          ->queue($mail);
      }

      return response()->json([
        'data' => $modelWithRelations
      ], 200);

    } catch (\Exception $e) {
      DB::rollBack();

      return response()->json($e, 500);
    }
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
