<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImageHandlersTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('image_handlers', function (Blueprint $table) {
      $table->charset = 'utf8';
      $table->collation = 'utf8_general_ci';
      $table->engine = 'InnoDB';

      $table->string('form_id');
      $table->string('unique_id');
      $table->string('path');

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
    Schema::dropIfExists('image_handlers');
  }
}
