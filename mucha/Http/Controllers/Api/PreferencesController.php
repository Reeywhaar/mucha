<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Support\Facades\Request;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\Preferences;

class PreferencesController extends ApiController
{
  public static function get()
  {
    $resp = self::_get();
    return Re::Success($resp);
  }

  public static function _get()
  {
    $prefs = Preferences::all();
    $prefs = $prefs->reduce(function ($carry, $item) {
      $carry[$item['key']] = $item['value'];
      return $carry;
    }, []);
    return $prefs;
  }

  public static function put()
  {
    try {
      $data = Request::all();
      self::_put($data);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Type Error':
          return Re::BadRequest($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Fullfilled();
  }

  public static function _put($data)
  {
    foreach (['key', 'value'] as $prop) {
      passes(array_key_exists($prop, $data), new Error("Type Error", "$prop required"));
    }

    $key = explode('.', $data['key']);
    if (count($key) === 1) {
      $pref        = Preferences::where('key', $key)->first();
      $pref->value = $data['value'];
      $pref->save();
    } else {
      $pref = Preferences::where('key', $key[0])->first();
      if (empty($pref)) {
        $prefarr = [];
        $pref    = Preferences::firstOrNew(['key' => $key[0]]);
      } else {
        $prefarr = $pref->toArray()['value'];
      }
      array_shift($key);
      $loc = &$prefarr;
      foreach ($key as $index => $step) {
        if (gettype($loc) !== 'array') {
          $loc = [];
        }
        if (!array_key_exists($step, $loc)) {
          $loc[$step] = [];
        }
        $loc = &$loc[$step];
        if ($index === count($key) - 1) {
          $loc = $data['value'];
        }
      }

      $pref->value = $prefarr;
      $pref->save();
    }

    return true;
  }
}
