<?php

namespace Mucha\Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Mucha\Lib\Auth;
use Mucha\Models\User;
use Mucha\Tests\CreatesApplication;

class TestCase extends BaseTestCase
{
  use CreatesApplication;
  protected $baseUrl = "http://mucha.test";

  protected static $ajaxHeaders = [
    'HTTP_X-Requested-With' => 'XMLHttpRequest',
    'HTTP_CONTENT_TYPE'     => 'application/json',
    'HTTP_ACCEPT'           => 'application/json',
  ];

  protected $loginStatus = false;
  protected $apitoken    = null;
  protected $user        = null;

  protected function callAjax($method, $url, $data = [])
  {
    $headers = self::$ajaxHeaders;
    if ($this->apitoken) {
      $headers['HTTP_Authorization'] = 'BEARER ' . $this->apitoken;
    }

    return $this->call($method, $url, $data, [], [], $headers);
  }

  protected function callPost($url, $data = [])
  {
    return $this->callAjax('post', $url, $data);
  }

  protected function login($apiKey = "mucha:apikey")
  {
    if (!$this->loginStatus) {
      $user = User::first();
      Auth::login($user);
      if (!Auth::check()) {
        throw new \Error("Can't Log in");
      }
      $this->user = $user;
      $this->loginStatus = true;
    };
    if (!$this->apitoken) {
      $this->apitoken = Auth::user()->api_keys()->where(["description" => $apiKey])->first()->token;
    };
    return true;
  }

  protected function logout()
  {
    if ($this->apitoken) {
      $this->apitoken = null;
    }
    if ($this->loginStatus) {
      Auth::logout();
      $this->loginStatus = false;
      $this->user = null;
    }
    return true;
  }
}
