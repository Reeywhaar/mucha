<?php
namespace Mucha\Lib;

use Illuminate\Http\Response;

class RestResponse extends Response
{
  public function __construct($output, int $httpcode = 200)
  {
    parent::__construct($output, $httpcode);
  }

  public static function Success($message): RestResponse
  {
    return new self($message, 200);
  }

  public static function Created($message): RestResponse
  {
    return new self($message, 201);
  }

  public static function Fullfilled(): RestResponse
  {
    return new self(null, 204);
  }

  public static function BadRequest($message = "Bad Request"): RestResponse
  {
    return new self($message, 400);
  }

  public static function Unauthorized($message = "Unauthorized"): RestResponse
  {
    return new self($message, 401);
  }

  public static function Forbidden($message = "Forbidden"): RestResponse
  {
    return new self($message, 403);
  }

  public static function NotFound($message = null): RestResponse
  {
    return new self($message, 404);
  }

  public static function Conflict($message = "Conflict"): RestResponse
  {
    return new self($message, 409);
  }
}
