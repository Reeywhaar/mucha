<?php

namespace Mucha\Models;

use Illuminate\Database\Eloquent\Model;
use Mucha\Models\Post;

class PostIndex extends Model
{
  public $timestamps = false;
  public $table      = "post_indexes";
  protected $guarded = array();
  protected $touches = ['post'];

  public function post()
  {
    return $this->belongsTo('Mucha\Models\Post');
  }

  public function setValueAttribute(Post $post)
  {
    $index = [];
    array_push($index, $post->title);
    foreach ($post->custom() as $key => $value) {
      array_push($index, "{$key} = {$value}");
    };
    foreach ($post->body as $part) {
      if ($part['type'] === "img") {
        $partIndex = [];
        array_push($partIndex, $part['title']);
        if (array_key_exists("alt", $part)) {
          array_push($partIndex, $part['alt']);
        };
        array_push($index, implode(" ", $partIndex));
      }
      if ($part['type'] === "text") {
        array_push($index, $part->formatted());
      }
      if ($part['type'] === "embed") {
        array_push($index, $part['src']);
      }
    }
    $this->attributes['value'] = implode("\n", $index);
  }
}
