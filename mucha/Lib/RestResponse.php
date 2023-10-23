<?php

namespace Mucha\Lib;

use Illuminate\Support\Facades\Response;

class RestResponse
{
  public static function Success($message)
  {
    return Response::json($message, 200);
  }

  public static function Created($message)
  {
    return Response::json($message, 201);
  }

  public static function Fullfilled()
  {
    return Response::json(null, 204);
  }

  public static function BadRequest($message = "Bad Request")
  {
    return Response::json($message, 400);
  }

  public static function Unauthorized($message = "Unauthorized")
  {
    return Response::json($message, 401);
  }

  public static function Forbidden($message = "Forbidden")
  {
    return Response::json($message, 403);
  }

  public static function NotFound($message = null)
  {
    return Response::json($message, 404);
  }

  public static function Conflict($message = "Conflict")
  {
    return Response::json($message, 409);
  }
}
