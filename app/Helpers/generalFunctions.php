<?php

use App\Enums\PaginationPropertyEnum;
use App\Enums\PaginationTypeEnum;
use App\Models\Images\Image;
use App\Models\Images\ImageHandler;
use Illuminate\Support\Facades\Storage;
use JetBrains\PhpStorm\ArrayShape;

if (!function_exists('error500')) {
	#[ArrayShape(['errors' => "array[]"])]
	function error500($e = null): array
	{
		return [
			'errors' => [
				'internal_server_error' => [
					__('internal_server_error')
				]
			]
		];
	}
}

if (!function_exists('error422')) {
	#[ArrayShape(['errors' => "array[]"])]
	function error422($e = null): array
	{
		return [
			'errors' => [
				'unprocessable_entity' => [
					__('unprocessable_entity')
				]
			]
		];
	}
}

/**
 * Get the main parameters related to pagination
 */
if (!function_exists('getPaginationMainParameters')) {
  #[ArrayShape([
    PaginationPropertyEnum::PAGE => "mixed",
    PaginationPropertyEnum::OFFSET => "mixed",
    PaginationPropertyEnum::LIMIT => "mixed",
    PaginationPropertyEnum::FROM => "mixed"
  ])]
  function getPaginationMainParameters(): array
  {
    $page = request()->has('page') ? (int)request()->page : config('system.pagination_default_page');;
    $offset = request()->has('offset') ? (int)request()->offset : config('system.pagination_offset');
    $limit = request()->has('limit') ? (int)request()->limit : config('system.pagination_limit');
    $from = ($page - 1) * $limit + $offset;

    return [
      PaginationPropertyEnum::PAGE => $page,
      PaginationPropertyEnum::OFFSET => $offset,
      PaginationPropertyEnum::LIMIT => $limit,
      PaginationPropertyEnum::FROM => $from
    ];
  }
}

/**
 * Retrieves data based on the requested pagination type
 * using a model class or an existing query builder.
 */
if (!function_exists('getDataBasedOnPaginationType')) {
  function getDataBasedOnPaginationType($model, $withQuery = false)
  {

    $paginationParameters = getPaginationMainParameters();

    // Start a new query from the provided model class.
    // Example: getDataBasedOnPaginationType(User::class);
    if (!$withQuery) {
      return match (request()->type) {
        PaginationTypeEnum::PAGE => $model::offset($paginationParameters[PaginationPropertyEnum::FROM])
          ->take($paginationParameters[PaginationPropertyEnum::LIMIT])
          ->get(),
        PaginationTypeEnum::OPENING => $model::offset($paginationParameters[PaginationPropertyEnum::OFFSET])
          ->take($paginationParameters[PaginationPropertyEnum::PAGE] * $paginationParameters[PaginationPropertyEnum::LIMIT])
          ->get(),
        default => $model::get(),
      };
    }

    // Apply pagination to the existing query while preserving its conditions.
    // Example: getDataBasedOnPaginationType(User::where('active', true), true);
    return match (request()->type) {
      PaginationTypeEnum::PAGE => $model->offset($paginationParameters[PaginationPropertyEnum::FROM])
        ->take($paginationParameters[PaginationPropertyEnum::LIMIT])
        ->get(),
      PaginationTypeEnum::OPENING => $model->offset($paginationParameters[PaginationPropertyEnum::OFFSET])
        ->take($paginationParameters[PaginationPropertyEnum::PAGE] * $paginationParameters[PaginationPropertyEnum::LIMIT])
        ->get(),
      default => $model->get(),
    };
  }
}

/**
 * Delete files from folders
 */
if (!function_exists('deleteFilesFromFolders')) {
  function deleteFilesFromFolders($object): void
  {

    foreach (getImageFolders() as $folder) {
      if (Storage::disk(config("system.storage_disk"))
        ->exists(str_replace('dimension', $folder, $object->path))) {
        Storage::disk(config("system.storage_disk"))
          ->delete(str_replace('dimension', $folder, $object->path));
      }
    }

    if (Storage::disk(config("system.storage_disk"))
      ->exists(str_replace('dimension', 'cropped_image', $object->path))) {
      Storage::disk(config("system.storage_disk"))
        ->delete(str_replace('dimension', 'cropped_image', $object->path));
    }
  }
}

/**
 * Extend the image path with domain
 *
 */
if (!function_exists('getFullPath')) {
  function getFullPath($model)
  {

    $path = extendPathUrlWithDomain($model->image); // Assuming 'path' is the attribute you want to modify
    unset($model->image);
    $model['image'] = $path; // Assigning the path directly
  }
}

/**
 * Extend db entry with domain
 *
 * @param Image $image
 */
if (!function_exists('extendPathUrlWithDomain')) {
  function extendPathUrlWithDomain(Image|ImageHandler $image): string
  {
    return config('app.url') . '/storage/' . $image->path;
  }
}

/**
 * Add user id prefix to image identifier
 *
 * @param $id
 * @return string
 */
if (!function_exists('addUserIdPrefixToImageIdentifier')) {
	function addUserIdPrefixToImageIdentifier($id): string
	{
		return auth()->user()->id . '_' . $id;
	}
}

/**
 * Get image folders
 *
 * @return string[]
 */
if (!function_exists('getImageFolders')) {
	function getImageFolders(): array
	{
		return ['thumbnail', 'others', 'preview', 'full_screen'];
	}
}



