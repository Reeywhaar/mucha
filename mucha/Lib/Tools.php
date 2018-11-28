<?php
namespace Mucha\Lib;

class Tools
{
  public static function slugify($text)
  {
    $text = strtolower($text);
    $text = preg_replace('/(\'|\"|!|@|#|\$|%|\^|&|\*|\(|\))+/u', '', $text);
    $text = preg_replace('/( |\d|\')+/u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = trim($text, '-');

    if (empty($text)) {
      throw new \Exception("Invalid text");
    }

    return $text;
  }
}
