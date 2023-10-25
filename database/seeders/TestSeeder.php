<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TestSeeder extends DatabaseSeeder
{
  public $numberOfPosts = 10;
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    Model::unguard();
    DB::table('tags')->delete();
    DB::table('posts')->delete();
    DB::table('categories')->delete();
    DB::table('users')->delete();

    $users = [
      self::createUser("Mikhail", "bazooka", "reeywhaar@gmail.com"),
      self::createUser("BadBrian", "bazooka", "brian@gmail.com"),
    ];

    for ($i = 0; $i < $this->numberOfPosts; $i++) {
      $post = self::createPost();
      $post->user()->associate($users[rand(0, 1)]);
      $post->saveFull();
    }
  }
}
