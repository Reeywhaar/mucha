<?php namespace Mucha\Models;

use Illuminate\Database\Eloquent\Model;

class Preferences extends Model
{
  public $timestamps = false;
  protected $table   = 'preferences';
  protected $guarded = array();

  protected static function isJson($string)
  {
    json_decode($string);
    return (json_last_error() == JSON_ERROR_NONE);
  }

  public function getValueAttribute($value)
  {
    if (self::isJson($value)) {
      return json_decode($value, true);
    } else {
      return $value;
    }
  }

  public function setValueAttribute($value)
  {
    if (gettype($value) === 'array' || gettype($value) === 'object') {
      $this->attributes['value'] = json_encode($value);
    } else {
      $this->attributes['value'] = $value;
    };
  }
}
