<?php

use App\Models\Images\Image;
use App\Models\Images\ImageHandler;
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



