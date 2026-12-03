<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGalleriesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up(): void
	{
		Schema::create('galleries', function (Blueprint $table) {
			$table->charset = 'utf8';
			$table->collation = 'utf8_general_ci';
			$table->engine = 'InnoDB';
			
			$table->bigInteger('id')->autoIncrement();
			$table->integer('year');
			$table->string('title')->nullable();
			$table->text('description')->nullable();
			$table->bigInteger('gallery_category_id');
			
			$table->timestamps();
			
			$table->foreign('gallery_category_id')->references('id')->on('gallery_categories');
		});
	}
	
	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down(): void
	{
		Schema::table('galleries', function (Blueprint $table) {
			$table->dropForeign('galleries_gallery_category_id_foreign');
			$table->dropColumn('gallery_category_id');
		});
		
		Schema::dropIfExists('galleries');
	}
}
