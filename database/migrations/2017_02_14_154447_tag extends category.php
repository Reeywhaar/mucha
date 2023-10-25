<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mucha\Lib\Tools;

class TagExtendsCategory extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table("tags", function (Blueprint $table) {
      $table->string('slug')->after("name")->nullable();
    });

    $tags = DB::table("tags")->get();
    foreach ($tags as $tag) {
      DB::table("tags")->where("id", $tag->id)->update(["slug" => Tools::slugify($tag->name)]);
    }

    Schema::table("tags", function (Blueprint $table) {
      $table->string("slug")->nullable(false)->change();
    });

    Schema::table("tags", function (Blueprint $table) {
      $table->unique('slug');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table("tags", function (Blueprint $table) {
      $table->dropColumn('slug');
    });
  }
}
