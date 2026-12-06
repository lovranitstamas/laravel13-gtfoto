<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadImageValidatorRequest extends FormRequest
{
	/**
	 * Determine if the user is authorized to make this request.
	 *
	 * @return bool
	 */
	public function authorize(): bool
	{
		return true;
	}
	
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules(): array
	{
		return [
			"form_id" => "required",
			"unique_id" => "required|array|min:1",
			"image" => 'required|array|max:' . config("image.max_selected_images_per_uploads"),
			"image.*" => [
				"mimes:" . implode(",", config("image.mimes")),
				"max:" . config("image.max_size_per_uploads") * 1024 * 1024,
			]
		];
	}
}
