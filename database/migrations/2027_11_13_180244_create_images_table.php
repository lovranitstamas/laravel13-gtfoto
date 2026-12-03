<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImagesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('images', function (Blueprint $table) {
      $table->charset = 'utf8';
      $table->collation = 'utf8_general_ci';
      $table->engine = 'InnoDB';

      $table->bigInteger('id')->autoIncrement();
      $table->bigInteger('imageable_id');
      $table->string('imageable_type');
      $table->tinyInteger('avatar_image')->default(0);
      $table->string('path');
      $table->enum('status', ['ACCEPTED', 'DENIED', 'IN_PROGRESS']);

      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('images');
  }
}
