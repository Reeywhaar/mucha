<?php namespace App\Models;

use App\Models\Category;

class Tag extends Category
{
  protected static $entity = "tag";

  public function getLinkAttribute()
  {
    return route('showTag', $this->attributes['slug']);
  }
}
