<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Mucha\Models\Post;
use Mucha\Models\User;

class DatabaseSeeder extends Seeder
{
  private static function randomString()
  {
    $stringsExamples = [
      'get', 'watch', 'your', 'tiny', 'pillow', 'majesty', 'trouble', 'running',
      'flying', 'dedication', 'of', 'the', 'to', 'me', 'you', 'go', 'greater', 'bigger', 'smaller', 'or', 'and', 'solved',
      'cases', 'medication', 'obsession', 'watcher', 'streamer', 'locker'
    ];

    $strArrKeys = array_rand($stringsExamples, rand(4, 9));
    $strArr     = array_map(function ($v) use ($stringsExamples) {
      return ucfirst($stringsExamples[$v]);
    }, $strArrKeys);

    return implode(' ', $strArr);
  }

  private static function createPostPart()
  {
    $types = [
      'img',
      'img',
      'img',
      'img',
      'img',
      'img',
      'text',
      'separator',
      'video',
    ];
    $type        = $types[array_rand($types)];
    $out         = [];
    $out['type'] = $type;

    $picsExamples = [
      'cold-spell',
      'false-trick',
      'fixed',
      'rest',
      'routine-potato',
      'world-demand-on-coffee',
    ];

    switch ($type) {
      case 'img':
        $out['src']    = "/pics/" . $picsExamples[rand(0, 5)] . ".jpg";
        $out['title']  = self::randomString();
        $out['width']  = rand(300, 800);
        $out['height'] = rand(200, 800);
        $out['custom'] = [
          [
            'key'   => 'show at title',
            'value' => rand(0, 1),
          ],
          [
            'key'   => 'medium',
            'value' => 'watercolor',
          ],
          [
            'key'   => 'height',
            'value' => '50',
          ],
          [
            'key'   => 'width',
            'value' => '75',
          ],
          [
            'key'   => 'year',
            'value' => '2015',
          ],
        ];
        break;
      case 'text':
        $out['text'] = self::randomString() . ' ' . self::randomString() . ' ' . self::randomString() . ' ' . self::randomString();
        break;
      case 'separator':
        $out['height'] = 20;
        break;
      case 'video':
        $out['src'] = 'https://www.youtube.com/embed/4RZRcnT-5Sw';
        break;
    }
    return $out;
  }

  protected static function createUser($name, $password, $email): User
  {
    return User::create([
      'name'     => $name,
      'password' => bcrypt($password),
      'email'    => $email,
    ]);
  }

  protected static function createPost(): Post
  {
    $categoriesExample = ['Front Page', 'Front Page', 'Front Page', 'Front Page', 'Archive', 'Paintings', 'Sketches', 'Work'];
    $tagsExample       = ['Camel', 'Tree', 'Oil', 'Watercolor', 'Future', 'Classic', 'Power', 'Rootless', 'Stoned', 'Beacon', 'Cool', 'Warm'];
    $statusExample     = ['draft', 'published', 'published', 'published'];

    $title    = self::randomString();
    $postData = [
      "title"        => $title,
      "slug"         => implode('-', explode(' ', strtolower($title))),
      "status"       => $statusExample[array_rand($statusExample)],
      "published_at" => date("Y-m-d H:i:s"),
      "body"         => [
        self::createPostPart(),
        self::createPostPart(),
        self::createPostPart(),
        self::createPostPart(),
        self::createPostPart(),
        self::createPostPart(),
      ],
      "categories"   => randomFromArray($categoriesExample, 2),
      "tags"         => randomFromArray($tagsExample, 3),
    ];
    $post = Post::fromArray($postData);
    return $post;
  }

  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    Model::unguard();
    DB::table('users')->delete();
    DB::table('categories')->delete();
    DB::table('posts')->delete();
    DB::table('tags')->delete();
    DB::table('index')->delete();

    $user = self::createUser("reeywhaar", "bazooka", 'reeywhaar@gmail.com');

    for ($i = 0; $i < 30; $i++) {
      $post = $this->createPost();
      $post->user()->associate($user);
      $post->saveFull();
    }
  }
}
