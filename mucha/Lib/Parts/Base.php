<?php

namespace Mucha\Lib\Parts;

abstract class Base implements \ArrayAccess, \JsonSerializable
{
  public function offsetExists($offset): bool
  {
    return property_exists($this, $offset);
  }

  public function offsetGet($offset)
  {
    return $this->{$offset};
  }

  public function offsetSet($offset, $value): void
  {
    return $this->{$offset} = $value;
  }

  public function offsetUnset($offset): void
  {
    throw new \Exception('Unset is not available');
  }

  public function jsonSerialize()
  {
    $props = get_object_vars($this);
    $out   = [];
    foreach ($props as $key => $prop) {
      $out[$key] = $prop;
    }
    return $out;
  }

  public static function fromArray(array $arr)
  {
  }
}
