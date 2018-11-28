<?php namespace Mucha\Models;

use Illuminate\Database\Eloquent\Model;

class PostCustom extends Model
{
  public $timestamps = false;
  public $table      = "post_custom";
  protected $guarded = array();
  protected $touches = ['post'];
  protected $hidden  = ['id', 'post_id'];

  public function post()
  {
    return $this->belongsTo('Mucha\Models\Post');
  }
}
