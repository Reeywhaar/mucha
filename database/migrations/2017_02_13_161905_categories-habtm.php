<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoriesHabtm extends Migration
{

  private static function categoryId($name): ?int
  {
    $categories = DB::table("categories")->where("name", $name)->get();
    if ($categories->count() === 0) {
      return null;
    }
    return $categories->first()->id;
  }

  private static function createCategory($name, $slug)
  {
    DB::table("categories")->insert([
      "name" => $name,
      "slug" => $slug,
      "title" => null,
      "description" => null,
    ]);
  }

  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::rename("categories", "categories_dup");

    Schema::create("categories", function (Blueprint $table) {
      $table->increments("id");
      $table->string("name")->unique();
      $table->string("slug")->unique();
      $table->string("title")->nullable();
      $table->mediumText("description")->nullable();
    });

    Schema::create("post_category", function (Blueprint $table) {
      $table->increments("id");
      $table->integer("post_id")->unsigned();
      $table->integer("category_id")->unsigned();

      $table->foreign("post_id")->references("id")->on("posts")->onDelete("cascade");
      $table->foreign("category_id")->references("id")->on("categories")->onDelete("cascade");
    });

    $categories = DB::table("categories_dup")->get();

    foreach ($categories as $category) {
      $id = self::categoryId($category->name);
      if (!$id) {
        self::createCategory($category->name, $category->slug);
      };
      $id = self::categoryId($category->name);

      DB::table("post_category")->insert([
        "post_id" => $category->post_id,
        "category_id" => $id,
      ]);
    }

    Schema::dropIfExists("categories_dup");
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::create("categories_dup", function (Blueprint $table) {
      $table->increments("id");
      $table->string("name");
      $table->string("slug");
      $table->integer("post_id")->unsigned();

      $table->foreign("post_id")->references("id")->on("posts")->onDelete("cascade");
      $table->index('name', "categories_name_index");
    });

    $categories = DB::table("post_category")->get();

    foreach ($categories as $category) {
      $categoryInfo = DB::table("categories")->where("id", $category->category_id)->first();
      DB::table("categories_dup")->insert([
        "name" => $categoryInfo->name,
        "slug" => $categoryInfo->slug,
        "post_id" => $category->post_id,
      ]);
    }

    Schema::dropIfExists("post_category");
    Schema::dropIfExists("categories");
    Schema::rename("categories_dup", "categories");
  }
}
