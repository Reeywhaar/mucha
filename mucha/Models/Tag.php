<?php namespace Mucha\Models;

use Mucha\Models\Category;

class Tag extends Category
{
  protected static $entity = "tag";

  public function getLinkAttribute()
  {
    return route('showTag', $this->attributes['slug']);
  }
}
