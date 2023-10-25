<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TagsHabtm extends Migration
{

  private static function tagId($name): ?int
  {
    $tags = DB::table('tags')->where("name", $name)->get();
    if ($tags->count() === 0) {
      return null;
    }
    return $tags->first()->id;
  }

  private static function createTag($name)
  {
    DB::table('tags')->insert([
      "name" => $name,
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
    Schema::rename("tags", "tags_dup");

    Schema::create('tags', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name')->unique();
      $table->string('title')->nullable();
      $table->mediumText('description')->nullable();
    });

    Schema::create('post_tag', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('post_id')->unsigned();
      $table->integer('tag_id')->unsigned();

      $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
      $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
    });

    $oldTags = DB::table("tags_dup")->get();

    foreach ($oldTags as $tag) {
      $id = self::tagId($tag->name);
      if (!$id) {
        self::createTag($tag->name);
      };
      $id = self::tagId($tag->name);

      DB::table("post_tag")->insert([
        "post_id" => $tag->post_id,
        "tag_id" => $id,
      ]);
    }

    Schema::dropIfExists("tags_dup");
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::create('tags_dup', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name');
      $table->integer('post_id')->unsigned();

      $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
      $table->index('name', "tags_name_index");
    });

    $tags = DB::table("post_tag")->get();

    foreach ($tags as $tag) {
      $tagName = DB::table("tags")->where("id", $tag->tag_id)->first()->name;
      DB::table("tags_dup")->insert([
        "name" => $tagName,
        "post_id" => $tag->post_id,
      ]);
    }

    Schema::dropIfExists("post_tag");
    Schema::dropIfExists("tags");
    Schema::rename("tags_dup", "tags");
  }
}
