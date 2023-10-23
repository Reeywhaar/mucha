<?php

namespace Mucha\Lib;

class Generator implements \IteratorAggregate
{
  private $iter;

  public function __construct(\Traversable | array $iter)
  {
    if (is_array($iter)) {
      $this->iter = new \ArrayObject($iter);
    } else {
      $this->iter = $iter;
    }
  }

  public function getIterator(): \IteratorAggregate
  {
    return $this->iter;
  }

  public function toArray(): array
  {
    if (is_array($this->iter)) {
      return $this->iter;
    }

    return iterator_to_array($this->iter);
  }

  public function map(callable $fn): self
  {
    $it = function ($it) use ($fn) {
      foreach ($it as $key => $item) {
        yield $fn($item, $key);
      }
    };
    return new self($it($this->iter));
  }

  public function filter(callable $fn): self
  {
    $it = function ($it) use ($fn) {
      foreach ($it as $key => $item) {
        if ($fn($item, $key)) {
          yield $item;
        }
      }
    };
    return new self($it($this->iter));
  }

  public function reduce(callable $fn, $initial = null)
  {
    $i = 0;
    foreach ($this->iter as $key => $item) {
      if ($i === 0 && $initial === null) {
        $initial = $item;
        ++$i;
        continue;
      }
      $initial = $fn($initial, $item, $key);
    }
    return $initial;
  }

  public function take(int $n): self
  {
    $it = function ($it) use ($n) {
      $i = 0;
      foreach ($it as $item) {
        if ($i >= $n) {
          break;
        }

        yield $item;
        ++$i;
      }
    };
    return new self($it($this->iter));
  }

  public function skip(int $n): self
  {
    $it = function ($it) use ($n) {
      $i = 0;
      foreach ($it as $item) {
        if ($i >= $n) {
          yield $item;
        }

        ++$i;
      }
    };
    return new self($it($this->iter));
  }

  public function prepend(iterable $arr): self
  {
    $it = function ($it) use ($arr) {
      foreach ($arr as $item) {
        yield $item;
      }
      foreach ($it as $item) {
        yield $item;
      }
    };
    return new self($it($this->iter));
  }

  public function append(iterable $arr): self
  {
    $it = function ($it) use ($arr) {
      foreach ($it as $item) {
        yield $item;
      }
      foreach ($arr as $item) {
        yield $item;
      }
    };
    return new self($it($this->iter));
  }

  public static function from(iterable $it)
  {
    return new self($it);
  }
}
