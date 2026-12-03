<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGalleryCategoriesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up(): void
	{
		Schema::create('gallery_categories', function (Blueprint $table) {
			$table->charset = 'utf8';
			$table->collation = 'utf8_general_ci';
			$table->engine = 'InnoDB';
			
			$table->bigInteger('id')->autoIncrement();
			$table->string('key');
			$table->string('slug');
			$table->bigInteger('parent_category_id')->nullable();
			
			$table->timestamps();
			
			$table->foreign('parent_category_id')->references('id')->on('parent_categories');
		});
	}
	
	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down(): void
	{
		Schema::table('gallery_categories', function (Blueprint $table) {
			$table->dropForeign('gallery_categories_parent_category_id_foreign');
			$table->dropColumn('parent_category_id');
		});
		
		Schema::dropIfExists('gallery_categories');
	}
}
