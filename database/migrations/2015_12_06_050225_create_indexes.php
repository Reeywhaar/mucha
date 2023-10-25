<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateIndexes extends Migration
{

  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('categories', function ($table) {
      $table->index('name');
    });
    Schema::table('tags', function ($table) {
      $table->index('name');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('categories', function ($table) {
      $table->dropIndex(["name"]);
    });
    Schema::table('tags', function ($table) {
      $table->dropIndex(["name"]);
    });
  }
}
