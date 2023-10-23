<?php

namespace Mucha\Lib;

class Set implements \IteratorAggregate, \Countable, \JsonSerializable
{
  protected $data = [];

  public function __construct($data = [])
  {
    foreach ($data as $item) {
      $this->set($item['key'], $item['value']);
    };
  }

  public function has($key)
  {
    return empty($this->data[$key]) ? false : true;
  }

  public function get($key)
  {
    return isset($this->data[$key]) ? $this->data[$key] : null;
  }

  public function set($key, $value)
  {
    $this->data[$key] = $value;
  }

  function unset($key)
  {
    unset($this->data[$key]);
  }

  public function toArray(): array
  {
    $out = [];
    foreach ($this->data as $key => $value) {
      array_push($out, [
        "key"   => $key,
        "value" => $value,
      ]);
    };
    return $out;
  }

  public function jsonSerialize()
  {
    return $this->toArray();
  }

  public function getIterator(): \ArrayIterator
  {
    return new \ArrayIterator($this->toArray());
  }

  public function count(): int
  {
    return count($this->data);
  }
}
