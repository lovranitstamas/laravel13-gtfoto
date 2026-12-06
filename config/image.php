<?php

return [
	"mimes" => env("VOLUME_COVER_MIMES", ['jpg', 'jpeg', 'png']),
	"max_selected_images_per_uploads" => 5,
	"max_size_per_uploads" => 30, //MB
	
	"thumbnail_folder" => env("THUMBNAIL_FOLDER", "thumbnail"),
	"others_folder" => env("OTHERS_FOLDER", "others"),
	"preview_folder" => env("PREVIEW_FOLDER", "preview"),
	"full_screen_folder" => env("FULL_SCREEN_FOLDER", "full_screen"),
	
	"thumbnail_width" => env("THUMBNAIL_WIDTH", 100),     //image gallery on admin side
	"others_width" => env("OTHERS_WIDTH", 150),           //image upload horizontal gallery
	"preview_width" => env("PREVIEW_WIDTH", 400),         //image upload, selected image from computer
	"full_screen_width" => env("FULL_SCREEN_WIDTH", 800), //image gallery on user side, zoom
];
