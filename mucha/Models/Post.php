<?php

namespace Mucha\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as BasicCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mucha\Exceptions\ExtException;
use Mucha\Lib\Auth as LibAuth;
use Mucha\Lib\Parts\Base;
use Mucha\Lib\Parts\Embed;
use Mucha\Lib\Parts\Img;
use Mucha\Lib\Parts\Separator;
use Mucha\Lib\Parts\Text;
use Mucha\Lib\Set;
use Mucha\Models\Category;
use Mucha\Models\PostCustom;
use Mucha\Models\PostIndex;
use Mucha\Models\Tag;
use Throwable;

class Post extends Model
{
  use \Mucha\Traits\Authorized;
  protected $guarded = ['id'];
  protected $appends = ['link', 'meta'];
  protected $hidden  = ["user_id", "custom", "index"];
  protected $dates   = [
    'created_at',
    'updated_at',
    'published_at',
  ];

  public function tags()
  {
    return $this->belongsToMany(Tag::class, "post_tag");
  }

  public function categories()
  {
    return $this->belongsToMany(Category::class, "post_category");
  }

  public function custom()
  {
    return $this->hasMany(PostCustom::class);
  }

  public function index()
  {
    return $this->hasOne(PostIndex::class);
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function toArray(): array
  {
    $arr               = parent::toArray();
    $arr['user']       = $this->user;
    $arr['meta']       = $this->meta;
    $arr['categories'] = $this->categories;
    $arr['tags']       = $this->tags;
    return $arr;
  }

  protected function body(): Attribute
  {
    $attr = Attribute::make(
      get: function (string $value) {
        $body = (new BasicCollection(json_decode($value, true)))->map(function ($x) {
          $resp = static::matchBodyPart($x);
          return $resp;
        });
        return $body;
      },
      set: fn ($value) => json_encode($value),
    );
    return $attr;
  }

  public function getLinkAttribute()
  {
    if (isset($this->attributes['link'])) {
      return $this->attributes['link'];
    };
    $route = route('showPost', $this->attributes['slug']);
    return $route;
  }

  public function getMetaAttribute($value)
  {
    return new Set($this->custom);
  }

  public function setMetaAttribute($items)
  {
    $items = (new Collection($items))->map(function ($item) {
      return new PostCustom([
        'key'   => $item['key'],
        'value' => $item['value'],
      ]);
    });
    $this->setRelation('custom', $items);
  }

  public function scopeFull($query)
  {
    return $query
      ->with(['tags' => function ($query) {
        $query->select(["slug", "name"]);
      }])
      ->with(['categories' => function ($query) {
        $query->select(["slug", "name"]);
      }])
      ->with([
        'user',
        'custom',
      ]);
  }

  public function scopeAllowed($query)
  {
    if (self::isGuest()) {
      $query->public();
    } else {
      $user_id = Auth::user()->id;
      $query   = $query->where(function ($query) use ($user_id) {
        $query->where('status', "published")->orWhere('user_id', $user_id);
      });
    };
    return $query;
  }

  public function scopePublic($query)
  {
    $query->whereStatus('published')->where("published_at", "<=", date("Y-m-d H:i:s"));
    return $query;
  }

  public function scopeByUser($query)
  {
    if (self::isGuest()) {
      throw ExtException::exposed("Unauthorized", 401);
    } else {
      $query->whereUserId(Auth::user()->id);
    };
    return $query;
  }

  public function scopeQuerify($posts, $query)
  {
    //total

    if (array_key_exists('total', $query)) {
      return ['total' => $posts->count()];
    };

    //limit

    if (array_key_exists('limit', $query)) {
      $posts->take($query['limit']);
    } else {
      if (self::isGuest()) {
        $posts->take(100);
      };
    };

    //skip

    if (array_key_exists('skip', $query)) {
      $posts->skip($query['skip']);
    };

    //order

    if (array_key_exists('order', $query) && gettype($query['order']) === 'string') {
      if (!preg_match("/^(id|title|slug|created_at|published_at)(\.(asc|desc))?$/", $query['order'])) {
        throw ExtException::exposed("Wrong order");
      };
      $order = explode('.', $query['order']);
      switch (count($order)) {
        case 2:
          $posts = $posts->orderBy($order[0], $order[1]);
          break;
        case 1:
          $posts = $posts->orderBy($order[0], 'asc');
          break;
        default:
          $posts = $posts->orderBy('created_at', 'desc');
          break;
      };
    } else {
      $posts = $posts->orderBy('published_at', 'desc');
    }
    return $posts;
  }

  protected function updateIndex()
  {
    $this->index()->delete();
    $this->index()->save(new PostIndex([
      "value" => $this,
    ]));
  }

  public function getSibling(int $offset): ?self
  {
    $ids = self::allowed()->orderBy("created_at", "asc")->pluck("id")->toArray();
    $id  = getItemWithOffset($ids, $this->id, $offset);
    if ($id === null) {
      return null;
    };

    return self::find($id);
  }

  public function next(): ?self
  {
    return $this->getSibling(1);
  }

  public function previous(): ?self
  {
    return $this->getSibling(-1);
  }

  private static function matchBodyPart(array $part): Base
  {
    switch ($part['type']) {
      case 'img':
        $ob = Img::fromArray($part);
        break;
      case 'text':
        $ob = Text::fromArray($part);
        break;
      case 'separator':
        $ob = Separator::fromArray($part);
        break;
      case 'video':
        $ob = Embed::fromArray($part);
        break;
      case 'embed':
        $ob = Embed::fromArray($part);
        break;
      default:
        throw new \Exception("Unknown part type \"" . $part['type'] . "\"");
    }
    return $ob;
  }

  public static function fromArray(array $arr): self
  {
    foreach (['categories', 'title', 'slug', 'body', 'status'] as $field) {
      passes(!empty($arr[$field]), ExtException::exposed($field . ' is empty'));
    };
    $post = !empty($arr['id']) ? LibAuth::user()->posts()->where('id', $arr['id'])->first() : new static();
    if ($post === null) {
      throw ExtException::exposed("Trying to edit post of another user", 409);
    };

    if (empty($post->user)) {
      $post->user()->associate(Auth::user());
    };
    $post->title = $arr['title'];

    $slugPost = Post::whereSlug($arr['slug'])->select('id')->first();
    if ($slugPost !== null) {
      if (empty($post->id) || $slugPost->id !== $post->id) {
        throw ExtException::exposed("Slug exists", 409);
      }
    };
    $post->slug = $arr['slug'];
    $post->body = (new Collection($arr['body']))->map(function ($x) {
      return static::matchBodyPart($x);
    });
    if (!($arr["status"] === 'published' || $arr["status"] === "draft")) {
      throw ExtException::exposed("Status must be either published or draft, {$arr['status']} given");
    };
    $original_status = $post->status;
    $post->status    = $arr["status"];
    $post->script    = $arr["script"] ?? "";

    if (!$post->created_at) {
      $post->created_at = gmdate("Y-m-d H:i:s");
    }
    if (array_key_exists("published_at", $arr)) {
      $post->published_at = $arr["published_at"];
    }
    $post->updated_at = gmdate("Y-m-d H:i:s");
    if ($original_status !== 'published' || empty($post->published_at)) {
      $post->published_at = !empty($arr['published_at'])
        ? gmdate("Y-m-d H:i:s", strtotime($arr['published_at']))
        : gmdate("Y-m-d H:i:s");
    }

    $post->setRelations([
      'categories' => (new Collection($arr["categories"]))->map(function ($x) {
        return new Category(['name' => $x]);
      }),
      'tags'       => (new Collection($arr["tags"] ?? []))->map(function ($x) {
        return new Tag(['name' => $x]);
      }),
      'custom'     => (new Collection($arr['meta'] ?? []))->map(function ($item) {
        return new PostCustom([
          'key'   => $item['key'],
          'value' => $item['value'],
        ]);
      }),
    ]);
    return $post;
  }

  public function saveFull(): self
  {
    DB::beginTransaction();
    try {
      $this->save();

      //save categories

      $category_ids = $this->categories->map(function ($item) {
        $stored = Category::where("name", $item->name)->first();
        if ($stored === null) {
          $stored = Category::create([
            "name" => $item->name,
          ]);
        }
        return $stored->id;
      });
      $this->categories()->sync($category_ids);

      //save tags

      $tags_ids = $this->tags->map(function ($item) {
        $stored = Tag::where("name", $item->name)->first();
        if ($stored === null) {
          $stored = Tag::create([
            "name" => $item->name,
          ]);
        };
        return $stored->id;
      });
      $this->tags()->sync($tags_ids);

      //custom

      $this->custom()->delete();
      $this->custom()->saveMany($this->custom);

      $this->updateIndex();
      $this->setRelations(Post::find($this->id)->getRelations());
    } catch (Throwable $e) {
      DB::rollback();
      throw $e;
    }
    DB::commit();

    return $this;
  }
}
