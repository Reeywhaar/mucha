<?php

namespace Mucha\Traits;

use Exception;
use Illuminate\Support\Facades\Config;

trait Paginatable
{
  public static function paginate($page = 1, $limit = 10, $total = 10, $link = '/')
  {
    foreach (['page', 'limit', 'total'] as $field) {
      if (!is_int(
        ${$field}
      )) {
        throw new Exception('$' . $field . ' must be int');
      }
    }

    $out            = [];
    $out['current'] = $page;
    $out['total']   = intval(ceil($total / Config::get("app.posts_per_page")));
    $empty          = array_fill(0, $out['total'], null);
    $out['list']    = array_map(function ($v, $i) use ($page, $link) {
      $page = $page;
      $i++;
      $item = [
        'name'    => $i,
        'current' => false,
      ];
      $item['link'] = sprintf($link, $i);
      if ($i === 1) {
        $item['link'] = str_replace('/page/1', '', $item['link']);
      };
      if ($i === $page) {
        $item['current'] = true;
      }
      return $item;
    }, $empty, array_keys($empty));
    if ($page > 1) {
      $out['prev'] = $page - 1;
    } else {
      $out['prev'] = null;
    };
    if ($page < $total) {
      $out['next'] = $page + 1;
    } else {
      $out['next'] = null;
    };

    $out['prevn'] = function ($n) use ($page) {
      if (($page - $n) > 0) {
        return $page - $n;
      };
    };
    $out['nextn'] = function ($n) use ($page) {
      if (($page + $n) < $total) {
        return $page + $n;
      };
    };

    return $out;
  }
}
