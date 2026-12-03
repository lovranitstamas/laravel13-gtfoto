<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up(): void
	{
		Schema::create('messages', function (Blueprint $table) {
			$table->charset = 'utf8';
			$table->collation = 'utf8_general_ci';
			$table->engine = 'InnoDB';
			
			$table->bigInteger('id')->autoIncrement();
			$table->string('sender');
			$table->string('email');
			$table->string('contact')->nullable();
			$table->text('message');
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
		
		Schema::table('messages', function (Blueprint $table) {
			$table->dropForeign('messages_gallery_category_id_foreign');
			$table->dropColumn('gallery_category_id');
		});
		
		Schema::dropIfExists('messages');
	}
}
