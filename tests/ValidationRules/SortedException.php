<?php
namespace Mucha\Tests\ValidationRules;

use Respect\Validation\Exceptions\ValidationException;

class SortedException extends ValidationException
{
  public static $defaultTemplates = [
    self::MODE_DEFAULT  => [
      self::STANDARD => '{{name}} must be ordered',
    ],
    self::MODE_NEGATIVE => [
      self::STANDARD => '{{name}} must not be ordered',
    ],
  ];
}
