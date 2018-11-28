<?php
namespace Mucha\Lib;

use \Mucha\Lib\Enum;

class RestCode extends Enum
{
  const Success      = 200;
  const Created      = 201;
  const Fullfilled   = 204;
  const BadRequest   = 400;
  const Unauthorized = 401;
  const Forbidden    = 403;
  const NotFound     = 404;
  const Conflict     = 409;
}
