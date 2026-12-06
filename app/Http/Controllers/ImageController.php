<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadImageValidatorRequest;
use App\Models\Images\ImageHandler;
use Illuminate\Http\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

//Temp function
class ImageController extends Controller
{

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param UploadImageValidatorRequest $request
	 * @return JsonResponse
	 */
	public function uploadImagesTemporarily(UploadImageValidatorRequest $request): JsonResponse
	{
		
		$urls = [];
		$urlsWithDimension = [];
		$files = $request->file('image');
		
		// resize images
		for ($i = 0; $i < count($files); $i++) {
			$urls[] = $this->resizeImage($files[$i], addUserIdPrefixToImageIdentifier($request->input('unique_id')[$i]));
		}
		
		if (!in_array(null, $urls)) {
			for ($i = 0; $i < count($urls); $i++) {
				$temporaryImage = new ImageHandler();
				$temporaryImage->form_id = addUserIdPrefixToImageIdentifier($request->input('form_id'));
				$temporaryImage->unique_id = addUserIdPrefixToImageIdentifier($request->input('unique_id')[$i]);

        //Cause full screen is last option in private function
				$dbUrl = str_replace(config('image.full_screen_folder'), 'dimension', $urls[$i]);
				$urlsWithDimension[] = config('app.url') . '/storage/' . $dbUrl;
				$temporaryImage->path = $dbUrl;
				$temporaryImage->save();
			}
			return response()->json($urlsWithDimension, 200);
		}
		
		return response()->json(null, 422);
	}
	
	/**
	 * First step of save temporary image
	 *
	 * @param $file
	 * @param $uniqueId
	 * @return string|null
	 */
	private function resizeImage($file, $uniqueId): ?string
	{
		
		// init values
		$dimensions = getImageFolders();
		$newWidth = 0;
		$subFolder = null;
		$storageUrl = null;
		
		// set new dimensions
		list($width, $height, $type, $attr) = getimagesize($file);
		/*
		$respImageSize = $this->getImageSize($file);
		$width = $respImageSize[0];
		$height = $respImageSize[1];
		$rotate = $respImageSize[2];
		$time = time();
		*/
		
		for ($i = 0; $i < count($dimensions); $i++) {
			
			switch ($dimensions[$i]) {
				case 'thumbnail':
					$newWidth = config("image.thumbnail_width");
					$subFolder = config("image.thumbnail_folder");
					break;
				case 'others':
					$newWidth = config("image.others_width");
					$subFolder = config("image.others_folder");
					break;
				case 'preview':
					$newWidth = config("image.preview_width");
					$subFolder = config("image.preview_folder");
					break;
				case 'full_screen':
					$newWidth = config("image.full_screen_width");
					$subFolder = config("image.full_screen_folder");
					break;
				
			}
			
			if ($newWidth >= $width) {
				$newWidth = $width;
				$newHeight = $height;
			} else {
				$rate = $width / $height;
				$newHeight = $newWidth / $rate;
			}
			
			//mkdir sub-folder, if no exists in public or storage folder
			$path = public_path() . '/temp_images/' . $subFolder;
			if (!file_exists($path)) {
				mkdir($path, 0777, true);
			}
			
			if (!Storage::disk(config("system.storage_disk"))->exists('images' . '/' . $subFolder)) {
				Storage::disk(config("system.storage_disk"))->makeDirectory('images' . '/' . $subFolder);
			}

      /*
			if (!Storage::disk(config("system.storage_disk"))->exists('images/cropped_image')) {
				Storage::disk(config("system.storage_disk"))->makeDirectory('images/cropped_image');
			}
      */
			
			//2.x version
			/*
			$image = Image::make($file);
			$image->resize($newWidth, $newHeight, function ($constraint) {
				$constraint->aspectRatio();
			});
			if ($rotate) {
				$image->rotate(-90);
			}
			*/
			
			//resize image (3.x version)
			//$manager = new ImageManager(new Driver());
			//$image = $manager->read($file);
			$image = Image::read($file);
			$image->scale(width: $newWidth);
			
			$extension = $file->getClientOriginalExtension();
			$tempImgName = $uniqueId . '.' . $extension;
			
			//temporary saving
			$tempImgPath = public_path('temp_images/' . $subFolder . '/' . $tempImgName);
			$image->save($tempImgPath); // images/thumbnail/xxxx.png
			
			//move to storage
			$storageUrl = Storage::disk(config("system.storage_disk"))->putFileAs('images/' . $subFolder, new File($tempImgPath), $tempImgName);
			
			if ($storageUrl) {
				unlink($tempImgPath);
			}
		}
		
		return $storageUrl;
		
	}
}
