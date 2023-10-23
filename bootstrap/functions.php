<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

function dblog($obj)
{
  if (Config::get('app.env') === "local") {
    $bt = debug_backtrace();
    $bt = array_shift($bt);
    $log = $bt['file'] . ' line ' . $bt['line'] . ":";
    if (!is_string($obj)) {
      ob_start();
      var_dump($obj);
      $obj = ob_get_clean();
    }
    $log .= "\n" . $obj;
    Log::debug($log);
  }
}

function findIndex(array $arr, $item): ?int
{
  $res = array_search($item, $arr, true);
  if ($res === false) {
    return null;
  }
  return $res;
}

function getItemWithOffset(array $arr, $item, int $offset)
{
  $index = findIndex($arr, $item);
  if (empty($arr[$index + $offset])) {
    return null;
  }
  return $arr[$index + $offset];
}

function passes($condition, \Throwable $error)
{
  if (!$condition) {
    throw $error;
  }
}

function randomFromArray($arr, $length)
{
  return array_map(function ($index) use ($arr) {
    return $arr[$index];
  }, array_rand($arr, $length));
}

function pipe($subj, ...$fns)
{
  return array_reduce($fns, function ($result, $fn) {
    return $fn($result);
  }, $subj);
}

function returnIf($predicate, $subj)
{
  return $predicate($subj) ? $subj : null;
}

function inRange($subj, $min, $max)
{
  return $subj >= $min && $subj <= $max;
}

function extractObjectKeys($obj, ...$keys)
{
  $out = [];
  foreach ($keys as $key) {
    $out[$key] = isset($obj->$key) ? $obj->$key : null;
  }
  return $out;
}

function array_find_first(iterable $array, callable $fn)
{
  foreach ($array as $key => $item) {
    if ($fn($item, $key)) {
      return $item;
    }
  }
}
